<template>
  <section id="home" class="relative pt-22 pb-8 md:pt-24 md:pb-10 overflow-hidden">
    <!-- Ambient Gradient Glows -->
    <div class="glow-blob-blue w-96 h-96 -top-20 -left-20 opacity-70"></div>
    <div class="glow-blob-purple w-96 h-96 top-1/3 -right-20 opacity-60"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
        
        <!-- Left Column: Introduction & Call-to-Actions -->
        <div class="lg:col-span-7 space-y-6 text-left">
          <!-- Availability Badge -->
          <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-500/10 light:bg-blue-50 border border-blue-500/20 light:border-blue-200 text-blue-400 light:text-blue-600 text-xs font-semibold tracking-wide">
            <span class="relative flex h-2.5 w-2.5">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
            </span>
            <span>{{ portfolioStore.settings.hero_availability_text || 'Available for Work & Collaboration' }}</span>
          </div>

          <!-- Greeting & Main Name -->
          <div>
            <p class="text-base sm:text-lg font-medium text-slate-400 light:text-slate-600 mb-1">
              {{ portfolioStore.settings.hero_greeting || "Hello, I'm" }}
            </p>
            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold tracking-tight text-white light:text-slate-900 leading-[1.1]">
              {{ portfolioStore.settings.hero_name || 'Eyob Wendmagegn' }}
            </h1>
          </div>

          <!-- Animated Typewriter Role Title -->
          <div class="h-10 sm:h-12 flex items-center">
            <span class="text-xl sm:text-2xl lg:text-3xl font-bold text-slate-300 light:text-slate-700 mr-2">I am a</span>
            <span class="text-xl sm:text-2xl lg:text-3xl font-extrabold gradient-text border-r-2 border-blue-500 pr-1 animate-pulse min-h-[1.5em] inline-block">
              {{ currentRoleText }}
            </span>
          </div>

          <!-- Short Professional Introduction -->
          <p class="text-base sm:text-lg text-slate-400 light:text-slate-600 leading-relaxed max-w-2xl">
            {{ portfolioStore.settings.hero_bio || "I'm a web and mobile developer specializing in Laravel, building fast and reliable web applications, cross-platform Flutter mobile apps, and clean graphic designs. I enjoy solving real-world problems, writing maintainable code, and turning ideas into polished digital experiences." }}
          </p>

          <!-- Action Buttons & Socials -->
          <div class="pt-4 flex flex-wrap items-center gap-4">
            <a 
              href="#featured" 
              @click.prevent="scrollToSection('featured')"
              class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl font-semibold text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 hover:-translate-y-0.5 transition-all text-sm cursor-pointer"
            >
              <span>Explore My Work</span>
              <ArrowDownRight class="w-4 h-4" />
            </a>

            <a 
              :href="cvUrl"
              download="Eyob_Wendmamagegn_CV.pdf"
              class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl font-semibold text-slate-200 light:text-slate-800 bg-slate-800/80 light:bg-slate-100 hover:bg-slate-700 light:hover:bg-slate-200 border border-slate-700/80 light:border-slate-300 hover:-translate-y-0.5 transition-all text-sm"
            >
              <Download class="w-4 h-4 text-blue-400" />
              <span>Download CV</span>
            </a>

            <!-- Social Links -->
            <div class="flex items-center gap-2 sm:ml-2">
              <a 
                v-if="githubUrl" 
                :href="githubUrl" 
                target="_blank" 
                rel="noopener noreferrer" 
                class="p-3 rounded-xl glass-panel text-slate-300 light:text-slate-700 hover:text-white light:hover:text-black hover:border-blue-500/50 hover:bg-blue-600/10 transition-all hover:scale-105"
                title="GitHub Profile"
                aria-label="GitHub Profile"
              >
                <Github class="w-5 h-5" />
              </a>

              <a 
                v-if="linkedinUrl" 
                :href="linkedinUrl" 
                target="_blank" 
                rel="noopener noreferrer" 
                class="p-3 rounded-xl glass-panel text-slate-300 light:text-slate-700 hover:text-white light:hover:text-blue-600 hover:border-blue-500/50 hover:bg-blue-600/10 transition-all hover:scale-105"
                title="LinkedIn Profile"
                aria-label="LinkedIn Profile"
              >
                <Linkedin class="w-5 h-5" />
              </a>

              <a 
                href="#contact" 
                @click.prevent="scrollToSection('contact')"
                class="p-3 rounded-xl glass-panel text-slate-300 light:text-slate-700 hover:text-white light:hover:text-blue-600 hover:border-blue-500/50 hover:bg-blue-600/10 transition-all hover:scale-105 cursor-pointer"
                title="Send an Email"
                aria-label="Email Eyob"
              >
                <Mail class="w-5 h-5" />
              </a>
            </div>
          </div>
        </div>

        <!-- Right Column: Profile Frame & Tech Badges -->
        <div class="lg:col-span-5 flex justify-center relative">
          <!-- Backing ambient glow halo -->
          <div class="absolute inset-0 bg-gradient-to-tr from-blue-600/25 to-purple-600/25 rounded-full blur-2xl scale-75 -z-10 animate-pulse"></div>

          <!-- Main Profile Container with Irregular Rounded Gradient Border (Compact & Minimized) -->
          <div class="relative w-64 h-72 sm:w-72 sm:h-80 lg:w-80 lg:h-90 p-1 rounded-[2rem] bg-gradient-to-tr from-blue-500 via-indigo-500 to-fuchsia-500 shadow-xl shadow-blue-500/15 group">
            <div class="w-full h-full rounded-[1.85rem] bg-slate-950 overflow-hidden relative flex items-center justify-center">
              
              <!-- Real Profile Image if available -->
              <img 
                v-if="profileAvatarUrl" 
                :src="profileAvatarUrl" 
                alt="Eyob Wendmamagegn — Full-Stack Web & Mobile Developer" 
                loading="eager"
                fetchpriority="high"
                decoding="sync"
                @error="handleAvatarError"
                class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-700"
              />

              <!-- Elegant Developer Avatar Silhouette Placeholder -->
              <div v-else class="w-full h-full flex flex-col items-center justify-center p-6 text-center bg-gradient-to-b from-slate-900 to-slate-950">
                <div class="w-24 h-24 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-700 flex items-center justify-center text-white mb-3 shadow-xl border-2 border-white/20">
                  <Terminal class="w-12 h-12 text-blue-200" />
                </div>
                <h3 class="text-lg font-bold text-white mb-1">Eyob Wendmagegn</h3>
                <p class="text-xs text-blue-400 font-mono tracking-wider uppercase">Full-Stack Engineer</p>
                <span class="mt-3 px-3 py-1 rounded-full text-[10px] font-medium bg-blue-500/20 text-blue-300 border border-blue-500/30">
                  Laravel & Vue.js Specialist
                </span>
              </div>

              <!-- Subtle Overlay vignette -->
              <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent pointer-events-none"></div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, watch, onMounted, onUnmounted, computed } from 'vue'
