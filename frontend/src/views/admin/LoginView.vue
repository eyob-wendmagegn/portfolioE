<template>
  <div class="min-h-screen bg-slate-950 light:bg-slate-900 flex items-center justify-center p-4 relative overflow-hidden">
    <!-- Dark Background with Subtle Grid Pattern & Ambient Gradients -->
    <div class="fixed inset-0 bg-grid-pattern opacity-30 pointer-events-none"></div>
    <div class="glow-blob-blue w-96 h-96 -top-20 -left-20 opacity-40"></div>
    <div class="glow-blob-purple w-96 h-96 -bottom-20 -right-20 opacity-30"></div>

    <div class="relative z-10 w-full max-w-md">
      <!-- Centered Card inspired by screenshot -->
      <div class="p-8 sm:p-10 rounded-3xl bg-slate-900/90 border border-slate-800 shadow-2xl backdrop-blur-xl">
        
        <!-- Header -->
        <div class="text-center mb-8">
          <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center text-white mx-auto mb-4 shadow-lg shadow-blue-500/25 border border-white/20">
            <Lock class="w-6 h-6" />
          </div>

          <h1 class="text-2xl font-extrabold text-white tracking-tight">Admin CMS Portal</h1>
          <p class="text-xs text-slate-400 mt-1.5">
            Sign in to manage projects, screenshots, and portfolio content.
          </p>
        </div>

        <!-- Success Banner (e.g. after password reset) -->
        <div 
          v-if="successMessage" 
          class="mb-6 p-3.5 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-xs flex items-start gap-2.5"
        >
          <CheckCircle2 class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" />
          <span>{{ successMessage }}</span>
        </div>

        <!-- Alert Error Banner -->
        <div 
          v-if="errorMessage" 
          class="mb-6 p-3.5 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs flex items-start gap-2.5"
        >
          <AlertCircle class="w-4 h-4 text-rose-400 shrink-0 mt-0.5" />
          <span>{{ errorMessage }}</span>
        </div>

        <!-- Login Form -->
        <form @submit.prevent="handleLogin" class="space-y-5">
          <!-- Email Field -->
          <div>
            <label for="admin-email" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">
              Email Address
            </label>
            <div class="relative">
              <Mail class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2" />
              <input 
                id="admin-email"
                v-model="email" 
                type="email" 
                required
                autocomplete="email"
                placeholder="eyobnigata18@gmail.com"
                class="w-full pl-10 pr-4 py-3 rounded-xl text-sm bg-slate-950/80 border border-slate-800 text-white placeholder:text-slate-600 focus:border-blue-500 focus:outline-none transition-colors"
              />
            </div>
          </div>

          <!-- Password Field with Show/Hide Toggle -->
          <div>
            <div class="flex items-center justify-between mb-1.5">
              <label for="admin-password" class="block text-xs font-bold uppercase tracking-wider text-slate-300">
                Password
              </label>
              <button
                type="button"
                @click="openForgotModal"
                class="text-xs font-semibold text-blue-400 hover:text-blue-300 hover:underline transition-colors cursor-pointer"
              >
                Forgot password?
              </button>
            </div>
            <div class="relative">
              <KeyRound class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2" />
              <input 
                id="admin-password"
                v-model="password" 
                :type="showPassword ? 'text' : 'password'" 
                required
                autocomplete="current-password"
                placeholder="••••••••••••"
                class="w-full pl-10 pr-11 py-3 rounded-xl text-sm bg-slate-950/80 border border-slate-800 text-white placeholder:text-slate-600 focus:border-blue-500 focus:outline-none transition-colors"
              />
              <button 
                type="button" 
                @click="showPassword = !showPassword"
                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300 focus:outline-none"
                tabindex="-1"
              >
                <EyeOff v-if="showPassword" class="w-4 h-4" />
                <Eye v-else class="w-4 h-4" />
              </button>
            </div>
          </div>

          <!-- Gradient Sign-in Button -->
          <button 
            type="submit" 
            :disabled="authStore.loading"
            class="w-full py-3.5 rounded-xl font-bold text-sm text-white bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 hover:from-blue-500 hover:via-indigo-500 hover:to-purple-500 shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 hover:-translate-y-0.5 active:translate-y-0 transition-all flex items-center justify-center gap-2 disabled:opacity-50"
          >
            <Loader2 v-if="authStore.loading" class="w-4 h-4 animate-spin" />
            <span v-else>Sign In to Dashboard</span>
          </button>
        </form>

        <!-- Back to Portfolio -->
        <div class="mt-8 pt-6 border-t border-slate-800 text-center">
          <router-link 
            to="/" 
            class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-400 hover:text-white transition-colors"
          >
            <ArrowLeft class="w-3.5 h-3.5" />
            <span>Return to Public Portfolio</span>
          </router-link>
        </div>

      </div>
    </div>

    <!-- Forgot Password OTP Modal Dialog -->
    <div
      v-if="showForgotModal"
      class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md"
      @click.self="closeForgotModal"
    >
      <div class="relative w-full max-w-md rounded-3xl bg-slate-900 border border-slate-800 p-6 sm:p-8 shadow-2xl space-y-5">
        <!-- Modal Header -->
        <div class="flex items-start justify-between gap-3">
          <div>
            <h2 class="text-lg font-extrabold text-white tracking-tight">
              {{ forgotStep === 1 ? 'Reset Admin Password' : 'Enter OTP & New Password' }}
            </h2>
            <p class="text-xs text-slate-400 mt-1">
              {{
                forgotStep === 1
                  ? 'Enter your admin email address to receive a 6-digit OTP code.'
                  : `Enter the 6-digit code sent to ${forgotEmail} and choose a new password.`
              }}
            </p>
          </div>
          <button
            type="button"
            @click="closeForgotModal"
            class="p-1.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition-colors"
            aria-label="Close dialog"
          >
            <X class="w-5 h-5" />
          </button>
        </div>

        <!-- Feedback Banners -->
        <div
          v-if="forgotInfo"
          class="p-3 rounded-xl bg-blue-500/10 border border-blue-500/30 text-blue-300 text-xs flex items-start gap-2"
        >
          <CheckCircle2 class="w-4 h-4 text-blue-400 shrink-0 mt-0.5" />
          <span>{{ forgotInfo }}</span>
        </div>

        <div
          v-if="forgotError"
          class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs flex items-start gap-2"
        >
          <AlertCircle class="w-4 h-4 text-rose-400 shrink-0 mt-0.5" />
          <span>{{ forgotError }}</span>
        </div>

        <!-- Step 1: Email Box -> Send OTP -->
        <form v-if="forgotStep === 1" @submit.prevent="sendOtp" class="space-y-4">
          <div>
            <label for="forgot-email" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">
              Admin Email Address
            </label>
            <div class="relative">
              <Mail class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2" />
              <input
                id="forgot-email"
                v-model="forgotEmail"
                type="email"
                required
                autocomplete="email"
                placeholder="eyobnigata18@gmail.com"
                class="w-full pl-10 pr-4 py-3 rounded-xl text-sm bg-slate-950/80 border border-slate-800 text-white placeholder:text-slate-600 focus:border-blue-500 focus:outline-none transition-colors"
              />
            </div>
          </div>

          <div class="flex items-center justify-end gap-2 pt-2">
            <button
              type="button"
              @click="closeForgotModal"
              class="px-4 py-2.5 rounded-xl text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-300 transition-colors"
            >
              Cancel
            </button>
            <button
              type="submit"
              :disabled="forgotLoading || !forgotEmail.trim()"
              class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white shadow-md disabled:opacity-50 transition-all"
            >
              <Loader2 v-if="forgotLoading" class="w-3.5 h-3.5 animate-spin" />
              <span>{{ forgotLoading ? 'Sending OTP...' : 'Send OTP' }}</span>
            </button>
          </div>
        </form>

        <!-- Step 2: OTP + New Password + Confirm Password -->
        <form v-else @submit.prevent="submitResetPassword" class="space-y-4">
          <div>
            <label for="forgot-otp" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">
              6-Digit OTP Code
            </label>
            <input
              id="forgot-otp"
              v-model="otpCode"
              type="text"
              inputmode="numeric"
              maxlength="6"
              required
              autocomplete="one-time-code"
              placeholder="000000"
              @input="otpCode = otpCode.replace(/\D/g, '').slice(0, 6)"
              class="w-full px-4 py-3 rounded-xl text-center text-xl font-extrabold font-mono tracking-[0.5em] bg-slate-950/80 border border-slate-800 text-blue-400 placeholder:text-slate-700 focus:border-blue-500 focus:outline-none transition-colors"
            />
          </div>

          <div>
            <label for="new-password" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">
              New Password
            </label>
            <div class="relative">
              <KeyRound class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2" />
              <input
                id="new-password"
                v-model="newPassword"
                :type="showNewPassword ? 'text' : 'password'"
                required
                minlength="8"
                autocomplete="new-password"
                placeholder="At least 8 characters"
                class="w-full pl-10 pr-11 py-2.5 rounded-xl text-sm bg-slate-950/80 border border-slate-800 text-white placeholder:text-slate-600 focus:border-blue-500 focus:outline-none transition-colors"
              />
              <button
                type="button"
                @click="showNewPassword = !showNewPassword"
                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300"
                tabindex="-1"
              >
                <EyeOff v-if="showNewPassword" class="w-4 h-4" />
                <Eye v-else class="w-4 h-4" />
              </button>
            </div>
          </div>

          <div>
            <label for="confirm-password" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">
              Confirm New Password
            </label>
            <div class="relative">
              <KeyRound class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2" />
              <input
                id="confirm-password"
                v-model="confirmPassword"
                :type="showConfirmPassword ? 'text' : 'password'"
                required
                minlength="8"
                autocomplete="new-password"
                placeholder="Re-enter new password"
                class="w-full pl-10 pr-11 py-2.5 rounded-xl text-sm bg-slate-950/80 border border-slate-800 text-white placeholder:text-slate-600 focus:border-blue-500 focus:outline-none transition-colors"
              />
              <button
                type="button"
                @click="showConfirmPassword = !showConfirmPassword"
                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300"
                tabindex="-1"
              >
                <EyeOff v-if="showConfirmPassword" class="w-4 h-4" />
                <Eye v-else class="w-4 h-4" />
              </button>
            </div>
          </div>

          <div class="flex items-center justify-between text-xs pt-1">
            <button
              type="button"
              @click="forgotStep = 1; forgotError = ''; forgotInfo = ''"
              class="text-slate-400 hover:text-white transition-colors"
            >
              Change email
            </button>
            <button
              type="button"
              @click="sendOtp"
              :disabled="forgotLoading || resendCooldown > 0"
              class="text-blue-400 hover:text-blue-300 disabled:text-slate-500 transition-colors font-semibold"
            >
              {{ resendCooldown > 0 ? `Resend OTP in ${resendCooldown}s` : 'Resend OTP' }}
            </button>
          </div>

          <button
            type="submit"
            :disabled="forgotLoading"
            class="w-full py-3 rounded-xl font-bold text-sm text-white bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 hover:from-blue-500 hover:via-indigo-500 hover:to-purple-500 shadow-lg disabled:opacity-50 transition-all flex items-center justify-center gap-2"
          >
            <Loader2 v-if="forgotLoading" class="w-4 h-4 animate-spin" />
            <span>{{ forgotLoading ? 'Updating Password...' : 'Change Password' }}</span>
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onUnmounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import api from '@/services/api'
import { 
  Lock, Mail, KeyRound, Eye, EyeOff, Loader2, ArrowLeft, AlertCircle, CheckCircle2, X 
} from 'lucide-vue-next'

