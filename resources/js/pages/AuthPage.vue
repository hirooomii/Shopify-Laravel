<template>
  <div class="auth-root">
    <!-- Background -->
    <div class="bg-grid"></div>
    <div class="bg-glow"></div>

    <div class="auth-container">
      <!-- Brand -->
      <div class="brand">
        <div class="brand-icon">
          <svg width="28" height="28" viewBox="0 0 28 28" fill="none">
            <path d="M14 2L24 8V20L14 26L4 20V8L14 2Z" fill="currentColor" opacity="0.15"/>
            <path d="M14 2L24 8V20L14 26L4 20V8L14 2Z" stroke="currentColor" stroke-width="1.5"/>
            <circle cx="14" cy="14" r="4" fill="currentColor"/>
          </svg>
        </div>
        <span class="brand-name">ShopConnect</span>
      </div>

      <!-- Card -->
      <div class="card">
        <!-- Tabs -->
        <div class="tabs" v-if="mode !== 'forgot'">
          <button :class="['tab', { active: mode === 'login' }]" @click="mode = 'login'">Sign In</button>
          <button :class="['tab', { active: mode === 'register' }]" @click="mode = 'register'">Sign Up</button>
          <div class="tab-indicator" :style="{ left: mode === 'login' ? '4px' : 'calc(50% + 4px)' }"></div>
        </div>

        <!-- Alert -->
        <transition name="fade">
          <div v-if="alert.message" :class="['alert', alert.type]">
            <span>{{ alert.message }}</span>
            <button class="alert-close" @click="alert.message = ''">×</button>
          </div>
        </transition>

        <!-- LOGIN FORM -->
        <transition name="slide" mode="out-in">
        <form v-if="mode === 'login'" key="login" @submit.prevent="handleLogin" class="form">
          <div class="field">
            <label>Email Address</label>
            <div class="input-wrap">
              <svg class="input-icon" viewBox="0 0 20 20" fill="none">
                <path d="M3 5h14M3 5l7 7 7-7M3 5v10h14V5" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
              </svg>
              <input type="email" v-model="loginForm.email" placeholder="you@example.com" required />
            </div>
          </div>
          <div class="field">
            <label>
              Password
              <button type="button" class="forgot-link" @click="mode = 'forgot'">Forgot password?</button>
            </label>
            <div class="input-wrap">
              <svg class="input-icon" viewBox="0 0 20 20" fill="none">
                <rect x="4" y="9" width="12" height="9" rx="1.5" stroke="currentColor" stroke-width="1.5"/>
                <path d="M7 9V6a3 3 0 016 0v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
              </svg>
              <input :type="showPass ? 'text' : 'password'" v-model="loginForm.password" placeholder="••••••••" required />
              <button type="button" class="eye-btn" @click="showPass = !showPass">
                <svg v-if="!showPass" viewBox="0 0 20 20" fill="none"><path d="M2 10s3-6 8-6 8 6 8 6-3 6-8 6-8-6-8-6z" stroke="currentColor" stroke-width="1.5"/><circle cx="10" cy="10" r="2.5" stroke="currentColor" stroke-width="1.5"/></svg>
                <svg v-else viewBox="0 0 20 20" fill="none"><path d="M3 3l14 14M8.5 8.5A2.5 2.5 0 0013 12M4.5 5.5C3 7 2 9 2 10s3 6 8 6a9 9 0 004.5-1.2M7 4.2A9 9 0 0118 10c-.5 1.5-1.5 3-3 4.2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
              </button>
            </div>
          </div>
          <button type="submit" class="btn-primary" :disabled="loading">
            <span v-if="!loading">Sign In</span>
            <span v-else class="spinner"></span>
          </button>

          <div class="divider"><span>or continue with</span></div>

          <a href="/auth/shopify" class="btn-shopify">
            <svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
              <path d="M15.337 23.979l5.394-1.167s-1.948-13.177-1.963-13.27c-.016-.09-.09-.15-.166-.15-.076 0-1.448-.03-1.448-.03s-.96-.946-1.066-1.05v-.002c-.002 16.013-.002 15.517.249 15.669zm-2.5.54l.685-16.306s-.84-.046-1.117-.076c-.126-.014-.247-.023-.366-.023-1.073 0-1.79.53-2.373 1.098l-.263 15.016 3.434.29zm-4.18-.356l.254-14.67C8.204 10.01 7.4 11.3 7.4 13.036c0 1.054.369 1.876.928 2.5l-.072 8.303-1.557.323.002-.001-.044.002zm8.64-20.5c-.016-.016-.938-.906-.938-.906s-1.29-1.397-3.612-1.397C10.136 1.36 7.5 4.02 7.062 7.964c-.03.253-.05.51-.066.773-.9.28-1.527.473-1.527.473L4.5 23.5l11.797 2.042V3.663z"/>
            </svg>
            Continue with Shopify
          </a>
        </form>

        <!-- REGISTER FORM -->
        <form v-else-if="mode === 'register'" key="register" @submit.prevent="handleRegister" class="form">
          <div class="field">
            <label>Full Name</label>
            <div class="input-wrap">
              <svg class="input-icon" viewBox="0 0 20 20" fill="none">
                <circle cx="10" cy="7" r="3" stroke="currentColor" stroke-width="1.5"/>
                <path d="M3 17c0-3.314 3.134-6 7-6s7 2.686 7 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
              </svg>
              <input type="text" v-model="registerForm.name" placeholder="John Doe" required />
            </div>
          </div>
          <div class="field">
            <label>Email Address</label>
            <div class="input-wrap">
              <svg class="input-icon" viewBox="0 0 20 20" fill="none">
                <path d="M3 5h14M3 5l7 7 7-7M3 5v10h14V5" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
              </svg>
              <input type="email" v-model="registerForm.email" placeholder="you@example.com" required />
            </div>
          </div>
          <div class="field">
            <label>Password</label>
            <div class="input-wrap">
              <svg class="input-icon" viewBox="0 0 20 20" fill="none">
                <rect x="4" y="9" width="12" height="9" rx="1.5" stroke="currentColor" stroke-width="1.5"/>
                <path d="M7 9V6a3 3 0 016 0v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
              </svg>
              <input :type="showPass ? 'text' : 'password'" v-model="registerForm.password" placeholder="Min. 8 characters" required />
              <button type="button" class="eye-btn" @click="showPass = !showPass">
                <svg v-if="!showPass" viewBox="0 0 20 20" fill="none"><path d="M2 10s3-6 8-6 8 6 8 6-3 6-8 6-8-6-8-6z" stroke="currentColor" stroke-width="1.5"/><circle cx="10" cy="10" r="2.5" stroke="currentColor" stroke-width="1.5"/></svg>
                <svg v-else viewBox="0 0 20 20" fill="none"><path d="M3 3l14 14M8.5 8.5A2.5 2.5 0 0013 12M4.5 5.5C3 7 2 9 2 10s3 6 8 6a9 9 0 004.5-1.2M7 4.2A9 9 0 0118 10c-.5 1.5-1.5 3-3 4.2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
              </button>
            </div>
          </div>
          <div class="field">
            <label>Confirm Password</label>
            <div class="input-wrap">
              <svg class="input-icon" viewBox="0 0 20 20" fill="none">
                <rect x="4" y="9" width="12" height="9" rx="1.5" stroke="currentColor" stroke-width="1.5"/>
                <path d="M7 9V6a3 3 0 016 0v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
              </svg>
              <input type="password" v-model="registerForm.password_confirmation" placeholder="Repeat password" required />
            </div>
          </div>
          <button type="submit" class="btn-primary" :disabled="loading">
            <span v-if="!loading">Create Account</span>
            <span v-else class="spinner"></span>
          </button>

          <div class="divider"><span>or</span></div>

          <a href="/auth/shopify" class="btn-shopify">
            <svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
              <path d="M15.337 23.979l5.394-1.167s-1.948-13.177-1.963-13.27c-.016-.09-.09-.15-.166-.15-.076 0-1.448-.03-1.448-.03s-.96-.946-1.066-1.05v-.002c-.002 16.013-.002 15.517.249 15.669zm-2.5.54l.685-16.306s-.84-.046-1.117-.076c-.126-.014-.247-.023-.366-.023-1.073 0-1.79.53-2.373 1.098l-.263 15.016 3.434.29zm-4.18-.356l.254-14.67C8.204 10.01 7.4 11.3 7.4 13.036c0 1.054.369 1.876.928 2.5l-.072 8.303-1.557.323.002-.001-.044.002zm8.64-20.5c-.016-.016-.938-.906-.938-.906s-1.29-1.397-3.612-1.397C10.136 1.36 7.5 4.02 7.062 7.964c-.03.253-.05.51-.066.773-.9.28-1.527.473-1.527.473L4.5 23.5l11.797 2.042V3.663z"/>
            </svg>
            Sign up with Shopify
          </a>
        </form>

        <!-- FORGOT PASSWORD FORM -->
        <form v-else key="forgot" @submit.prevent="handleForgot" class="form">
          <button type="button" class="back-btn" @click="mode = 'login'">
            ← Back to Sign In
          </button>
          <div class="forgot-header">
            <div class="forgot-icon">
              <svg viewBox="0 0 24 24" fill="none" width="28" height="28">
                <path d="M12 15v2m0-8v4m0 0a4 4 0 100-8 4 4 0 000 8z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/>
              </svg>
            </div>
            <h2>Reset Password</h2>
            <p>Enter your email and we'll send you a reset link.</p>
          </div>
          <div class="field">
            <label>Email Address</label>
            <div class="input-wrap">
              <svg class="input-icon" viewBox="0 0 20 20" fill="none">
                <path d="M3 5h14M3 5l7 7 7-7M3 5v10h14V5" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
              </svg>
              <input type="email" v-model="forgotEmail" placeholder="you@example.com" required />
            </div>
          </div>
          <button type="submit" class="btn-primary" :disabled="loading">
            <span v-if="!loading">Send Reset Link</span>
            <span v-else class="spinner"></span>
          </button>
        </form>
        </transition>
      </div>

      <p class="footer-note">
        By continuing, you agree to our
        <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import axios from 'axios'

