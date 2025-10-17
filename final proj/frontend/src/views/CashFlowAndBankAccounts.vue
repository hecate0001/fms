<template>
  <AdminLayout>
    <div class="p-6 space-y-8 font-poppins">
      <!-- Page Title -->
      <header>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
          Cash Flow Monitoring
        </h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">
          Track cash inflows, outflows.
        </p>
      </header>

      <!-- KPI Cards -->
      <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div
          class="p-6 rounded-lg shadow bg-white dark:bg-gray-800 hover:shadow-md transition"
        >
          <h3 class="text-sm font-semibold text-gray-500">Total Inflows</h3>
          <p class="mt-2 text-3xl font-bold text-green-600 dark:text-green-400">
            ₱{{ totalInflows }}
          </p>
        </div>
        <div
          class="p-6 rounded-lg shadow bg-white dark:bg-gray-800 hover:shadow-md transition"
        >
          <h3 class="text-sm font-semibold text-gray-500">Total Outflows</h3>
          <p class="mt-2 text-3xl font-bold text-red-600 dark:text-red-400">
            ₱{{ totalOutflows }}
          </p>
        </div>
        <div
          class="p-6 rounded-lg shadow bg-white dark:bg-gray-800 hover:shadow-md transition"
        >
          <h3 class="text-sm font-semibold text-gray-500">Net Cash Flow</h3>
          <p
            class="mt-2 text-3xl font-bold"
            :class="netCashFlow >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'"
          >
            ₱{{ netCashFlow }}
          </p>
        </div>
      </section>

      <!-- Cash Flow Chart -->
      <section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
        <div class="flex justify-between items-center">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
            Cash Flow Trend
          </h3>
          <select
            v-model="chartFilter"
            class="px-3 py-1 text-sm rounded-md border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
          >
            <option value="month">This Month</option>
            <option value="lastMonth">Last Month</option>
            <option value="ytd">Year to Date</option>
          </select>
        </div>
        <div class="h-72">
          <apexchart
            type="area"
            :options="chartOptions"
            :series="chartSeries"
            height="280"
          />
        </div>
      </section>

      <!-- Modal -->
      <div
        v-if="showModal"
        class="fixed inset-0 flex items-center justify-center z-50"
        @click="closeModal"
      >
        <div class="fixed inset-0 bg-gray-900/50"></div>
        <div
          class="bg-white dark:bg-gray-800 p-6 rounded-lg max-w-md w-full mx-4 shadow-lg relative z-10"
          @click.stop
        >
          <h3 class="text-lg font-bold mb-4 dark:text-white">
            {{ isEditing ? 'Edit Bank Account' : 'Add Bank Account' }}
          </h3>
          <form @submit.prevent="saveAccount" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Account Name</label>
              <input
                v-model="modalData.name"
                type="text"
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg dark:bg-gray-700 dark:text-white"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Account Type</label>
              <select
                v-model="modalData.type"
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg dark:bg-gray-700 dark:text-white"
              >
                <option value="Checking Account">Checking Account</option>
                <option value="Savings Account">Savings Account</option>
                <option value="Business Checking">Business Checking</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Balance</label>
              <input
                v-model.number="modalData.balance"
                type="number"
                min="0"
                step="0.01"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg dark:bg-gray-700 dark:text-white"
              />
            </div>
            <div class="flex items-center">
              <input v-model="modalData.primary" type="checkbox" class="mr-2" />
              <span class="text-sm text-gray-700 dark:text-gray-300">Set as Primary</span>
            </div>
            <div class="flex justify-end gap-2">
              <button
                type="button"
                @click="closeModal"
                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400"
              >
                Cancel
              </button>
              <button
                type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
              >
                {{ isEditing ? 'Update' : 'Add' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>


<script setup>
import { ref, computed, onMounted } from 'vue'
import Swal from 'sweetalert2'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import PlusIcon from "@/icons/PlusIcon.vue"
import EditIcon from "@/icons/EditIcon.vue"
import TrashIcon from "@/icons/TrashIcon.vue"
import axios from '@/axios'

const bankAccounts = ref([
  { id: 1, name: 'Main Checking', type: 'Checking Account', balance: 0, primary: true },
  { id: 2, name: 'Savings Account', type: 'Savings Account', balance: 0, primary: false },
  { id: 3, name: 'Business Account', type: 'Business Checking', balance: 0, primary: false },
])

// Modal state
const showModal = ref(false)
const isEditing = ref(false)
const editingId = ref(null)
const modalData = ref({
  name: '',
  type: 'Checking Account',
  primary: false,
  balance: 0
})

// Dashboard summary state
const totalIncome = ref(0)
const totalExpenses = ref(0)
const balance = ref(0)

// Cash flow data
const incomes = ref([])
const expenses = ref([])

// Fetch all incomes and expenses for the year
const fetchCashFlowData = async () => {
  try {
    // Fetch all (not paginated) for dashboard graph
    const [incomeRes, expenseRes] = await Promise.all([
      axios.get('/api/incomes', { params: { per_page: 1000 } }),
      axios.get('/api/expenses', { params: { per_page: 1000 } }),
    ])
    incomes.value = Array.isArray(incomeRes.data.data) ? incomeRes.data.data : incomeRes.data
    expenses.value = Array.isArray(expenseRes.data.expenses?.data)
      ? expenseRes.data.expenses.data
      : (Array.isArray(expenseRes.data) ? expenseRes.data : [])

    updateChartSeries()
  } catch (error) {
    Swal.fire('Error', 'Failed to fetch cash flow data', 'error')
  }
}

// Helper: group by month
function groupByMonth(data, dateKey, amountKey) {
  const months = Array(12).fill(0)
  data.forEach(item => {
    const date = new Date(item[dateKey])
    if (!isNaN(date)) {
      const month = date.getMonth()
      months[month] += Number(item[amountKey])
    }
  })
  return months
}

// Chart data
const chartOptions = ref({
  chart: {
    type: 'area',
    height: 250,
    toolbar: { show: false }
  },
  colors: ['#10B981', '#EF4444'],
  dataLabels: { enabled: false },
  stroke: { curve: 'smooth' },
  xaxis: {
    categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
  },
  yaxis: {
    labels: {
      formatter: value => '₱' + value.toLocaleString()
    }
  },
  tooltip: {
    y: {
      formatter: value => '₱' + value.toLocaleString()
    }
  }
})

const chartSeries = ref([
  { name: 'Inflows', data: Array(12).fill(0) },
  { name: 'Outflows', data: Array(12).fill(0) }
])

function updateChartSeries() {
  chartSeries.value = [
    { name: 'Inflows', data: groupByMonth(incomes.value, 'income_date', 'amount') },
    { name: 'Outflows', data: groupByMonth(expenses.value, 'expense_date', 'amount') }
  ]
}

// Fetch dashboard summary for cards
const fetchDashboardSummary = async () => {
  try {
    const res = await axios.get('/api/dashboard/summary')
    totalIncome.value = res.data.totalIncome || 0
    totalExpenses.value = res.data.totalExpenses || 0
    balance.value = (res.data.totalIncome || 0) - (res.data.totalExpenses || 0)
  } catch (error) {
    Swal.fire('Error', 'Failed to fetch dashboard summary', 'error')
  }
}
const totalInflows = computed(() => totalIncome.value.toLocaleString())
const totalOutflows = computed(() => totalExpenses.value.toLocaleString())
const netCashFlow = computed(() => balance.value.toLocaleString())

onMounted(() => {
  fetchDashboardSummary()
  fetchCashFlowData()
})

// Modal functions
const openAddModal = () => {
  isEditing.value = false
  modalData.value = { name: '', type: 'Checking Account', primary: false, balance: 0 }
  showModal.value = true
}

const openEditModal = (account) => {
  isEditing.value = true
  editingId.value = account.id
  modalData.value = { ...account }
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
}

const saveAccount = () => {
  if (isEditing.value) {
    const index = bankAccounts.value.findIndex(acc => acc.id === editingId.value)
    if (index !== -1) {
      bankAccounts.value[index] = { ...modalData.value, id: editingId.value }
      Swal.fire({
        icon: 'success',
        title: 'Success',
        text: 'Bank account updated successfully',
        timer: 2000,
        showConfirmButton: false
      })
    } else {
      Swal.fire({
        icon: 'error',
        title: 'Error',
        text: 'Failed to update bank account',
      })
    }
  } else {
    const newId = Math.max(...bankAccounts.value.map(acc => acc.id)) + 1
    bankAccounts.value.push({ ...modalData.value, id: newId })
    Swal.fire({
      icon: 'success',
      title: 'Success',
      text: 'Bank account added successfully',
      timer: 2000,
      showConfirmButton: false
    })
  }
  closeModal()
}

const deleteAccount = (id) => {
  Swal.fire({
    title: 'Are you sure?',
    text: 'This action cannot be undone.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Yes, delete it!'
  }).then((result) => {
    if (result.isConfirmed) {
      bankAccounts.value = bankAccounts.value.filter(acc => acc.id !== id)
      Swal.fire({
        icon: 'success',
        title: 'Deleted!',
        text: 'Bank account has been deleted.',
        timer: 2000,
        showConfirmButton: false
      })
    }
  })
}
</script>
