<template>
  <div class="relative bg-slate-950 light:bg-slate-50 min-h-screen overflow-x-clip text-slate-100 light:text-slate-900 selection:bg-blue-600/30">
    <!-- Subtle Grid Background Pattern -->
    <div class="fixed inset-0 bg-grid-pattern pointer-events-none opacity-40 z-0"></div>

    <!-- Navigation Bar -->
    <Navbar />

    <!-- Main Content Flow (renders immediately using cache/defaults while refreshing in background) -->
    <main class="relative z-10">
      <!-- Slim non-blocking sync indicator bar -->
      <div
        v-if="portfolioStore.loading"
        class="fixed top-0 left-0 right-0 h-0.5 z-[60] bg-gradient-to-r from-blue-500 via-indigo-500 to-fuchsia-500 animate-pulse"
        aria-hidden="true"
      ></div>

      <!-- API Connection Error Banner -->
      <div
        v-if="portfolioStore.error && !portfolioStore.isHydrated"
        class="fixed bottom-4 left-4 right-4 sm:left-auto sm:right-6 sm:max-w-md z-50 p-4 rounded-2xl bg-rose-950/95 border border-rose-500/40 text-rose-100 shadow-2xl backdrop-blur-md flex items-start justify-between gap-3"
      >
        <div class="text-xs leading-relaxed">
          <p class="font-bold text-rose-300">Unable to load live portfolio data</p>
          <p class="text-rose-200/80 mt-0.5">{{ portfolioStore.error }}</p>
        </div>
        <button
          @click="retryLoad"
          class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-rose-600 hover:bg-rose-500 text-white shrink-0 transition-colors"
        >
          Retry
        </button>
      </div>

      <!-- Hero Section -->
      <div class="animate-page-enter">
        <HeroSection />
      </div>

      <!-- Professional Summary / Pillars & Dynamic Stats -->
      <div class="animate-page-enter animate-delay-1">
        <StatsSection />
      </div>

      <!-- Featured Projects Showcase -->
      <div class="reveal-on-scroll">
        <FeaturedProjects @select-project="openProjectModal" />
      </div>

      <!-- Full Work / Projects Section with Category Filters & Search -->
      <div class="reveal-on-scroll">
        <WorkProjectsSection @select-project="openProjectModal" />
      </div>

      <!-- Skills & Technologies -->
      <div class="reveal-on-scroll">
        <SkillsSection />
      </div>

      <!-- About Me Section -->
      <div class="reveal-on-scroll">
        <AboutSection />
      </div>

      <!-- Contact Section -->
      <div class="reveal-on-scroll">
        <ContactSection />
      </div>
    </main>

    <!-- Footer -->
    <Footer />

    <!-- Detailed Project Modal -->
    <ProjectModal 
      :project="selectedProject" 
      @close="selectedProject = null" 
    />
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { usePortfolioStore } from '@/stores/portfolio'

import Navbar from '@/components/Navbar.vue'
import HeroSection from '@/components/HeroSection.vue'
import StatsSection from '@/components/StatsSection.vue'
import FeaturedProjects from '@/components/FeaturedProjects.vue'
import WorkProjectsSection from '@/components/WorkProjectsSection.vue'
import SkillsSection from '@/components/SkillsSection.vue'
import AboutSection from '@/components/AboutSection.vue'
import ContactSection from '@/components/ContactSection.vue'
import Footer from '@/components/Footer.vue'
import ProjectModal from '@/components/ProjectModal.vue'

const portfolioStore = usePortfolioStore()
const selectedProject = ref(null)
let revealObserver = null

function openProjectModal(project) {
  selectedProject.value = project
}

async function retryLoad() {
  try {
    await portfolioStore.fetchPortfolio()
  } catch (e) {
    console.error('Failed reloading portfolio data', e)
  }
}

function setupScrollReveal() {
  const targets = document.querySelectorAll('.reveal-on-scroll')
  if (!('IntersectionObserver' in window)) {
    targets.forEach((el) => el.classList.add('is-visible'))
    return
  }

  revealObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible')
          revealObserver?.unobserve(entry.target)
        }
      })
    },
    { threshold: 0.08, rootMargin: '0px 0px -30px 0px' }
  )

  targets.forEach((el) => revealObserver.observe(el))
}

onMounted(async () => {
  setupScrollReveal()
  try {
    await portfolioStore.fetchPortfolio()
  } catch (e) {
    console.error('Failed loading portfolio data', e)
  }
})

onUnmounted(() => {
  if (revealObserver) {
    revealObserver.disconnect()
    revealObserver = null
  }
})
</script>