import { usePortfolioStore } from '@/stores/portfolio'
import { API_BASE_URL } from '@/services/api'
import { formatExternalUrl } from '@/utils/url'
import { 
  ArrowDownRight, Download, Github, Linkedin, Mail, 
  Terminal, Database, Code2 
} from 'lucide-vue-next'

const portfolioStore = usePortfolioStore()

const DEFAULT_AVATAR_URL = '/profile-avatar.jpg'
const BUNDLED_AVATAR_MEDIA_PATH = '/api/v1/media/1'

const remoteAvatarPath = computed(() => portfolioStore.settings.hero_avatar)
const remoteAvatarUrl = computed(() => portfolioStore.settings.hero_avatar_url)
const loadedRemoteAvatarUrl = ref('')

// Preload any newly uploaded remote avatar in the background so it swaps cleanly without flicker
watch(
  [remoteAvatarUrl, remoteAvatarPath],
  ([url, path]) => {
    if (!url || path === BUNDLED_AVATAR_MEDIA_PATH || loadedRemoteAvatarUrl.value === url) {
      return
    }
    const preloader = new Image()
    preloader.onload = () => {
      loadedRemoteAvatarUrl.value = url
    }
    preloader.src = url
  },
  { immediate: true }
)

const profileAvatarUrl = computed(() => {
  // Show bundled avatar immediately before API/cache hydrates
  if (!portfolioStore.isHydrated) {
    return DEFAULT_AVATAR_URL
  }

  // Respect explicit admin removal when hydrated and no avatar is configured
  if (!remoteAvatarUrl.value) {
    return ''
  }

  // Reuse the identical immutable bundled avatar instead of waiting on Render/Postgres
  if (remoteAvatarPath.value === BUNDLED_AVATAR_MEDIA_PATH) {
    return DEFAULT_AVATAR_URL
  }

  // Keep showing the bundled avatar until a newly uploaded remote image finishes loading
  return loadedRemoteAvatarUrl.value === remoteAvatarUrl.value
    ? remoteAvatarUrl.value
    : DEFAULT_AVATAR_URL
})

function handleAvatarError(e) {
  if (e?.target && !e.target.src.endsWith(DEFAULT_AVATAR_URL)) {
    e.target.src = DEFAULT_AVATAR_URL
  }
}
const githubUrl = computed(() => formatExternalUrl(portfolioStore.settings.contact_github || 'https://github.com/eyobnigata18'))
const linkedinUrl = computed(() => formatExternalUrl(portfolioStore.settings.contact_linkedin || 'https://linkedin.com/in/eyob-w'))
const cvUrl = computed(() => portfolioStore.settings.cv_file_url || `${API_BASE_URL}/cv/download`)

function scrollToSection(id) {
  const el = document.getElementById(id)
  if (!el) return
  const yOffset = -70
  const y = el.getBoundingClientRect().top + window.pageYOffset + yOffset
  window.scrollTo({ top: Math.max(0, y), behavior: 'smooth' })
}

// Typewriter role rotation
const currentRoleText = ref('')
const roleIndex = ref(0)
const charIndex = ref(0)
const isDeleting = ref(false)
let typingTimer = null

const roles = computed(() => {
  return portfolioStore.heroRoles.length > 0
    ? portfolioStore.heroRoles
    : [
        'Laravel Developer',
        'Full-Stack Web Developer',
        'Flutter Mobile App Developer',
        'Vue.js Developer',
        'Graphic Designer',
      ]
})

function typeWriter() {
  const currentRole = roles.value[roleIndex.value % roles.value.length]

  if (isDeleting.value) {
    currentRoleText.value = currentRole.substring(0, charIndex.value - 1)
    charIndex.value--
  } else {
    currentRoleText.value = currentRole.substring(0, charIndex.value + 1)
    charIndex.value++
  }

  let delay = isDeleting.value ? 40 : 90

  if (!isDeleting.value && charIndex.value === currentRole.length) {
    delay = 2000 // Pause on full word
    isDeleting.value = true
  } else if (isDeleting.value && charIndex.value === 0) {
    isDeleting.value = false
    roleIndex.value = (roleIndex.value + 1) % roles.value.length
    delay = 400 // Pause before next word
  }

  typingTimer = setTimeout(typeWriter, delay)
}

onMounted(() => {
  typeWriter()
})

onUnmounted(() => {
  if (typingTimer) clearTimeout(typingTimer)
})
</script>
