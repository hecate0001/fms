<template>
  <FullScreenLayout>
    <div class="relative p-6 bg-white z-1 dark:bg-gray-900 sm:p-0">
      <div class="relative flex flex-col justify-center w-full h-screen lg:flex-row dark:bg-gray-900">
        <div class="flex flex-col flex-1 w-full lg:w-1/2">
          <div class="w-full max-w-md pt-10 mx-auto"></div>
          <div class="flex flex-col justify-center flex-1 w-full max-w-md mx-auto">
            <div>
              <div class="mb-5 sm:mb-8">
                <h1 class="mb-2 font-semibold text-gray-800 text-title-sm dark:text-white/90 sm:text-title-md">
                  Sign In
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                  Enter your email and password to sign in!
                </p>
              </div>
              <form @submit.prevent="handleSubmit">
                    <div class="space-y-5">
                      <!-- Email -->
                      <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                          Email<span class="text-error-500">*</span>
                        </label>
                        <input
                          v-model="email"
                          type="email"
                          id="email"
                          name="email"
                          placeholder="info@gmail.com"
                          class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                        />
                      </div>

                      <!-- Password -->
                      <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                          Password<span class="text-error-500">*</span>
                        </label>
                        <div class="relative">
                          <input
                            v-model="password"
                            @keyup.enter="handleSubmit"
                            :type="showPassword ? 'text' : 'password'"
                            id="password"
                            placeholder="Enter your password"
                            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-4 pr-11 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                          />
                          <span
                            @click="togglePasswordVisibility"
                            class="absolute z-30 text-gray-500 -translate-y-1/2 cursor-pointer right-4 top-1/2 dark:text-gray-400"
                          >
                            <!-- eye icons -->
                          </span>
                        </div>
                      </div>

                      <!-- ✅ Login Button -->
                      <div>
                       <button
                          type="submit"
                          :disabled="loginLoading"
                          class="w-full h-11 rounded-lg bg-brand-600 text-white font-medium shadow 
                                hover:bg-brand-700 focus:outline-hidden focus:ring-2 focus:ring-brand-400
                                disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                          {{ loginLoading ? 'Logging in…' : 'Login' }}
                        </button>
                      </div>
                    </div>
                  </form>

            </div>
          </div>
        </div>

        <!-- Right side -->
        <div class="relative items-center hidden w-full h-full lg:w-1/2 bg-brand-950 dark:bg-white/5 lg:grid">
          <div class="flex items-center justify-center z-1">
            <CommonGridShape />
            <div class="flex flex-col items-center max-w-xs">
              <router-link to="/" class="block mb-4">
                <img width="231" height="48" src="/images/logo/auth-logo.svg" alt="Logo" />
              </router-link>
              <p class="text-center text-gray-400 dark:text-white/60">
                Free and Open-Source Tailwind CSS Admin Dashboard Template
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </FullScreenLayout>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from '@/axios'
import Swal from 'sweetalert2'
import CommonGridShape from '@/components/common/CommonGridShape.vue'
import FullScreenLayout from '@/components/layout/FullScreenLayout.vue'

const router = useRouter()
const email = ref('')
const password = ref('')
const showPassword = ref(false)
const loginLoading = ref(false)



const togglePasswordVisibility = () => {
  showPassword.value = !showPassword.value
}

const handleSubmit = async () => {
  if (loginLoading.value) return   // 🚫 prevent spamming
  loginLoading.value = true

  try {
    const response = await axios.post('/api/login', {
      email: email.value,
      password: password.value,
    })

    localStorage.setItem('token', response.data.token)
    localStorage.setItem('user', JSON.stringify(response.data.user))

    const role = response.data.user.role
    if (role === 'admin' || role === 'staff') {
      await router.push('/dashboard')
    } else {
      await router.push('/profile')
    }

    Swal.fire({
      icon: 'success',
      title: 'Login Successful',
      text: `Welcome back, ${response.data.user.name}!`,
      timer: 2000,
      showConfirmButton: false
    })
  } catch (error: any) {
    console.error('Login failed:', error.response?.data || error.message)

    let errorMessage = 'Invalid email or password'
    if (typeof error.response?.data?.message === 'string') {
      errorMessage = error.response.data.message
    } else if (error.response?.data?.errors) {
      errorMessage = Object.values(error.response.data.errors).flat().join(', ')
    }

    Swal.fire({
      icon: 'error',
      title: 'Login Failed',
      text: errorMessage,
    })
  } finally {
    loginLoading.value = false   // ✅ re‑enable after request finishes
  }
}

</script>


