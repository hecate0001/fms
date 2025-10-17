<template>
  <div class="font-poppins">
    <AdminLayout>
      <div class="space-y-8 p-6">

        <!-- Page Title -->
        <header>
          <h1 class="text-2xl font-bold dark:text-white mb-1">Expense Management</h1>
          <p class="text-sm text-gray-500">Track and manage company expenses with full visibility.</p>
        </header>

        <!-- Summary Cards -->
        <section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
          <h3 class="text-xl font-bold dark:text-white">Summary</h3>
          <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="p-4 border rounded-lg bg-gray-50 dark:bg-gray-700">
              <h4 class="text-sm font-medium text-gray-500">Total Expenses</h4>
              <p class="text-2xl font-bold dark:text-white">{{ formatCurrency(totalExpenses) }}</p>
            </div>
            <div class="p-4 border rounded-lg bg-gray-50 dark:bg-gray-700">
              <h4 class="text-sm font-medium text-gray-500">Pending Approval</h4>
              <p class="text-2xl font-bold text-yellow-600">{{ formatCurrency(pendingExpenses) }}</p>
            </div>
            <div class="p-4 border rounded-lg bg-gray-50 dark:bg-gray-700">
              <h4 class="text-sm font-medium text-gray-500">Approved</h4>
              <p class="text-2xl font-bold text-blue-600">{{ formatCurrency(approvedExpenses) }}</p>
            </div>
            <div class="p-4 border rounded-lg bg-gray-50 dark:bg-gray-700">
              <h4 class="text-sm font-medium text-gray-500">Paid</h4>
              <p class="text-2xl font-bold text-green-600">{{ formatCurrency(paidExpenses) }}</p>
            </div>
          </div>
        </section>

        <!-- Expense Table -->
<section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <h3 class="text-xl font-bold dark:text-white">Expense Records</h3>

    <!-- Controls -->
    <div class="flex flex-wrap items-center gap-2 md:gap-4 w-full md:w-auto">

      <!-- Status buttons -->
      <div class="flex flex-wrap gap-2">
        <button v-for="status in ['all','pending','approved','paid']" :key="status"
                @click="setFilterStatus(status)"
                :class="[
                  'px-4 py-2 rounded-md text-sm font-semibold',
                  filterStatus === status 
                    ? 'bg-blue-600 text-white' 
                    : 'bg-gray-200 text-gray-500 dark:bg-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600'
                ]">
          {{ status.charAt(0).toUpperCase() + status.slice(1) }}
        </button>
      </div>

      <!-- Search -->
      <input v-model="searchTerm" type="text" placeholder="Search expenses..."
             @keyup.enter="handleSearch"
             class="flex-1 min-w-[180px] md:min-w-[240px] px-3 py-2 border border-gray-300 rounded-md 
                    dark:bg-gray-700 dark:border-gray-600 dark:text-white 
                    focus:outline-none focus:ring-2 focus:ring-blue-500"/>

      <!-- Date filter -->
      <div class="relative">
        <button @click="toggleDateFilter"
                class="flex items-center px-3 py-2 border border-gray-300 rounded-md 
                       dark:bg-gray-700 dark:border-gray-600 dark:text-white 
                       focus:outline-none focus:ring-2 focus:ring-blue-500 
                       hover:bg-gray-50 dark:hover:bg-gray-600">
          <span class="text-sm text-gray-500 font-bold">Filter</span>
          <ChevronDownIcon :class="showDateFilter ? 'rotate-180' : ''" 
                           class="w-4 h-4 ml-1 transition-transform duration-200"/>
        </button>
        <div v-if="showDateFilter" 
             class="absolute right-0 mt-1 bg-white dark:bg-gray-800 border border-gray-300 
                    dark:border-gray-600 rounded-md shadow-lg p-3 z-10 min-w-[220px]">
          <div class="flex items-center gap-2">
            <input type="date" v-model="dateFrom" 
                   class="flex-1 px-2 py-1 border border-gray-300 rounded 
                          dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm"/>
            <span class="text-gray-500 font-semibold dark:text-gray-400 text-sm">to</span>
            <input type="date" v-model="dateTo" 
                   class="flex-1 px-2 py-1 border border-gray-300 rounded 
                          dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm"/>
          </div>
        </div>
      </div>

      <!-- Export -->
      <button @click="exportToCSV"
              class="flex items-center px-3 py-2 text-sm bg-blue-600 text-white rounded-md 
                     hover:bg-blue-700 font-semibold">
        <SendIcon class="w-4 h-4 mr-2"/> Export
      </button>

      <!-- Delete All -->
      <button
        @click="deleteAllExpenses"
        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-semibold flex items-center gap-2"
        :disabled="loading || !expenses.length">
        <PlusIcon class="w-5 h-5" />
        Delete All Expense
      </button>
    </div>
  </div>

          <p class="text-sm text-gray-500">Monitor all company expenses with status tracking.</p>

          <!-- Loading / Empty states -->
          <div v-if="loading" class="text-center py-6 text-gray-500">Loading expenses...</div>
          <div v-else-if="!expenses.length" class="text-center py-6 text-gray-500">No expenses found.</div>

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
                <tr v-for="expense in expenses" :key="expense.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                  <td class="px-4 py-2 text-sm dark:text-white">{{ expense.category }}</td>
                  <td class="px-4 py-2 text-sm dark:text-white">{{ expense.description }}</td>
                  <td class="px-4 py-2 text-sm dark:text-white">{{ formatDate(expense.expense_date) }}</td>
                  <td class="px-4 py-2 text-sm dark:text-white">{{ formatCurrency(expense.amount) }}</td>
                  <td class="px-4 py-2">
                    <span :class="statusClass(expense.status)"
                      class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                      {{ expense.status }}
                    </span>
                  </td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm font-medium flex gap-2">
                    <button v-if="expense.status === 'Pending'" @click="approveExpense(expense)"
                      class="px-3 py-1 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm font-semibold">
                      Approve
                    </button>
                    <button v-if="expense.status === 'Approved'" @click="markAsPaid(expense)"
                      class="px-3 py-1 bg-green-600 text-white rounded-md hover:bg-green-700 text-sm font-semibold">
                      Mark Paid
                    </button>
                    <button @click="deleteExpense(expense.id)"
                      class="px-3 py-1 bg-red-600 text-white rounded-md hover:bg-red-700 text-sm font-semibold">
                      Delete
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
              <button :disabled="currentPage === 1" @click="fetchExpenses(currentPage - 1)"
                class="px-3 py-1 border rounded disabled:opacity-50">Prev</button>
              <button :disabled="currentPage === lastPage" @click="fetchExpenses(currentPage + 1)"
                class="px-3 py-1 border rounded disabled:opacity-50">Next</button>
            </div>
          </div>
        </section>

      </div>
    </AdminLayout>
  </div>
