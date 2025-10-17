<template>
  <div class="font-poppins">
    <AdminLayout>
      <div class="space-y-8 p-6">
        <div>
          <h1 class="text-2xl font-bold dark:text-white mb-2">Bank Reconciliation</h1>
          <p class="text-gray-600 dark:text-gray-400">Reconcile bank statements with system transactions.</p>
        </div>
        <section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
          <div
            :class="['flex flex-col items-center justify-center p-8 rounded-lg cursor-pointer w-full min-w-[70%] mx-auto transition-colors duration-200 ease-in-out hover:border-blue-700 hover:bg-blue-50 dark:hover:bg-blue-900', isDragOver ? 'border-blue-700 bg-blue-50 dark:bg-blue-900' : 'bg-white dark:bg-gray-800 border-2 border-dashed border-blue-500 dark:border-blue-400']"
            @dragover.prevent="handleDragOver"
            @dragenter.prevent="handleDragEnter"
            @dragleave.prevent="handleDragLeave"
            @drop.prevent="handleDrop"
            @click="triggerFileInput"
            role="button"
            tabindex="0"
            @keydown.enter="triggerFileInput"
            @keydown.space="triggerFileInput"
            style="text-align:center;"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-blue-500 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12v8m0-8l-4 4m4-4l4 4M12 4v8" />
            </svg>
            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-1 text-center">Drag &amp; Drop File Here</p>
            <p v-if="!fileDropped" class="text-sm text-gray-600 dark:text-gray-300 mb-4 text-center">Drag and drop your CSV file here or browse</p>
            <p v-else class="text-sm text-green-600 dark:text-green-400 mb-4 text-center font-semibold">File ready to upload</p>
            <button
              type="button"
              class="text-blue-600 dark:text-blue-400 underline font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500 rounded"
              @click.stop.prevent="triggerFileInput"
            >
              Browse File
            </button>
            <input
              id="file-upload"
              ref="fileInput"
              type="file"
              accept=".csv"
              class="hidden"
              @change="handleFileUpload"
            />
          </div>
          <div class="overflow-x-auto h-[500px]">
            <div class="h-full">
            <table class="min-w-full table-auto h-full">
              <thead>
                <tr class="bg-gray-50 dark:bg-gray-700">
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Date</th>
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Description</th>
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Amount</th>
                  
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Reconciliation Status</th>
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                </tr>
              </thead>
              <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                <tr v-for="item in paginatedItems" :key="item.id">
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ item.date }}</td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ item.description }}</td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">₱{{ item.amount }}</td>
                  <td class="px-4 py-2 whitespace-nowrap">
                    <span v-if="item.reconciled" class="bg-green-100 text-green-800 px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                      Reconciled
                    </span>
                    <span v-else class="bg-yellow-100 text-yellow-800 px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                      Not Reconciled
                    </span>
                  </td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm font-semibold">
                      <button
                        v-if="!item.reconciled"
                        @click="reconcileItem(item)"
                        class="px-3 py-1 bg-green-600 text-white rounded-md hover:bg-green-700 text-sm font-semibold mr-2 flex items-center">
                        Approve
                      </button>
                      <span v-else class="text-green-600 flex items-center">
                        <CheckIcon class="h-5 w-5 mr-1" /> Reconciled
                      </span>
                  </td>
                </tr>
              </tbody>
            </table>
            </div>
          </div>
          <div class="flex mt-6 font-bold border-t border-gray-200 dark:border-gray-700 pt-3 items-center justify-between">
            <button @click="currentPage--" :disabled="currentPage === 1" class="px-5 py-2 bg-blue-600 text-white rounded-lg disabled:bg-gray-300 hover:bg-blue-700 transition">Previous</button>
            <span class="text-sm text-gray-600 dark:text-gray-300">Page {{ currentPage }} of {{ totalPages }}</span>
            <button @click="currentPage++" :disabled="currentPage === totalPages" class="px-5 py-2 bg-blue-600 text-white rounded-lg disabled:bg-gray-300 hover:bg-blue-700 transition">Next</button>
          </div>
        </section>
      </div>
    </AdminLayout>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import Swal from 'sweetalert2'
import CheckIcon from '@/icons/CheckIcon.vue'
import axios from '@/axios'

// State for combined reconciliation items
const reconciliationItems = ref<any[]>([])
const fileInput = ref<HTMLInputElement | null>(null)
const currentPage = ref(1)
const pageSize = 50

const isDragOver = ref(false)
const fileDropped = ref(false)

const totalPages = computed(() => {
  return Math.max(1, Math.ceil(reconciliationItems.value.length / pageSize))
})

const paginatedItems = computed(() => {
  const start = (currentPage.value - 1) * pageSize
  return reconciliationItems.value.slice(start, start + pageSize).map(item => ({
    ...item,
    date: formatDate(item.date)
  }))
})

// Format date as YYYY-MM-DD
const formatDate = (dateStr: string) => {
  if (!dateStr) return ''
  const d = new Date(dateStr)
  // Pad month and day with leading zeros
  const pad = (n: number) => n.toString().padStart(2, '0')
  return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`
}

// Fetch incomes and expenses, then combine for reconciliation
const fetchReconciliationItems = async () => {
  try {
    const { data } = await axios.get('/api/reconciliation')
    reconciliationItems.value = data
  } catch (e) {
    Swal.fire('Error', 'Failed to load reconciliation data', 'error')
  }
}

// Approve (reconcile) an item
const reconcileItem = async (item) => {
  const result = await Swal.fire({
    title: 'Are you sure?',
    text: `Do you want to reconcile the transaction: ${item.description}?`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, reconcile it!',
    cancelButtonText: 'Cancel',
  })

  if (result.isConfirmed) {
    try {
      await axios.put(`/api/reconciliation/${item.type}/${item.id}/reconcile`)
      await fetchReconciliationItems()
      await Swal.fire('Reconciled!', 'The transaction has been reconciled.', 'success')
    } catch (e) {
      Swal.fire('Error', 'Failed to reconcile item', 'error')
    }
  }
}

// File upload logic (unchanged)
const triggerFileInput = () => { if (fileInput.value) fileInput.value.click() }
const handleDragOver = () => { isDragOver.value = true }
const handleDragEnter = () => { isDragOver.value = true }
const handleDragLeave = () => { isDragOver.value = false }
const handleDrop = (event: DragEvent) => {
  isDragOver.value = false
  const file = event.dataTransfer?.files[0]
  if (!file) return
  fileDropped.value = true
  const reader = new FileReader()
  reader.onload = (e: ProgressEvent<FileReader>) => {
    const text = e.target?.result as string
    if (text) parseCSV(text)
  }
  reader.readAsText(file)
}
const handleFileUpload = (event: Event) => {
  const target = event.target as HTMLInputElement
  const file = target.files?.[0]
  if (!file) return
  fileDropped.value = true
  const reader = new FileReader()
  reader.onload = (e: ProgressEvent<FileReader>) => {
    const text = e.target?.result as string
    if (text) parseCSV(text)
  }
  reader.readAsText(file)
}
const parseCSV = (text: string) => {
  const lines = text.split('\n').filter(line => line.trim() !== '')
  const headers = lines[0].split(',').map(h => h.trim())
  const transactions: Record<string, string>[] = []
  for (let i = 1; i < lines.length; i++) {
    const values = lines[i].split(',').map(v => v.trim())
    const transaction: Record<string, string> = {}
    headers.forEach((header, index) => {
      transaction[header] = values[index] || ''
    })
    transactions.push(transaction)
  }
}

// Initial fetch
onMounted(fetchReconciliationItems)
</script>
