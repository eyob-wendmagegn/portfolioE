<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use HasFactory;

    protected $table = 'media';

    protected $fillable = [
        'source_key',
        'folder',
        'original_name',
        'mime_type',
        'size',
        'checksum',
        'content',
    ];

    protected $hidden = [
        'content',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'integer',
        ];
    }

    /**
     * Relative API path for this media item (e.g. /api/v1/media/1).
     */
    public function getRelativePathAttribute(): string
    {
        return '/api/v1/media/' . $this->id;
    }

    /**
     * Full absolute URL for this media item.
     */
    public function getUrlAttribute(): string
    {
        return url($this->relative_path);
    }

    /**
     * Store an uploaded file inside the PostgreSQL media table.
     */
    public static function storeUploadedFile(UploadedFile $file, string $folder = 'general'): self
    {
        $binary = file_get_contents($file->getRealPath());
        $mimeType = $file->getMimeType() ?: $file->getClientMimeType() ?: 'application/octet-stream';

        return static::create([
            'folder' => $folder,
            'original_name' => $file->getClientOriginalName() ?: ('file.' . ($file->guessExtension() ?: 'bin')),
            'mime_type' => $mimeType,
            'size' => strlen($binary),
            'checksum' => hash('sha256', $binary),
            'content' => base64_encode($binary),
        ]);
    }

    /**
     * Import a local filesystem file into the media table idempotently by source_key.
     */
    public static function importFromPath(string $absolutePath, string $folder, ?string $sourceKey = null, ?string $originalName = null, ?string $mimeType = null): self
    {
        $binary = file_get_contents($absolutePath);
        if ($binary === false) {
            throw new \RuntimeException("Unable to read file at path: {$absolutePath}");
        }

        $detectedMime = $mimeType ?: (@mime_content_type($absolutePath) ?: 'application/octet-stream');
        $name = $originalName ?: basename($absolutePath);
        $checksum = hash('sha256', $binary);

        $attributes = [
            'folder' => $folder,
            'original_name' => $name,
            'mime_type' => $detectedMime,
            'size' => strlen($binary),
            'checksum' => $checksum,
            'content' => base64_encode($binary),
        ];

        if ($sourceKey) {
            return static::updateOrCreate(['source_key' => $sourceKey], $attributes);
        }

        return static::create($attributes);
    }

    /**
     * Extract numeric media ID from a stored reference path or URL.
     */
    public static function extractId(?string $reference): ?int
    {
        if (empty($reference)) {
            return null;
        }

        $trimmed = trim($reference);

        if (preg_match('~(?:/api/v1/media/|media:)(\d+)$~', $trimmed, $matches)) {
            return (int) $matches[1];
        }

        return null;
    }

    /**
     * Resolve a stored reference (media path, external URL, or legacy public disk path) to a full URL.
     */
    public static function resolveUrl(?string $reference): ?string
    {
        if (empty($reference)) {
            return null;
        }

        $trimmed = trim($reference);

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return $trimmed;
        }

        if (str_starts_with($trimmed, '/api/v1/media/')) {
            return url($trimmed);
        }

        if (preg_match('~^media:(\d+)$~', $trimmed, $matches)) {
            return url('/api/v1/media/' . $matches[1]);
        }

        return url(Storage::url($trimmed));
    }

    /**
     * Decode and return the raw binary contents of this media item.
     */
    public function getBinaryContent(): string
    {
        $decoded = base64_decode($this->content, true);

        return $decoded === false ? '' : $decoded;
    }

    /**
     * Delete a media row (or legacy Storage::disk('public') file) if unreferenced.
     */
    public static function deleteByReference(?string $reference): void
    {
        if (empty($reference)) {
            return;
        }

        $mediaId = static::extractId($reference);
        if ($mediaId !== null) {
            $path = '/api/v1/media/' . $mediaId;

            // Avoid deleting a media row if another entity still points to the same ID
            $stillUsed = Project::where('cover_image', $path)->exists()
                || ProjectImage::where('image_path', $path)->exists()
                || LibraryDashboardImage::where('image_path', $path)->exists()
                || SiteSetting::where('value', $path)->exists();

            if (!$stillUsed) {
                static::where('id', $mediaId)->delete();
            }

            return;
        }

        if (str_starts_with($reference, 'http://') || str_starts_with($reference, 'https://')) {
            return;
        }

        if (Storage::disk('public')->exists($reference)) {
            Storage::disk('public')->delete($reference);
        }
    }
}