const mode = ref('login')
const showPass = ref(false)
const loading = ref(false)
const forgotEmail = ref('')

const alert = reactive({ message: '', type: 'success' })

const loginForm = reactive({ email: '', password: '' })
const registerForm = reactive({ name: '', email: '', password: '', password_confirmation: '' })

function showAlert(message, type = 'error') {
  alert.message = message
  alert.type = type
  setTimeout(() => alert.message = '', 5000)
}

async function handleLogin() {
  loading.value = true
  try {
    const res = await axios.post('/auth/login', loginForm)
    window.location.href = res.data.redirect
  } catch (e) {
    showAlert(e.response?.data?.message || 'Login failed. Please try again.')
  } finally {
    loading.value = false
  }
}

async function handleRegister() {
  if (registerForm.password !== registerForm.password_confirmation) {
    return showAlert('Passwords do not match.')
  }
  loading.value = true
  try {
    const res = await axios.post('/auth/register', registerForm)
    window.location.href = res.data.redirect
  } catch (e) {
    const errors = e.response?.data?.errors
    const msg = errors ? Object.values(errors).flat()[0] : 'Registration failed.'
    showAlert(msg)
  } finally {
    loading.value = false
  }
}

async function handleForgot() {
  loading.value = true
  try {
    const res = await axios.post('/auth/forgot-password', { email: forgotEmail.value })
    showAlert(res.data.message, 'success')
    forgotEmail.value = ''
  } catch (e) {
    showAlert(e.response?.data?.message || 'Something went wrong.')
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap');

* { box-sizing: border-box; margin: 0; padding: 0; }

.auth-root {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #0a0a0f;
  font-family: 'DM Sans', sans-serif;
  position: relative;
  overflow: hidden;
  padding: 2rem;
}

.bg-grid {
  position: fixed;
  inset: 0;
  background-image:
    linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
  background-size: 48px 48px;
}

.bg-glow {
  position: fixed;
  top: -20%;
  left: 50%;
  transform: translateX(-50%);
  width: 600px;
  height: 600px;
  background: radial-gradient(ellipse, rgba(149, 76, 233, 0.15) 0%, transparent 70%);
  pointer-events: none;
}

.auth-container {
  width: 100%;
  max-width: 420px;
  position: relative;
  z-index: 1;
}

/* Brand */
.brand {
  display: flex;
  align-items: center;
  gap: 10px;
  justify-content: center;
  margin-bottom: 2rem;
  color: #fff;
}
.brand-icon {
  width: 44px;
  height: 44px;
  background: linear-gradient(135deg, #954ce9, #5c2d8a);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
}
.brand-name {
  font-family: 'Instrument Serif', serif;
  font-size: 1.6rem;
  letter-spacing: -0.5px;
  color: #fff;
}

/* Card */
.card {
  background: rgba(255,255,255,0.04);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 20px;
  padding: 2rem;
  backdrop-filter: blur(20px);
}

/* Tabs */
.tabs {
  display: flex;
  background: rgba(255,255,255,0.05);
  border-radius: 10px;
  padding: 4px;
  position: relative;
  margin-bottom: 1.5rem;
}
.tab {
  flex: 1;
  padding: 8px;
  background: none;
  border: none;
  color: rgba(255,255,255,0.4);
  font-family: 'DM Sans', sans-serif;
  font-size: 0.875rem;
  font-weight: 500;
  cursor: pointer;
  border-radius: 7px;
  position: relative;
  z-index: 1;
  transition: color 0.2s;
}
.tab.active { color: #fff; }
.tab-indicator {
  position: absolute;
  top: 4px;
  width: calc(50% - 8px);
  height: calc(100% - 8px);
  background: rgba(149, 76, 233, 0.4);
  border-radius: 7px;
  transition: left 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  border: 1px solid rgba(149,76,233,0.3);
}

/* Alert */
.alert {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 10px 14px;
  border-radius: 10px;
  font-size: 0.85rem;
  margin-bottom: 1rem;
  gap: 8px;
}
.alert.error { background: rgba(239,68,68,0.15); color: #fca5a5; border: 1px solid rgba(239,68,68,0.2); }
.alert.success { background: rgba(34,197,94,0.15); color: #86efac; border: 1px solid rgba(34,197,94,0.2); }
.alert-close { background: none; border: none; color: inherit; cursor: pointer; font-size: 1.2rem; line-height: 1; opacity: 0.7; }

/* Form */
.form { display: flex; flex-direction: column; gap: 1rem; }
.field { display: flex; flex-direction: column; gap: 6px; }
label {
  font-size: 0.8rem;
  font-weight: 500;
  color: rgba(255,255,255,0.5);
  text-transform: uppercase;
  letter-spacing: 0.05em;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.forgot-link {
  background: none;
  border: none;
  color: #954ce9;
  font-size: 0.8rem;
  cursor: pointer;
  font-family: 'DM Sans', sans-serif;
  text-transform: none;
  letter-spacing: 0;
  padding: 0;
}
.forgot-link:hover { color: #b07aef; }

.input-wrap {
  position: relative;
  display: flex;
  align-items: center;
}
.input-icon {
  position: absolute;
  left: 12px;
  width: 16px;
  height: 16px;
  color: rgba(255,255,255,0.25);
  pointer-events: none;
}
.input-wrap input {
  width: 100%;
  padding: 11px 40px 11px 38px;
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 10px;
  color: #fff;
  font-family: 'DM Sans', sans-serif;
  font-size: 0.9rem;
  outline: none;
  transition: border-color 0.2s, background 0.2s;
}
.input-wrap input::placeholder { color: rgba(255,255,255,0.2); }
.input-wrap input:focus {
  border-color: rgba(149,76,233,0.5);
  background: rgba(149,76,233,0.05);
}
.eye-btn {
  position: absolute;
  right: 10px;
  background: none;
  border: none;
  color: rgba(255,255,255,0.3);
  cursor: pointer;
  padding: 4px;
  display: flex;
}
.eye-btn svg { width: 16px; height: 16px; }
.eye-btn:hover { color: rgba(255,255,255,0.6); }

/* Buttons */
.btn-primary {
  width: 100%;
  padding: 12px;
  background: linear-gradient(135deg, #954ce9, #6a25b0);
  border: none;
  border-radius: 10px;
  color: #fff;
  font-family: 'DM Sans', sans-serif;
  font-size: 0.9rem;
  font-weight: 600;
  cursor: pointer;
  transition: opacity 0.2s, transform 0.1s;
  margin-top: 4px;
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 44px;
}
.btn-primary:hover:not(:disabled) { opacity: 0.9; transform: translateY(-1px); }
.btn-primary:disabled { opacity: 0.5; cursor: not-allowed; }

.btn-shopify {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  width: 100%;
  padding: 11px;
  background: rgba(149, 191, 71, 0.1);
  border: 1px solid rgba(149,191,71,0.25);
  border-radius: 10px;
  color: #95bf47;
  font-family: 'DM Sans', sans-serif;
  font-size: 0.9rem;
  font-weight: 500;
  text-decoration: none;
  transition: background 0.2s, border-color 0.2s;
}
.btn-shopify:hover {
  background: rgba(149, 191, 71, 0.18);
  border-color: rgba(149,191,71,0.4);
}

/* Divider */
.divider {
  display: flex;
  align-items: center;
  gap: 12px;
  color: rgba(255,255,255,0.2);
  font-size: 0.8rem;
}
.divider::before, .divider::after {
  content: '';
  flex: 1;
  height: 1px;
  background: rgba(255,255,255,0.08);
}

/* Forgot header */
.back-btn {
  background: none;
  border: none;
  color: rgba(255,255,255,0.4);
  font-family: 'DM Sans', sans-serif;
  font-size: 0.85rem;
  cursor: pointer;
  padding: 0;
  text-align: left;
  margin-bottom: 0.5rem;
  transition: color 0.2s;
}
.back-btn:hover { color: rgba(255,255,255,0.8); }
.forgot-header { text-align: center; margin-bottom: 0.5rem; }
.forgot-icon {
  width: 56px;
  height: 56px;
  background: rgba(149,76,233,0.15);
  border: 1px solid rgba(149,76,233,0.25);
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #954ce9;
  margin: 0 auto 1rem;
}
.forgot-header h2 {
  font-family: 'Instrument Serif', serif;
  font-size: 1.5rem;
  color: #fff;
  margin-bottom: 6px;
}
.forgot-header p { font-size: 0.85rem; color: rgba(255,255,255,0.4); }

/* Footer */
.footer-note {
  text-align: center;
  font-size: 0.75rem;
  color: rgba(255,255,255,0.2);
  margin-top: 1.25rem;
  line-height: 1.5;
}
.footer-note a { color: rgba(255,255,255,0.35); text-decoration: none; }
.footer-note a:hover { color: rgba(255,255,255,0.6); }

/* Spinner */
.spinner {
  width: 18px;
  height: 18px;
  border: 2px solid rgba(255,255,255,0.3);
  border-top-color: #fff;
  border-radius: 50%;
  animation: spin 0.7s linear infinite;
  display: inline-block;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* Transitions */
.fade-enter-active, .fade-leave-active { transition: opacity 0.3s; }
.fade-enter-from, .fade-leave-to { opacity: 0; }

.slide-enter-active, .slide-leave-active { transition: opacity 0.2s, transform 0.2s; }
.slide-enter-from { opacity: 0; transform: translateX(10px); }
.slide-leave-to { opacity: 0; transform: translateX(-10px); }
</style>