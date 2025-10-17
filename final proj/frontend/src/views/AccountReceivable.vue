<template>
  <div class="font-poppins">
    <AdminLayout>
      <div class="space-y-8 p-6">
        <!-- Page Title -->
        <header>
          <h1 class="text-2xl font-bold dark:text-white mb-1">Income Management</h1>
          <p class="text-sm text-gray-500">Track and manage company income with full visibility.</p>
        </header>

        <!-- Summary Cards -->
        <section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
          <h3 class="text-xl font-bold dark:text-white">Summary</h3>
          <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="p-4 border rounded-lg bg-gray-50 dark:bg-gray-700">
              <h4 class="text-sm font-medium text-gray-500">Total Income</h4>
              <p class="text-2xl font-bold dark:text-white">{{ formatCurrency(totalIncome) }}</p>
            </div>
            <div class="p-4 border rounded-lg bg-gray-50 dark:bg-gray-700">
              <h4 class="text-sm font-medium text-gray-500">Pending</h4>
              <p class="text-2xl font-bold text-yellow-600">{{ formatCurrency(pendingIncome) }}</p>
            </div>
            <div class="p-4 border rounded-lg bg-gray-50 dark:bg-gray-700">
              <h4 class="text-sm font-medium text-gray-500">Approved</h4>
              <p class="text-2xl font-bold text-blue-600">{{ formatCurrency(approvedIncome) }}</p>
            </div>
            <div class="p-4 border rounded-lg bg-gray-50 dark:bg-gray-700">
              <h4 class="text-sm font-medium text-gray-500">Received</h4>
              <p class="text-2xl font-bold text-green-600">{{ formatCurrency(receivedIncome) }}</p>
            </div>
          </div>
        </section>

    <!-- Income Table -->
