<template>
  <section id="about" class="py-10 sm:py-12 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      
      <!-- Section Header -->
      <div class="text-center max-w-3xl mx-auto mb-8">
        
        <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white light:text-slate-900 mb-4">
          About Me
        </h2>
        <p class="text-sm sm:text-base text-slate-400 light:text-slate-600">
          Web developer specializing in Laravel, cross-platform Flutter mobile apps, and creative graphic design.
        </p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        
        <!-- Biography & Details Left Column -->
        <div class="lg:col-span-7 space-y-6">
          <div class="p-8 rounded-3xl glass-panel border border-slate-800/80 light:border-slate-200/80 shadow-xl space-y-4">
            <h3 class="text-xl font-bold text-white light:text-slate-900">
              Passionate Developer from Ethiopia
            </h3>
            
            <div class="text-sm sm:text-base text-slate-300 light:text-slate-700 leading-relaxed whitespace-pre-line space-y-3">
              {{ aboutBio }}
            </div>

            <!-- Quick Specs Metadata Grid -->
            <div class="pt-6 border-t border-slate-800/80 light:border-slate-200/80 grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center">
                  <MapPin class="w-4 h-4" />
                </div>
                <div>
                  <p class="text-[11px] text-slate-400 font-medium">Location</p>
                  <p class="text-xs sm:text-sm font-semibold text-white light:text-slate-900">
                    {{ portfolioStore.settings.about_location || 'Ethiopia' }}
                  </p>
                </div>
              </div>

              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center">
                  <GraduationCap class="w-4 h-4" />
                </div>
                <div>
                  <p class="text-[11px] text-slate-400 font-medium">Education</p>
                  <p class="text-xs sm:text-sm font-semibold text-white light:text-slate-900">
                    {{ portfolioStore.settings.about_university || 'Woldia University Graduate' }}
                  </p>
                </div>
              </div>

              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center">
                  <Code class="w-4 h-4" />
                </div>
                <div>
                  <p class="text-[11px] text-slate-400 font-medium">Primary Focus</p>
                  <p class="text-xs sm:text-sm font-semibold text-white light:text-slate-900">
                    Laravel Web, Flutter Mobile & Graphic Design
                  </p>
                </div>
              </div>

              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center">
                  <Mail class="w-4 h-4" />
                </div>
                <div>
                  <p class="text-[11px] text-slate-400 font-medium">Direct Email</p>
                  <p class="text-xs sm:text-sm font-semibold text-white light:text-slate-900">
                    {{ portfolioStore.settings.contact_email || 'eyobnigata18@gmail.com' }}
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Academic & Goals Right Column -->
        <div class="lg:col-span-5 space-y-6">
          <!-- Academic Timeline Card -->
          <div class="p-8 rounded-3xl glass-panel border border-slate-800/80 light:border-slate-200/80 shadow-xl space-y-4">
            <h4 class="text-lg font-bold text-white light:text-slate-900 flex items-center gap-2">
              <GraduationCap class="w-5 h-5 text-blue-400" />
              <span>Academic Foundation</span>
            </h4>

            <div v-if="portfolioStore.education.length > 0" class="space-y-4">
              <div 
                v-for="edu in portfolioStore.education" 
                :key="edu.id"
                class="p-4 rounded-2xl bg-slate-900/60 light:bg-slate-50 border border-slate-800/50 light:border-slate-200/50"
              >
                <div class="flex items-start justify-between gap-2">
                  <h5 class="text-sm font-bold text-white light:text-slate-900">{{ edu.degree_or_title }}</h5>
                  <span v-if="edu.start_year || edu.end_year" class="text-[11px] font-mono text-blue-400">
                    {{ edu.start_year }} - {{ edu.end_year }}
                  </span>
                </div>
                <p class="text-xs text-indigo-400 font-medium mt-0.5">{{ edu.institution }}</p>
                <p v-if="edu.location" class="text-[11px] text-slate-400">{{ edu.location }}</p>
                <p v-if="edu.description" class="text-xs text-slate-300 light:text-slate-600 mt-2 leading-relaxed">
                  {{ edu.description }}
                </p>
              </div>
            </div>

            <div v-else class="p-4 rounded-2xl bg-slate-900/60 light:bg-slate-50">
              <h5 class="text-sm font-bold text-white light:text-slate-900">Woldia University</h5>
              <p class="text-xs text-slate-400 mt-1">
                Completed comprehensive coursework in software engineering, algorithms, database systems, and full-stack web applications.
              </p>
            </div>
          </div>

          <!-- Career Vision & Ambition Card -->
          <div class="p-8 rounded-3xl glass-panel border border-slate-800/80 light:border-slate-200/80 shadow-xl space-y-3">
            <h4 class="text-lg font-bold text-white light:text-slate-900 flex items-center gap-2">
              <Compass class="w-5 h-5 text-indigo-400" />
              <span>Career Philosophy</span>
            </h4>
            <p class="text-xs sm:text-sm text-slate-300 light:text-slate-600 leading-relaxed">
              I focus on writing clean, maintainable code and pairing strong backend architecture with sharp visual design. Whether engineering a database-driven Laravel web platform, building a smooth Flutter mobile app, or designing clear graphics and interfaces, my goal is to deliver software that feels reliable, modern, and effortless to use.
            </p>
          </div>
        </div>

      </div>

    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue'
import { usePortfolioStore } from '@/stores/portfolio'
import { 
  User, MapPin, GraduationCap, Code, Mail, Compass 
} from 'lucide-vue-next'

const portfolioStore = usePortfolioStore()

const aboutBio = computed(() => {
  return portfolioStore.settings.about_bio || 
    "My name is Eyob Wendmamagegn. I am a software developer and Woldia University graduate based in Ethiopia, focused on building practical, modern digital products that solve real-world problems.\n\nI specialize in web development with a strong focus on Laravel and Vue.js — designing scalable backends, clean RESTful APIs, and responsive user interfaces. Alongside web engineering, I build cross-platform mobile applications with Flutter for Android and iOS, and I also work on graphic design to bring strong visual identity and polished presentation to every project.\n\nMy goal is to keep growing as a full-stack engineer and designer, combining reliable Laravel systems, smooth Flutter mobile experiences, and clean visuals into software that makes people's work easier."
})
</script>
