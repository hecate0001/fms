<template>
  <div>
    <div class="p-5 mb-6 border border-gray-200 rounded-2xl dark:border-gray-800 lg:p-6">
      <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
        <!-- Display Info -->
        <div>
          <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-6">
            Personal Information
          </h4>

          <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-7 2xl:gap-x-32">
            <div>
              <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Name</p>
              <p class="text-sm font-medium text-gray-800 dark:text-white/90">{{ user?.name }}</p>
            </div>

            <div>
              <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Email</p>
              <p class="text-sm font-medium text-gray-800 dark:text-white/90">{{ user?.email }}</p>
            </div>

            <div>
              <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Employee ID</p>
              <p class="text-sm font-medium text-gray-800 dark:text-white/90">{{ user?.employee_id }}</p>
            </div>

            <div>
              <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Phone</p>
              <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                {{ user?.phone_number || '—' }}
              </p>
            </div>

            <div>
              <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Hire Date</p>
              <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                {{ formatDate(user?.hire_date) }}
              </p>
            </div>

            <div class="lg:col-span-2">
              <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Role</p>
              <p class="text-sm font-medium text-gray-800 dark:text-white/90">{{ user?.role }}</p>
            </div>
          </div>
        </div>

        <!-- Edit Button -->
        <button class="edit-button" @click="isProfileInfoModal = true">
          <svg class="fill-current" width="18" height="18" viewBox="0 0 18 18">
            <path
              fill-rule="evenodd"
              clip-rule="evenodd"
              d="M15.0911 2.78206C14.2125 1.90338 12.7878 1.90338 11.9092 2.78206L4.57524 10.116C4.26682 10.4244 4.0547 10.8158 3.96468 11.2426L3.31231 14.3352C3.25997 14.5833 3.33653 14.841 3.51583 15.0203C3.69512 15.1996 3.95286 15.2761 4.20096 15.2238L7.29355 14.5714C7.72031 14.4814 8.11172 14.2693 8.42013 13.9609L15.7541 6.62695C16.6327 5.74827 16.6327 4.32365 15.7541 3.44497L15.0911 2.78206Z"
            />
          </svg>
          Edit
        </button>
      </div>
    </div>

    <!-- Modal -->
    <Modal v-if="isProfileInfoModal" @close="isProfileInfoModal = false">
      <template #body>
        <div class="relative w-full max-w-[700px] rounded-3xl bg-white p-4 dark:bg-gray-900 lg:p-11">
          <h4 class="mb-2 text-2xl font-semibold text-gray-800 dark:text-white/90">
            Edit Personal Information
          </h4>
          <p class="mb-6 text-sm text-gray-500 dark:text-gray-400">
            Update your details to keep your profile up-to-date.
          </p>

          <form class="flex flex-col space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Name</label>
              <input v-model="form.name" type="text"
                class="w-full rounded-lg border px-4 py-2 dark:bg-gray-900 dark:text-white" />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Email</label>
              <input v-model="form.email" type="email"
                class="w-full rounded-lg border px-4 py-2 dark:bg-gray-900 dark:text-white" />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Phone</label>
              <input v-model="form.phone_number" type="text"
                class="w-full rounded-lg border px-4 py-2 dark:bg-gray-900 dark:text-white" />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Hire Date</label>
              <input v-model="form.hire_date" type="date"
                class="w-full rounded-lg border px-4 py-2 dark:bg-gray-900 dark:text-white" />
            </div>
            <!-- Employee ID and Role shown but not editable -->
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Employee ID</label>
              <input v-model="form.employee_id" type="text" disabled
                class="w-full rounded-lg border px-4 py-2 bg-gray-100 dark:bg-gray-800 dark:text-white" />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Role</label>
              <input v-model="form.role" type="text" disabled
                class="w-full rounded-lg border px-4 py-2 bg-gray-100 dark:bg-gray-800 dark:text-white" />
            </div>
            <div class="flex justify-end gap-3 mt-4">
              <button type="button" @click="isProfileInfoModal = false"
                class="px-4 py-2 rounded-lg border bg-gray-100 dark:bg-gray-800">Cancel</button>
              <button type="button" @click="saveProfile"
                class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">Save</button>
            </div>
          </form>
        </div>
      </template>
    </Modal>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import axios from '@/axios'
import Modal from './Modal.vue'

const auth = useAuthStore()
const user = computed(() => auth.user)

const isProfileInfoModal = ref(false)
const form = ref({
  name: '',
  email: '',
  phone_number: '',
  hire_date: '',
  employee_id: '',
  role: ''
})

// ✅ Always fetch /api/me on mount
onMounted(async () => {
  try {
    const res = await axios.get('/api/me')
    auth.user = res.data.user
    form.value = { ...res.data.user }
  } catch (err) {
    console.error('Failed to fetch profile:', err)
  }
})

const saveProfile = async () => {
  try {
    const res = await axios.put('/api/me', form.value)
    auth.user = res.data.user
    localStorage.setItem('user', JSON.stringify(res.data.user))
    isProfileInfoModal.value = false
  } catch (err) {
    console.error('Failed to save profile:', err)
  }
}

function formatDate(date) {
  if (!date) return '—'
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
}
</script>