<section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <h3 class="text-xl font-bold dark:text-white">Income Records</h3>

    <!-- Filters -->
    <div class="flex flex-wrap items-center gap-2 md:gap-4 w-full md:w-auto">

      <!-- Status buttons -->
      <div class="flex flex-wrap gap-2">
        <button v-for="status in ['all','pending','approved','paid']" :key="status"
                @click="setIncomeFilterStatus(status)"
                :class="[
                  'px-4 py-2 rounded-md text-sm font-semibold',
                  incomeFilterStatus === status 
                    ? 'bg-blue-600 text-white' 
                    : 'bg-gray-200 text-gray-500 dark:bg-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600'
                ]">
          {{ status.charAt(0).toUpperCase() + status.slice(1) }}
        </button>
      </div>

      <!-- Search -->
      <input v-model="incomeSearchTerm" type="text" placeholder="Search income..."
             @keyup.enter="handleIncomeSearch"
             class="flex-1 min-w-[180px] md:min-w-[240px] px-3 py-2 border border-gray-300 rounded-md 
                    dark:bg-gray-700 dark:border-gray-600 dark:text-white 
                    focus:outline-none focus:ring-2 focus:ring-blue-500"/>

      <!-- Date filter -->
      <div class="relative">
        <button @click="toggleIncomeDateFilter"
                class="flex items-center px-3 py-2 border border-gray-300 rounded-md 
                       dark:bg-gray-700 dark:border-gray-600 dark:text-white 
                       focus:outline-none focus:ring-2 focus:ring-blue-500 
                       hover:bg-gray-50 dark:hover:bg-gray-600">
          <span class="text-sm text-gray-500 font-bold">Filter</span>
          <ChevronDownIcon :class="showIncomeDateFilter ? 'rotate-180' : ''" 
                           class="w-4 h-4 ml-1 transition-transform duration-200"/>
        </button>
        <div v-if="showIncomeDateFilter" 
             class="absolute right-0 mt-1 bg-white dark:bg-gray-800 border border-gray-300 
                    dark:border-gray-600 rounded-md shadow-lg p-3 z-10 min-w-[220px]">
          <div class="flex items-center gap-2">
            <input type="date" v-model="incomeDateFrom" 
                   class="flex-1 px-2 py-1 border border-gray-300 rounded 
                          dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm"/>
            <span class="text-gray-500 font-semibold dark:text-gray-400 text-sm">to</span>
            <input type="date" v-model="incomeDateTo" 
                   class="flex-1 px-2 py-1 border border-gray-300 rounded 
                          dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm"/>
          </div>
        </div>
      </div>

      <!-- Export -->
      <button @click="exportIncomeToCSV"
              class="flex items-center px-3 py-2 text-sm bg-blue-600 text-white rounded-md 
                     hover:bg-blue-700 font-semibold">
        <SendIcon class="w-4 h-4 mr-2"/> Export
      </button>
    </div>
  </div>


          <p class="text-sm text-gray-500">Monitor all company income with status tracking.</p>

          <!-- Loading / Empty states -->
          <div v-if="loading" class="text-center py-6 text-gray-500">Loading incomes...</div>
          <div v-else-if="!incomes.length" class="text-center py-6 text-gray-500">No incomes found.</div>

          <!-- Table -->
          <div v-else class="overflow-x-auto">
            <table class="min-w-full table-auto border-collapse">
              <thead>
                <tr class="bg-gray-50 dark:bg-gray-700">
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Category</th>
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Description</th>
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Date</th>
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Amount</th>
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Status</th>
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                <tr v-for="income in incomes" :key="income.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                  <td class="px-4 py-2 text-sm dark:text-white">{{ income.category }}</td>
                  <td class="px-4 py-2 text-sm dark:text-white">{{ income.description }}</td>
                  <td class="px-4 py-2 text-sm dark:text-white">{{ formatDate(income.income_date) }}</td>
                  <td class="px-4 py-2 text-sm dark:text-white">{{ formatCurrency(income.amount) }}</td>
                  <td class="px-4 py-2">
                    <span :class="statusClass(income.status)"
                      class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                      {{ income.status }}
                    </span>
                  </td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm font-medium flex gap-2">
                    <button v-if="income.status === 'Pending'" @click="approveIncome(income)"
                      class="px-3 py-1 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm font-semibold">
                      Approve
                    </button>
                    <button v-if="income.status === 'Approved'" @click="markAsReceived(income)"
                      class="px-3 py-1 bg-green-600 text-white rounded-md hover:bg-green-700 text-sm font-semibold">
                      Mark Received
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <div class="flex justify-between items-center mt-4 text-sm text-gray-600 dark:text-gray-300">
            <span>Page {{ currentPage }} of {{ lastPage }}</span>
            <div class="space-x-2">
              <button :disabled="currentPage === 1" @click="fetchIncomes(currentPage - 1)"
                class="px-3 py-1 border rounded disabled:opacity-50">Prev</button>
              <button :disabled="currentPage === lastPage" @click="fetchIncomes(currentPage + 1)"
                class="px-3 py-1 border rounded disabled:opacity-50">Next</button>
            </div>
          </div>
        </section>

      </div>
    </AdminLayout>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from '@/axios'
import Swal from 'sweetalert2'
import { ChevronDownIcon, SendIcon} from '@/icons'

// Local components
import AdminLayout from '@/components/layout/AdminLayout.vue'

// ─── State ────────────────────────────────────────────────────────────
const incomes = ref([])
const loading = ref(false)
const currentPage = ref(1)
const lastPage = ref(1)
const perPage = ref(10)
const total = ref(0)

// Filters
const incomeFilterStatus = ref('all')
const incomeSearchTerm = ref('')
const incomeDateFrom = ref('')
const incomeDateTo = ref('')
const showIncomeDateFilter = ref(false)

// ─── Computed Totals For Summary Cards ────────────────────────────────
const totalIncome = computed(() =>
  incomes.value.reduce((sum, i) => sum + Number(i.amount), 0)
)

const pendingIncome = computed(() =>
  incomes.value.filter(i => i.status === 'Pending')
    .reduce((sum, i) => sum + Number(i.amount), 0)
)

const approvedIncome = computed(() =>
  incomes.value.filter(i => i.status === 'Approved')
    .reduce((sum, i) => sum + Number(i.amount), 0)
)

const receivedIncome = computed(() =>
  incomes.value.filter(i => i.status === 'Received')
    .reduce((sum, i) => sum + Number(i.amount), 0)
)

// ─── Utility: Status Badge Classes ─────────────────────────────────────
const statusClass = (status) => {
  const map = {
    Pending: 'bg-yellow-100 text-yellow-800',
    Approved: 'bg-blue-100 text-blue-800',
    Received: 'bg-green-100 text-green-800'
  }
  return map[status] || 'bg-gray-100 text-gray-800'
}

