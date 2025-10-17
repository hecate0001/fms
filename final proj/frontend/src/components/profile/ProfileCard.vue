<template>
  <div>
    <!-- Profile Card -->
    <div class="p-5 mb-6 border border-gray-200 rounded-2xl dark:border-gray-800 lg:p-6">
      <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">
        <!-- Avatar + User Info -->
        <div class="flex items-center gap-4">
          <!-- Avatar -->
          <div
            class="relative w-20 h-20 overflow-hidden border border-gray-200 rounded-full dark:border-gray-800 cursor-pointer group"
            @click="triggerFileInput"
          >
            <img
              :src="user?.avatar_url || '/images/user/owner.webp'"
              alt="user"
              class="object-cover w-full h-full"
            />
            <div
              class="absolute inset-0 flex items-center justify-center text-xs text-white bg-black/50 opacity-0 group-hover:opacity-100"
            >
              Change
            </div>
          </div>
          <input
            type="file"
            ref="fileInput"
            class="hidden"
            accept="image/*"
            @change="handleFileChange"
          />

          <!-- User Info -->
          <div>
            <h4 class="mb-1 text-lg font-semibold text-gray-800 dark:text-white/90">
              {{ user?.name }}
            </h4>
            <div class="flex flex-col gap-1 text-sm text-gray-500 dark:text-gray-400 sm:flex-row sm:items-center sm:gap-3">
              <p>{{ user?.role }}</p>
              <div class="hidden h-3.5 w-px bg-gray-300 dark:bg-gray-700 sm:block"></div>
              <p>{{ user?.email }}</p>
            </div>
          </div>
        </div>

        <!-- Edit Button -->
        <div class="flex items-center order-2 gap-2 grow xl:order-3 xl:justify-end">
          <button @click="isProfileInfoModal = true" class="edit-button">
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
    </div>

    <!-- Avatar Crop Modal -->
    <Modal v-if="isAvatarPreviewModal" @close="isAvatarPreviewModal = false">
      <template #body>
        <h4 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white/90">Crop Avatar</h4>
        <cropper
          class="cropper"
          :src="previewUrl"
          :stencil-props="{ aspectRatio: 1, shape: 'circle' }"
          ref="cropperRef"
        />
      </template>
      <template #footer>
        <button @click="isAvatarPreviewModal = false" class="px-4 py-2 rounded-lg border bg-gray-100 dark:bg-gray-800">
          Cancel
        </button>
        <button @click="uploadCroppedAvatar" class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
          Save
        </button>
      </template>
    </Modal>

    <!-- Profile Info Modal -->
    <Modal v-if="isProfileInfoModal" @close="isProfileInfoModal = false">
      <template #body>
        <h4 class="mb-2 text-2xl font-semibold text-gray-800 dark:text-white/90">Edit Personal Information</h4>
        <p class="mb-6 text-sm text-gray-500 dark:text-gray-400">Update your details to keep your profile up-to-date.</p>
        <form class="flex flex-col space-y-4">
          <div>
            <label class="block text-sm font-medium">Name</label>
            <input v-model="form.name" type="text" class="w-full rounded-lg border px-4 py-2" />
          </div>
          <div>
            <label class="block text-sm font-medium">Email</label>
            <input v-model="form.email" type="email" class="w-full rounded-lg border px-4 py-2" />
          </div>
          <div>
            <label class="block text-sm font-medium">Phone</label>
            <input v-model="form.phone_number" type="text" class="w-full rounded-lg border px-4 py-2" />
          </div>
          <div>
            <label class="block text-sm font-medium">Hire Date</label>
            <input v-model="form.hire_date" type="date" class="w-full rounded-lg border px-4 py-2" />
          </div>
        </form>
      </template>
      <template #footer>
        <button @click="isProfileInfoModal = false" class="px-4 py-2 rounded-lg border bg-gray-100 dark:bg-gray-800">
          Cancel
        </button>
        <button @click="saveProfile" class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
          Save
        </button>
      </template>
    </Modal>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import axios from '@/axios'