const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()

const email = ref('eyobnigata18@gmail.com')
const password = ref('')
const showPassword = ref(false)
const errorMessage = ref('')
const successMessage = ref('')

// Forgot Password OTP Modal State
const showForgotModal = ref(false)
const forgotStep = ref(1)
const forgotEmail = ref('')
const otpCode = ref('')
const newPassword = ref('')
const confirmPassword = ref('')
const showNewPassword = ref(false)
const showConfirmPassword = ref(false)
const forgotLoading = ref(false)
const forgotError = ref('')
const forgotInfo = ref('')
const resendCooldown = ref(0)
let cooldownTimer = null

function startCooldown(seconds = 60) {
  resendCooldown.value = seconds
  if (cooldownTimer) clearInterval(cooldownTimer)
  cooldownTimer = setInterval(() => {
    resendCooldown.value = Math.max(0, resendCooldown.value - 1)
    if (resendCooldown.value === 0) {
      clearInterval(cooldownTimer)
      cooldownTimer = null
    }
  }, 1000)
}

function openForgotModal() {
  forgotEmail.value = email.value || ''
  forgotStep.value = 1
  otpCode.value = ''
  newPassword.value = ''
  confirmPassword.value = ''
  forgotError.value = ''
  forgotInfo.value = ''
  showForgotModal.value = true
}

