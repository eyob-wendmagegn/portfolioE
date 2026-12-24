import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '@/services/api'

const ADMIN_CACHE_KEY = 'eyob_admin_cache_v1'
const PUBLIC_CACHE_KEY = 'eyob_portfolio_cache_v1'

export const useAdminStore = defineStore('admin', () => {
  const stats = ref({})
  const recentMessages = ref([])
  const recentProjects = ref([])

  const projects = ref([])
  const categories = ref([])
  const technologies = ref([])

  const libraryDashboards = ref([])
  const skills = ref([])
  const services = ref([])
  const education = ref([])

  const messages = ref([])
  const unreadMessages = ref(0)

  const settings = ref({})

  const loaded = ref({
    dashboard: false,
    projects: false,
    libraryDashboards: false,
    skills: false,
    services: false,
    education: false,
    messages: false,
    settings: false,
  })

  const syncingCount = ref(0)
  const isSyncing = computed(() => syncingCount.value > 0)

  // Track in-flight promises to avoid duplicate simultaneous API calls
  const inFlight = {}

  function persist() {
    try {
      const payload = {
        stats: stats.value,
        recentMessages: recentMessages.value,
        recentProjects: recentProjects.value,
        projects: projects.value,
        categories: categories.value,
        technologies: technologies.value,
        libraryDashboards: libraryDashboards.value,
        skills: skills.value,
        services: services.value,
        education: education.value,
        messages: messages.value,
        unreadMessages: unreadMessages.value,
        settings: settings.value,
        loaded: loaded.value,
      }
      localStorage.setItem(ADMIN_CACHE_KEY, JSON.stringify(payload))
    } catch {
      // Ignore quota errors
    }
  }

  function hydrate() {
    try {
      const raw = localStorage.getItem(ADMIN_CACHE_KEY)
      if (!raw) return
      const data = JSON.parse(raw)
      if (!data || typeof data !== 'object') return

      if (data.stats) stats.value = data.stats
      if (Array.isArray(data.recentMessages)) recentMessages.value = data.recentMessages
      if (Array.isArray(data.recentProjects)) recentProjects.value = data.recentProjects
      if (Array.isArray(data.projects)) projects.value = data.projects
      if (Array.isArray(data.categories)) categories.value = data.categories
      if (Array.isArray(data.technologies)) technologies.value = data.technologies
      if (Array.isArray(data.libraryDashboards)) libraryDashboards.value = data.libraryDashboards
      if (Array.isArray(data.skills)) skills.value = data.skills
      if (Array.isArray(data.services)) services.value = data.services
      if (Array.isArray(data.education)) education.value = data.education
      if (Array.isArray(data.messages)) messages.value = data.messages
      if (typeof data.unreadMessages === 'number') unreadMessages.value = data.unreadMessages
      if (data.settings) settings.value = data.settings
      if (data.loaded) loaded.value = { ...loaded.value, ...data.loaded }
    } catch {
      // Ignore corrupt cache
    }
  }

  function invalidatePublicCache() {
    try {
      localStorage.removeItem(PUBLIC_CACHE_KEY)
    } catch {
      //
    }
  }

  function clearCache() {
    stats.value = {}
    recentMessages.value = []
    recentProjects.value = []
    projects.value = []
    categories.value = []
    technologies.value = []
    libraryDashboards.value = []
    skills.value = []
    services.value = []
    education.value = []
    messages.value = []
    unreadMessages.value = 0
    settings.value = {}
    Object.keys(loaded.value).forEach((k) => {
      loaded.value[k] = false
    })
    try {
      localStorage.removeItem(ADMIN_CACHE_KEY)
    } catch {
      //
    }
  }

  async function runTask(key, fn) {
    if (inFlight[key]) return inFlight[key]
    syncingCount.value++
    const promise = fn()
      .finally(() => {
        syncingCount.value = Math.max(0, syncingCount.value - 1)
        delete inFlight[key]
      })
    inFlight[key] = promise
    return promise
  }

  async function fetchDashboard() {
    return runTask('dashboard', async () => {
      const res = await api.get('/admin/dashboard/stats')
      stats.value = res.data.stats || {}
      recentMessages.value = res.data.recent_messages || []
      recentProjects.value = res.data.recent_projects || []
      unreadMessages.value = res.data.stats?.unread_messages || 0
      loaded.value.dashboard = true
      persist()
      return res.data
    })
  }

  async function fetchProjectsBundle() {
    return runTask('projects', async () => {
      const [pRes, cRes, tRes] = await Promise.all([
        api.get('/admin/projects'),
        api.get('/admin/categories'),
        api.get('/admin/technologies'),
      ])
      projects.value = pRes.data.data || []
      categories.value = cRes.data.data || []
      technologies.value = tRes.data.data || []
      loaded.value.projects = true
      persist()
      return { projects: projects.value, categories: categories.value, technologies: technologies.value }
    })
  }

  async function fetchLibraryDashboards() {
    return runTask('libraryDashboards', async () => {
      const res = await api.get('/admin/library-dashboards')
      libraryDashboards.value = res.data.data || []
      loaded.value.libraryDashboards = true
      persist()
      return libraryDashboards.value
    })
  }

  async function fetchSkills() {
    return runTask('skills', async () => {
      const res = await api.get('/admin/skills')
      skills.value = res.data.data || []
      loaded.value.skills = true
      persist()
      return skills.value
    })
  }

  async function fetchServices() {
    return runTask('services', async () => {
      const res = await api.get('/admin/services')
      services.value = res.data.data || []
      loaded.value.services = true
      persist()
      return services.value
    })
  }

  async function fetchEducation() {
    return runTask('education', async () => {
      const res = await api.get('/admin/education')
      education.value = res.data.data || []
      loaded.value.education = true
      persist()
      return education.value
    })
  }

  async function fetchMessages({ unread = false, search = '' } = {}) {
    const query = []
    if (unread) query.push('unread=1')
    if (search.trim()) query.push(`search=${encodeURIComponent(search.trim())}`)
    const url = '/admin/messages' + (query.length ? `?${query.join('&')}` : '')
    const isDefaultQuery = !unread && !search.trim()

    return runTask(isDefaultQuery ? 'messages' : `messages:${url}`, async () => {
      const res = await api.get(url)
      const list = res.data.data || []
      unreadMessages.value = res.data.unread_count || 0
      if (isDefaultQuery) {
        messages.value = list
        loaded.value.messages = true
        persist()
      }
      return { data: list, unread_count: unreadMessages.value }
    })
  }

  async function fetchSettings() {
    return runTask('settings', async () => {
      const res = await api.get('/admin/settings')
      settings.value = res.data.data || {}
      loaded.value.settings = true
      persist()
      return settings.value
    })
  }

  // Hydrate immediately on store creation
  hydrate()

  return {
    stats,
    recentMessages,
    recentProjects,
    projects,
    categories,
    technologies,
    libraryDashboards,
    skills,
    services,
    education,
    messages,
    unreadMessages,
    settings,
    loaded,
    isSyncing,
    persist,
    invalidatePublicCache,
    clearCache,
    fetchDashboard,
    fetchProjectsBundle,
    fetchLibraryDashboards,
    fetchSkills,
    fetchServices,
    fetchEducation,
    fetchMessages,
    fetchSettings,
  }
})
