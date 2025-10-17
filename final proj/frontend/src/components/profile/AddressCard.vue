<template>
  <div>
    <div class="p-5 border border-gray-200 rounded-2xl dark:border-gray-800 lg:p-6">
      <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
        <div>
          <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90 lg:mb-6">Address</h4>

          <div>
            <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Full Address</p>
            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
              {{ address.full_address || '—' }}
            </p>
          </div>
        </div>

        <button
          @click="isProfileAddressModal = true"
          class="flex w-full items-center justify-center gap-2 rounded-full border border-gray-300 bg-white px-4 py-3 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200 lg:inline-flex lg:w-auto"
        >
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
    <Modal v-if="isProfileAddressModal" @close="isProfileAddressModal = false">
      <template #body>
        <div class="relative w-full max-w-[700px] rounded-3xl bg-white p-4 dark:bg-gray-900 lg:p-11">
          <div class="px-2 pr-14">
            <h4 class="mb-2 text-2xl font-semibold text-gray-800 dark:text-white/90">Edit Address</h4>
            <p class="mb-6 text-sm text-gray-500 dark:text-gray-400 lg:mb-7">
              Update your address to keep your profile up-to-date.
            </p>
          </div>

          <form class="flex flex-col space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">Full Address</label>
              <textarea v-model="form.full_address" rows="3"
                class="w-full rounded-lg border px-4 py-2 dark:bg-gray-900 dark:text-white"></textarea>
            </div>

            <div class="flex items-center gap-3 mt-6 lg:justify-end">
              <button type="button" @click="isProfileAddressModal = false"
                class="px-4 py-2 rounded-lg border bg-gray-100 dark:bg-gray-800">Close</button>
              <button type="button" @click="saveProfile"
                class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">Save Changes</button>
            </div>
          </form>
        </div>
      </template>
    </Modal>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from '@/axios'
import { useAuthStore } from '@/stores/auth'
import Modal from './Modal.vue'

const auth = useAuthStore()
const isProfileAddressModal = ref(false)

const address = ref({
  full_address: ''
})

const form = ref({ ...address.value })

// Load current user address on mount
onMounted(async () => {
  try {
    const res = await axios.get('/api/me')
    address.value = {
      full_address: res.data.user.address
    }
    form.value = { ...address.value }
  } catch (err) {
    console.error('Failed to fetch address:', err)
  }
})

const saveProfile = async () => {
  try {
    const res = await axios.put('/api/me', form.value)
    address.value = { ...form.value }
    auth.user = { ...auth.user, ...res.data.user }
    isProfileAddressModal.value = false
  } catch (err) {
    console.error('Failed to save address:', err)
  }
}
</script>
