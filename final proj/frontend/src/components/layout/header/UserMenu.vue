<template>
  <div class="relative" ref="dropdownRef">
    <button
      class="flex items-center text-gray-700 dark:text-gray-400"
      @click.prevent="toggleDropdown"
    >
      <span class="mr-3 overflow-hidden rounded-full h-11 w-11">
<img
  :src="auth.user?.avatar_url || '/images/user/owner.webp'"
  alt="User Avatar"
  class="object-cover w-full h-full"
/>

      </span>

      <!-- 👇 dynamic name -->
      <span class="block mr-1 font-medium text-theme-sm">
        {{ auth.user?.name || 'Loading...' }}
      </span>

      <ChevronDownIcon :class="{ 'rotate-180': dropdownOpen }" />
    </button>

    <!-- Dropdown Start -->
    <div
      v-if="dropdownOpen"
      class="absolute right-0 mt-[17px] flex w-[260px] flex-col rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg dark:border-gray-800 dark:bg-gray-dark"
    >
      <div>
        <span class="block font-medium text-gray-700 text-theme-sm dark:text-gray-400">
          {{ auth.user?.name }}
        </span>
        <span class="mt-0.5 block text-theme-xs text-gray-500 dark:text-gray-400">
          {{ auth.user?.email }}
        </span>
      </div>

      <ul class="flex flex-col gap-1 pt-4 pb-3 border-b border-gray-200 dark:border-gray-800">
        <li v-for="item in menuItems" :key="item.href">
          <router-link
            :to="item.href"
            class="flex items-center gap-3 px-3 py-2 font-medium text-gray-700 rounded-lg group text-theme-sm hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300"
          >
            <component
              :is="item.icon"
              class="text-gray-500 group-hover:text-gray-700 dark:group-hover:text-gray-300"
            />
            {{ item.text }}
          </router-link>
        </li>
      </ul>

      <!-- ✅ Sign out button with confirmation -->
      <button
        @click="signOut"
        class="flex items-center gap-3 px-3 py-2 mt-3 font-medium text-gray-700 rounded-lg group text-theme-sm hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300 w-full text-left"
      >
        <LogoutIcon
          class="text-gray-500 group-hover:text-gray-700 dark:group-hover:text-gray-300"
        />
        Sign out
      </button>
    </div>
    <!-- Dropdown End -->
  </div>
</template>

<script setup lang="ts">
import { UserCircleIcon, ChevronDownIcon, LogoutIcon } from '@/icons'
import { RouterLink, useRouter } from 'vue-router'
import { ref, onMounted, onUnmounted } from 'vue'
import Swal from 'sweetalert2'
import { useAuthStore } from '@/stores/auth'
import axios from '@/axios'

const dropdownOpen = ref(false)
const dropdownRef = ref<HTMLElement | null>(null)
const router = useRouter()
const auth = useAuthStore()

const menuItems = [
  { href: '/profile', icon: UserCircleIcon, text: 'Edit profile' },
]

// ✅ Helper to resolve avatar URL
const getAvatarUrl = (user: any) => {
  if (!user) return '/images/default-avatar.png'

  // If backend already returns a full URL
  if (user.avatar_url && user.avatar_url.startsWith('http')) {
    return user.avatar_url
  }

  // If backend returns a relative path
  if (user.avatar_url) {
    return `http://localhost:8000/storage/${user.avatar_url}`
  }

  // If backend uses profile_image instead
  if (user.profile_image) {
    return `http://localhost:8000/storage/${user.profile_image}`
  }

  // Fallback
  return '/images/default-avatar.png'
}

const toggleDropdown = () => {
  dropdownOpen.value = !dropdownOpen.value
}

const closeDropdown = () => {
  dropdownOpen.value = false
}

const signOut = async () => {
  const result = await Swal.fire({
    title: 'Are you sure?',
    text: 'You will be signed out of your account.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, log me out',
    cancelButtonText: 'Cancel',
  })

  if (result.isConfirmed) {
    await auth.logout()
    Swal.fire({
      icon: 'success',
      title: 'Logged out',
      text: 'You have been signed out successfully.',
      timer: 1500,
      showConfirmButton: false,
    })
    closeDropdown()
    router.push('/signin')
  } else {
    closeDropdown()
  }
}

const handleClickOutside = (event: MouseEvent) => {
  if (dropdownRef.value && !dropdownRef.value.contains(event.target as Node)) {
    closeDropdown()
  }
}

onMounted(async () => {
  document.addEventListener('click', handleClickOutside)

  // ✅ Always refresh user from /api/me if not already loaded
  if (!auth.user) {
    try {
      const res = await axios.get('/api/me')
      auth.user = res.data.user
    } catch (err) {
      console.error('Failed to fetch user:', err)
    }
  }
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>