function closeForgotModal() {
  showForgotModal.value = false
  forgotError.value = ''
  forgotInfo.value = ''
}

async function sendOtp() {
  if (!forgotEmail.value.trim()) return
  forgotLoading.value = true
  forgotError.value = ''
  forgotInfo.value = ''

  try {
    const res = await api.post('/admin/forgot-password', {
      email: forgotEmail.value.trim(),
    })
    forgotStep.value = 2
    forgotInfo.value = res.data?.message || 'A 6-digit OTP code has been sent to your email.'
    startCooldown(60)
  } catch (err) {
    forgotError.value =
      err.response?.data?.errors?.email?.[0] ||
      err.response?.data?.message ||
      'Failed to send OTP. Please check your email and try again.'
  } finally {
    forgotLoading.value = false
  }
}

async function submitResetPassword() {
  forgotError.value = ''
  forgotInfo.value = ''

  if (otpCode.value.length !== 6) {
    forgotError.value = 'Please enter the full 6-digit OTP code.'
    return
  }

  if (newPassword.value.length < 8) {
    forgotError.value = 'New password must be at least 8 characters long.'
    return
  }

  if (newPassword.value !== confirmPassword.value) {
    forgotError.value = 'New password and confirm password do not match.'
    return
  }

  forgotLoading.value = true
  try {
    const res = await api.post('/admin/reset-password', {
      email: forgotEmail.value.trim(),
      otp: otpCode.value.trim(),
      password: newPassword.value,
      password_confirmation: confirmPassword.value,
    })

    email.value = forgotEmail.value.trim()
    password.value = ''
    errorMessage.value = ''
    successMessage.value = res.data?.message || 'Password reset successfully! You can now sign in.'
    closeForgotModal()
  } catch (err) {
    const errors = err.response?.data?.errors
    if (errors && typeof errors === 'object') {
      forgotError.value = Object.values(errors).flat()[0] || err.response?.data?.message
    } else {
      forgotError.value = err.response?.data?.message || 'Failed to reset password. Please check your OTP and try again.'
    }
  } finally {
    forgotLoading.value = false
  }
}

async function handleLogin() {
  errorMessage.value = ''
  successMessage.value = ''
  try {
    await authStore.login(email.value, password.value)
    const redirect = route.query.redirect || '/admin/dashboard'
    router.push(redirect)
  } catch (err) {
    errorMessage.value = authStore.error || 'Invalid credentials. Please verify your email and password.'
  }
}

onUnmounted(() => {
  if (cooldownTimer) clearInterval(cooldownTimer)
})
</script>