import Modal from './Modal.vue'
import { Cropper } from 'vue-advanced-cropper'
import 'vue-advanced-cropper/dist/style.css'
import Swal from 'sweetalert2'

const auth = useAuthStore()
const user = computed(() => auth.user)

const isProfileInfoModal = ref(false)
const isAvatarPreviewModal = ref(false)
const previewUrl = ref(null)
const cropperRef = ref(null)

const form = ref({
  name: '',
  email: '',
  phone_number: '',
  hire_date: ''
})

const fileInput = ref(null)

const triggerFileInput = () => fileInput.value?.click()

const handleFileChange = (event) => {
  const file = event.target.files[0]
  if (!file) return
  previewUrl.value = URL.createObjectURL(file)
  isAvatarPreviewModal.value = true
}

const uploadCroppedAvatar = async () => {
  const cropper = cropperRef.value
  if (!cropper) return
  const { canvas } = cropper.getResult()
  if (!canvas) return

  canvas.toBlob(async (blob) => {
    if (!blob) return
    const formData = new FormData()
    formData.append('avatar', blob, 'avatar.png')

    // ✅ Close modal immediately
    isAvatarPreviewModal.value = false

    // 🔄 Show loading swal
    Swal.fire({
      title: 'Uploading...',
      text: 'Please wait while we update your avatar.',
      allowOutsideClick: false,
      didOpen: () => Swal.showLoading()
    })

    try {
      const res = await axios.post('/api/me/avatar', formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      })

      if (res.data.user) {
        auth.user = res.data.user
      } else if (res.data.avatar_url) {
        auth.user = { ...auth.user, avatar_url: res.data.avatar_url }
      }

      localStorage.setItem('user', JSON.stringify(auth.user))

      // ✅ Success swal
      Swal.fire({
        icon: 'success',
        title: 'Avatar Updated',
        text: 'Your profile picture has been uploaded successfully!',
        confirmButtonColor: '#2563eb',
        timer: 2000,
        showConfirmButton: false
      })
    } catch (err) {
      console.error('Failed to upload avatar:', err)
      Swal.fire({
        icon: 'error',
        title: 'Upload Failed',
        text: 'Something went wrong while uploading your avatar.'
      })
    }
  }, 'image/png')
}

onMounted(async () => {
  try {
    if (auth.user) {
      form.value = { ...auth.user }
    } else {
      const res = await axios.get('/api/me')
      if (res.data.user) {
        auth.user = res.data.user
        localStorage.setItem('user', JSON.stringify(res.data.user))
        form.value = { ...res.data.user }
      }
    }
  } catch (err) {
    console.error('Failed to fetch user:', err)
  }
})

const saveProfile = async () => {
  // ✅ Close modal immediately
  isProfileInfoModal.value = false

  // 🔄 Show loading swal
  Swal.fire({
    title: 'Saving...',
    text: 'Please wait while we update your profile.',
    allowOutsideClick: false,
    didOpen: () => Swal.showLoading()
  })

  try {
    const res = await axios.put('/api/me', form.value)

    if (res.data.user) {
      auth.user = res.data.user
    } else {
      auth.user = { ...auth.user, ...form.value }
    }

    localStorage.setItem('user', JSON.stringify(auth.user))

    // ✅ Success swal
    Swal.fire({
      icon: 'success',
      title: 'Profile Updated',
      text: 'Your personal information has been saved successfully!',
      confirmButtonColor: '#2563eb',
      timer: 2000,
      showConfirmButton: false
    })
  } catch (err) {
    console.error('Failed to save profile:', err)
    Swal.fire({
      icon: 'error',
      title: 'Save Failed',
      text: 'Something went wrong while saving your profile.'
    })
  }
}
</script>




<style>
.cropper {
  width: 100%;
  max-width: 400px;
  height: 300px;
  margin: 0 auto;
  background: #000;
  border-radius: 8px;
}

.cropper-image {
  opacity: 1 !important;
  filter: none !important;
}

.cropper-background {
  background: #000 !important;
}
</style>
