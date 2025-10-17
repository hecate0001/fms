<template>
  <div class="font-poppins">
    <AdminLayout>
      <div class="space-y-8 p-6">
        <!-- Header with Filters + Export -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
          <div>
            <h1 class="text-3xl font-bold dark:text-white mb-2">Financial Reports</h1>
            <p class="text-gray-600 dark:text-gray-400">
              Drill down into income, expenses, and cash flow with detailed analytics.
            </p>
          </div>
          <div class="flex items-center gap-3">
            <!-- Date Range Filter -->
            <select
              v-model="reportFilter"
              class="px-3 py-2 text-sm rounded-md border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            >
              <option value="month">This Month</option>
              <option value="lastMonth">Last Month</option>
              <option value="ytd">Year to Date</option>
              <option value="all">All Time</option>
            </select>
            <!-- Export Buttons -->
            <button class="px-3 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700">
              Export PDF
            </button>
            <button class="px-3 py-2 text-sm bg-green-600 text-white rounded-md hover:bg-green-700">
              Export Excel
            </button>
          </div>
        </div>

        <!-- Charts Section -->
        <section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-6">
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Income vs Expenses -->
            <div>
              <div class="flex justify-between items-center mb-4">
                <h4 class="text-lg font-semibold dark:text-white">Income vs Expenses</h4>
                <button class="text-gray-400 hover:text-gray-600">⋮</button>
              </div>
              <BarChartOne :incomes="chartIncomes" :expenses="chartExpenses" />
            </div>

            <!-- Cash Flow Trends -->
            <div>
              <div class="flex justify-between items-center mb-4">
                <h4 class="text-lg font-semibold dark:text-white">Cash Flow Trends</h4>
                <button class="text-gray-400 hover:text-gray-600">⋮</button>
              </div>
              <LineChartOne :data="lineChartData" />
            </div>
          </div>
          <div>
            <div class="flex justify-between items-center mb-4">
              <h4 class="text-lg font-semibold dark:text-white">Expense Breakdown by Category</h4>
              <button class="text-gray-400 hover:text-gray-600">⋮</button>
            </div>
            <PieChartOne :expenses="filteredExpenses" />
          </div>
        </section>

        <!-- Detailed Tables -->
        <section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-6">
          <h3 class="text-xl font-semibold dark:text-white">Detailed Transactions</h3>

          <!-- Income Table -->
          <div>
            <h4 class="text-lg font-semibold mb-4 dark:text-white">Income Transactions</h4>
            <div class="overflow-x-auto">
              <table class="min-w-full table-auto border-collapse">
                <thead>
                  <tr class="bg-gray-50 dark:bg-gray-700">
                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Source</th>
                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Description</th>
                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Date</th>
                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Amount</th>
                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Status</th>
                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                  <tr v-for="income in filteredIncomes" :key="income.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-4 py-2 text-sm dark:text-white">{{ income.category }}</td>
                    <td class="px-4 py-2 text-sm dark:text-white">{{ income.description }}</td>
                    <td class="px-4 py-2 text-sm dark:text-white">{{ formatDate(income.income_date || income.date) }}</td>
                    <td class="px-4 py-2 text-sm dark:text-white">₱{{ Number(income.amount).toLocaleString() }}</td>
                    <td class="px-4 py-2">
                      <span :class="statusClass(income.status)"
                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                        {{ income.status }}
                      </span>
                    </td>
                    <td class="px-4 py-2 whitespace-nowrap text-sm font-medium flex gap-2">
                      <button @click="deleteIncome(income.id)"
                        class="px-3 py-1 bg-red-600 text-white rounded-md hover:bg-red-700 text-sm font-semibold">
                        Delete
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Expense Table -->
          <div>
            <h4 class="text-lg font-semibold mb-4 dark:text-white">Expense Transactions</h4>
            <div class="overflow-x-auto">
              <table class="min-w-full table-auto border-collapse">
                <thead>
                  <tr class="bg-gray-50 dark:bg-gray-700">
                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Source</th>
                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Description</th>
                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Date</th>
                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Amount</th>
                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Status</th>
                    <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                  <tr v-for="expense in filteredExpenses" :key="expense.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-4 py-2 text-sm dark:text-white">{{ expense.category }}</td>
                    <td class="px-4 py-2 text-sm dark:text-white">{{ expense.description }}</td>
                    <td class="px-4 py-2 text-sm dark:text-white">{{ formatDate(expense.expense_date || expense.date) }}</td>
                    <td class="px-4 py-2 text-sm dark:text-white">₱{{ Number(expense.amount).toLocaleString() }}</td>
                    <td class="px-4 py-2">
                      <span :class="statusClass(expense.status)"
                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                        {{ expense.status }}
                      </span>
                    </td>
                    <td class="px-4 py-2 whitespace-nowrap text-sm font-medium flex gap-2">
                      <button @click="deleteExpense(expense.id)"
                        class="px-3 py-1 bg-red-600 text-white rounded-md hover:bg-red-700 text-sm font-semibold">
                        Delete
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Bank Balances -->
        </section>
      </div>
    </AdminLayout>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import Swal from 'sweetalert2'