</template>



<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import { ChevronDownIcon, SendIcon, PlusIcon } from '@/icons'
import Swal from 'sweetalert2'
import axios from '@/axios'

// =======================
// State
// =======================
const expenses = ref([])
const stats = ref({})
const loading = ref(false)

// Pagination
const currentPage = ref(1)
const lastPage = ref(1)
const perPage = ref(10)
const total = ref(0)

// Filters
const filterStatus = ref('all')
const searchTerm = ref('')
const dateFrom = ref('')
const dateTo = ref('')
const showDateFilter = ref(false)

// =======================
// Helpers
// =======================
const formatCurrency = (v) =>
  new Intl.NumberFormat('en-PH', {
    style: 'currency',
    currency: 'PHP',
    minimumFractionDigits: 2
  }).format(Number(v))

const formatDate = (v) =>
  v ? new Date(v).toLocaleDateString('en-PH', { year: 'numeric', month: 'short', day: '2-digit' }) : ''

const statusClass = (status) => {
  switch (status) {
    case 'Pending': return 'bg-yellow-100 text-yellow-800'
    case 'Approved': return 'bg-blue-100 text-blue-800'
    case 'Paid': return 'bg-green-100 text-green-800'
    default: return 'bg-gray-100 text-gray-800'
  }
}

const capitalizeStatus = (status) => {
  if (!status || status === 'all') return null
  return status.charAt(0).toUpperCase() + status.slice(1)
}

// =======================
// API Calls
// =======================
const fetchExpenses = async (page = 1) => {
  loading.value = true
  try {
    const res = await axios.get('/api/expenses', {
      params: {
        page,
        per_page: perPage.value,
        status: capitalizeStatus(filterStatus.value),
        search: searchTerm.value?.trim() || null,
        date_from: dateFrom.value || null,
        date_to: dateTo.value || null
      }
    })
    const paginator = res.data.expenses
    expenses.value = paginator.data
    currentPage.value = paginator.current_page
    lastPage.value = paginator.last_page
    total.value = paginator.total
    stats.value = res.data.stats
  } catch (err) {
    console.error(err)
    Swal.fire('Error', 'Failed to load expenses', 'error')
  } finally {
    loading.value = false
  }
}