// ─── Format Helpers ───────────────────────────────────────────────────
const formatCurrency = (value) =>
  new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(value)

const formatDate = (dateStr) =>
  new Date(dateStr).toLocaleDateString('en-PH', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })

// ─── Fetch Incomes From Backend ───────────────────────────────────────
const fetchIncomes = async (page = 1) => {
  loading.value = true
  try {
    const { data } = await axios.get('/api/incomes', {
      params: {
        page,
        per_page: perPage.value,
        status: incomeFilterStatus.value !== 'all'
          ? incomeFilterStatus.value.charAt(0).toUpperCase() + incomeFilterStatus.value.slice(1)
          : null,
        search: incomeSearchTerm.value?.trim() || null,
        date_from: incomeDateFrom.value || null,
        date_to: incomeDateTo.value || null
      }
    })

    const paginator = data.incomes ?? data
    incomes.value = paginator.data ?? data.data ?? []
    currentPage.value = paginator.current_page ?? 1
    lastPage.value = paginator.last_page ?? 1
    total.value = paginator.total ?? incomes.value.length
  } catch (error) {
    console.error(error)
    Swal.fire('Error', 'Failed to load incomes', 'error')
  } finally {
    loading.value = false
  }
}

// ─── Approve Income (Pending → Approved) ─────────────────────────────
const approveIncome = async (income) => {
  Swal.fire({
    title: 'Approve Income?',
    text: 'This will mark the income as Approved.',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Yes, approve it!'
  }).then(async (result) => {
    if (result.isConfirmed) {
      try {
        const { data } = await axios.put(`/api/incomes/${income.id}/approve`)
        if (data?.status === 'Approved') {
          const idx = incomes.value.findIndex(i => i.id === income.id)
          if (idx !== -1) incomes.value[idx] = { ...incomes.value[idx], status: data.status }
          Swal.fire('Success', data.message || 'Income has been approved.', 'success')
        } else {
          Swal.fire('Error', data.error || 'Unexpected response from server.', 'error')
        }
      } catch (error) {
        const msg = error.response?.data?.error || 'Failed to approve income'
        Swal.fire('Error', msg, 'error')
      }
    }
  })
}

// ─── Mark Income As Received (Approved → Received) ──────────────────
const markAsReceived = async (income) => {
  Swal.fire({
    title: 'Mark as Received?',
    text: 'This will mark the income as Received.',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Yes, mark received!'
  }).then(async (result) => {
    if (result.isConfirmed) {
      try {
        const { data } = await axios.put(`/api/incomes/${income.id}/receive`)
        if (data?.status === 'Received') {
          const idx = incomes.value.findIndex(i => i.id === income.id)
          if (idx !== -1) incomes.value[idx] = { ...incomes.value[idx], status: data.status }
          Swal.fire('Success', data.message || 'Income has been marked as Received.', 'success')
        } else {
          Swal.fire('Error', data.error || 'Unexpected response from server.', 'error')
        }
      } catch (error) {
        const msg = error.response?.data?.error || 'Failed to mark income as received'
        Swal.fire('Error', msg, 'error')
      }
    }
  })
}

// ─── Export Incomes To CSV ───────────────────────────────────────────
const exportIncomeToCSV = () => {
  const headers = ['Source', 'Description', 'Date', 'Amount', 'Status']
  const csvContent = [
    headers.join(','),
    ...incomes.value.map(inc => [
      inc.source || '',
      inc.description || '',
      formatDate(inc.income_date || inc.date),
      inc.amount,
      inc.status
    ].join(','))
  ].join('\n')

  const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' })
  const link = document.createElement('a')
  const url = URL.createObjectURL(blob)
  link.setAttribute('href', url)
  link.setAttribute('download', 'incomes.csv')
  link.style.visibility = 'hidden'
  document.body.appendChild(link)
  link.click()
  document.body.removeChild(link)
  URL.revokeObjectURL(url)
}

// ─── Filter Actions ──────────────────────────────────────────────────
const setIncomeFilterStatus = (status) => {
  incomeFilterStatus.value = status
  fetchIncomes(1)
}
const toggleIncomeDateFilter = () => {
  showIncomeDateFilter.value = !showIncomeDateFilter.value
}
const handleIncomeSearch = () => {
  fetchIncomes(1)
}

// ─── Initial Fetch ────────────────────────────────────────────────────
onMounted(() => fetchIncomes())
</script>