import axios from '@/axios'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import BarChartOne from '@/components/charts/BarChart/BarChartOne.vue'
import LineChartOne from '@/components/charts/LineChart/LineChartOne.vue'
import IncomeTable from '@/components/tables/basic-tables/IncomeTable.vue'
import ExpenseTable from '@/components/tables/basic-tables/ExpenseTable.vue'
import VueApexCharts from 'vue3-apexcharts'
import PieChartOne from '@/components/charts/PieChart/PieChartOne.vue'

// State for fetched data
const incomes = ref([])
const expenses = ref([])
const cashFlowData = ref([])

// Filters
const reportFilter = ref('month')

// Fetch data from backend (reuse dashboard summary)
const fetchData = async () => {
  try {
    const res = await axios.get('/api/dashboard/summary')
    // Use all data for tables
    incomes.value = res.data.recentIncomes || []
    expenses.value = res.data.recentExpenses || []
    cashFlowData.value = res.data.cashflow || []
  } catch (error) {
    console.error('Failed to load financial report data', error)
  }
}
onMounted(fetchData)

// Filtering helpers (same as Dashboard)
function applyFilter(data, filter) {
  if (!data.length) return []
  const now = new Date()
  const currentMonth = now.toISOString().slice(0, 7)
  const lastMonthDate = new Date(now.getFullYear(), now.getMonth() - 1, 1)
  const lastMonth = lastMonthDate.toISOString().slice(0, 7)
  const currentYear = now.getFullYear().toString()

  switch (filter) {
    case 'month': return data.filter(d => (d.month || d.date?.slice(0, 7)) === currentMonth)
    case 'lastMonth': return data.filter(d => (d.month || d.date?.slice(0, 7)) === lastMonth)
    case 'ytd': return data.filter(d => (d.month || d.date?.slice(0, 4)) === currentYear)
    default: return data
  }
}

// Chart data for BarChartOne
const chartIncomes = computed(() =>
  applyFilter(
    cashFlowData.value.map(c => ({ date: c.month, amount: c.income })),
    reportFilter.value
  )
)
const chartExpenses = computed(() =>
  applyFilter(
    cashFlowData.value.map(c => ({ date: c.month, amount: c.expense })),
    reportFilter.value
  )
)

// Chart data for LineChartOne
const lineChartData = computed(() =>
  applyFilter(cashFlowData.value, reportFilter.value)
)

// Pie chart (category breakdown from expenses)
const filteredExpenses = computed(() => expenses.value)
const pieChartSeries = computed(() => {
  const categories = {}
  filteredExpenses.value.forEach(exp => {
    if (exp.category) {
      categories[exp.category] = (categories[exp.category] || 0) + (exp.amount || 0)
    }
  })
  return Object.values(categories)
})
const pieChartOptions = computed(() => ({
  chart: { type: 'pie', height: 300 },
  labels: Object.keys(
    filteredExpenses.value.reduce((acc, exp) => {
      if (exp.category) {
        acc[exp.category] = (acc[exp.category] || 0) + (exp.amount || 0)
      }
      return acc
    }, {})
  ),
  colors: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0'],
  tooltip: {
    y: { formatter: val => `₱${val.toLocaleString()}` },
  },
}))

// Delete income with confirmation (local only)
const deleteIncome = async (id) => {
  const result = await Swal.fire({
    title: 'Are you sure?',
    text: "You won't be able to revert this!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, delete it!',
    cancelButtonText: 'Cancel'
  })
  if (result.isConfirmed) {
    incomes.value = incomes.value.filter(inc => inc.id !== id)
    Swal.fire('Deleted!', 'Income has been deleted.', 'success')
  }
}

// Delete expense with confirmation (local only)
const deleteExpense = async (id) => {
  const result = await Swal.fire({
    title: 'Are you sure?',
    text: "You won't be able to revert this!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, delete it!',
    cancelButtonText: 'Cancel'
  })
  if (result.isConfirmed) {
    expenses.value = expenses.value.filter(exp => exp.id !== id)
    Swal.fire('Deleted!', 'Expense has been deleted.', 'success')
  }
}

// Mock bank balances (unchanged)
const bankBalances = ref([
  { id: 1, name: 'Main Checking', type: 'Checking Account', balance: 75000 },
  { id: 2, name: 'Savings Account', type: 'Savings Account', balance: 150000 },
  { id: 3, name: 'Business Account', type: 'Business Checking', balance: 25000 },
])

// For tables
const filteredIncomes = computed(() => incomes.value)

// Format date helper
const formatDate = (dateStr) =>
  dateStr
    ? new Date(dateStr).toLocaleDateString('en-PH', {
        year: 'numeric',
        month: 'short',
        day: '2-digit'
      })
    : ''

const statusClass = (status) => {
  switch (status) {
    case 'Pending': return 'bg-yellow-100 text-yellow-800'
    case 'Approved': return 'bg-blue-100 text-blue-800'
    case 'Paid':
    case 'Received': return 'bg-green-100 text-green-800'
    default: return 'bg-gray-100 text-gray-800'
  }
}
</script>