// Approve expense
const approveExpense = async (expense) => {
  const confirm = await Swal.fire({
    title: 'Approve Expense?',
    text: 'This will mark the expense as Approved.',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Yes, approve it!'
  })
  if (confirm.isConfirmed) {
    loading.value = true
    try {
      await axios.patch(`/api/expenses/${expense.id}/status`, { status: 'Approved' })
      Swal.fire('Approved!', 'Expense has been approved.', 'success')
      await fetchExpenses(currentPage.value)
    } catch (err) {
      Swal.fire('Error', err.response?.data?.message || 'Failed to approve expense', 'error')
    } finally {
      loading.value = false
    }
  }
}

// Mark expense as Paid
const markAsPaid = async (expense) => {
  const confirm = await Swal.fire({
    title: 'Mark as Paid?',
    text: 'This will mark the expense as Paid.',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Yes, mark paid!'
  })
  if (confirm.isConfirmed) {
    loading.value = true
    try {
      await axios.patch(`/api/expenses/${expense.id}/status`, { status: 'Paid' })
      Swal.fire('Paid!', 'Expense has been marked as Paid.', 'success')
      await fetchExpenses(currentPage.value)
    } catch (err) {
      Swal.fire('Error', err.response?.data?.message || 'Failed to update expense', 'error')
    } finally {
      loading.value = false
    }
  }
}

// Delete all expenses
const deleteAllExpenses = async () => {
  if (!expenses.value.length) return
  const confirm = await Swal.fire({
    title: 'Delete All Expenses?',
    text: 'This will permanently remove all expense records. This action cannot be undone.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, delete all!',
    cancelButtonText: 'Cancel'
  })
  if (confirm.isConfirmed) {
    loading.value = true
    try {
      await axios.delete('/api/expenses/all')
      Swal.fire('Deleted!', 'All expenses have been removed.', 'success')
      await fetchExpenses(1)
    } catch (err) {
      Swal.fire('Error', err.response?.data?.message || 'Failed to delete all expenses', 'error')
    } finally {
      loading.value = false
    }
  }
}

// Delete single expense
const deleteExpense = async (id) => {
  const confirm = await Swal.fire({
    title: 'Delete Expense?',
    text: 'This will permanently remove the expense.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, delete it!',
    cancelButtonText: 'Cancel'
  })
  if (confirm.isConfirmed) {
    loading.value = true
    try {
      await axios.delete(`/api/expenses/${id}`)
      Swal.fire('Deleted!', 'Expense has been removed.', 'success')
      await fetchExpenses(currentPage.value)
    } catch (err) {
      Swal.fire('Error', err.response?.data?.message || 'Failed to delete expense', 'error')
    } finally {
      loading.value = false
    }
  }
}

// Export to CSV
const exportToCSV = () => {
  const headers = ['Category', 'Description', 'Date', 'Amount', 'Status']
  const csvContent = [
    headers.join(','),
    ...expenses.value.map(exp => [
      exp.category,
      exp.description,
      formatDate(exp.expense_date),
      exp.amount,
      exp.status
    ].join(','))
  ].join('\n')

  const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' })
  const link = document.createElement('a')
  const url = URL.createObjectURL(blob)
  link.setAttribute('href', url)
  link.setAttribute('download', 'expenses.csv')
  link.style.visibility = 'hidden'
  document.body.appendChild(link)
  link.click()
  document.body.removeChild(link)
  URL.revokeObjectURL(url)
}

// =======================
// Filter Actions
// =======================
const setFilterStatus = (status) => {
  filterStatus.value = status
  fetchExpenses(1)
}
const toggleDateFilter = () => {
  showDateFilter.value = !showDateFilter.value
}
const handleSearch = () => {
  fetchExpenses(1)
}

// =======================
// Computed Totals
// =======================
const totalExpenses = computed(() => stats.value.total || 0)
const pendingExpenses = computed(() => stats.value.pending || 0)
const approvedExpenses = computed(() => stats.value.approved || 0)
const paidExpenses = computed(() => stats.value.paid || 0)

// =======================
// Lifecycle
// =======================
onMounted(() => {
  fetchExpenses()
})
</script>





