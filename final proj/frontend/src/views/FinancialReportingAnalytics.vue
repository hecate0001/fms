<template>
  <div class="font-poppins">
    <AdminLayout>
      <div class="space-y-8 p-6">
        <div>
          <h1 class="text-2xl font-bold dark:text-white mb-2">Financial Reporting & Analytics</h1>
          <p class="text-gray-600 dark:text-gray-300 mb-6">
            Generates income statements, balance sheets, and cash flow reports with insights.
          </p>
        </div>

        <!-- Income Statement -->
        <section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
          <h3 class="text-2xl font-bold mb-2 dark:text-white">Income Statement</h3>
          <p class="text-sm text-gray-500">Summary of income and expenses over a period.</p>
          <div class="overflow-x-auto">
            <table class="min-w-full table-auto">
              <thead>
                <tr class="bg-gray-50 dark:bg-gray-700">
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Category</th>
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Amount</th>
                </tr>
              </thead>
              <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                <tr>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">Total Income</td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">₱{{ formatCurrency(totalIncome) }}</td>
                </tr>
                <tr>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">Total Expenses</td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">₱{{ formatCurrency(totalExpenses) }}</td>
                </tr>
                <tr>
                  <td class="px-4 py-2 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-white">Net Income</td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-white">₱{{ formatCurrency(netIncome) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Balance Sheet -->
        <section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
          <h3 class="text-2xl font-bold mb-2 dark:text-white">Balance Sheet</h3>
          <p class="text-sm text-gray-500">Snapshot of assets, liabilities, and equity.</p>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-4 border border-gray-200 rounded-lg">
              <h4 class="text-lg font-semibold text-gray-500 mb-2">Assets</h4>
              <p class="text-2xl font-bold dark:text-white">₱{{ formatCurrency(totalAssets) }}</p>
            </div>
            <div class="p-4 border border-gray-200 rounded-lg">
              <h4 class="text-lg font-semibold text-gray-500 mb-2">Liabilities</h4>
              <p class="text-2xl font-bold dark:text-white">₱{{ formatCurrency(totalLiabilities) }}</p>
            </div>
            <div class="p-4 border border-gray-200 rounded-lg">
              <h4 class="text-lg font-semibold text-gray-500 mb-2">Equity</h4>
              <p class="text-2xl font-bold dark:text-white">₱{{ formatCurrency(totalEquity) }}</p>
            </div>
          </div>
        </section>

        <!-- Cash Flow Report -->
        <section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
          <h3 class="text-2xl font-bold mb-2 dark:text-white">Cash Flow Report</h3>
          <p class="text-sm text-gray-500">Details of cash inflows and outflows.</p>
          <div class="overflow-x-auto">
            <table class="min-w-full table-auto">
              <thead>
                <tr class="bg-gray-50 dark:bg-gray-700">
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Type</th>
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Amount</th>
                </tr>
              </thead>
              <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                <tr>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">Cash Inflows</td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">₱{{ formatCurrency(totalInflows) }}</td>
                </tr>
                <tr>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">Cash Outflows</td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">₱{{ formatCurrency(totalOutflows) }}</td>
                </tr>
                <tr>
                  <td class="px-4 py-2 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-white">Net Cash Flow</td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-white">₱{{ formatCurrency(netCashFlow) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
      </div>
    </AdminLayout>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import axios from '@/axios'

// State
const incomes = ref([])
const expenses = ref([])
const cashFlowData = ref([])

// Fetch all data on mount
const fetchData = async () => {
  try {
    // Fetch incomes
    const incomeRes = await axios.get('/api/incomes', { params: { per_page: 1000 } })
    incomes.value = Array.isArray(incomeRes.data.data) ? incomeRes.data.data : incomeRes.data

    // Fetch expenses
    const expenseRes = await axios.get('/api/expenses', { params: { per_page: 1000 } })
    expenses.value = Array.isArray(expenseRes.data.expenses?.data)
      ? expenseRes.data.expenses.data
      : (Array.isArray(expenseRes.data) ? expenseRes.data : [])

    // Fetch cash flow (if available)
    const cashflowRes = await axios.get('/api/dashboard/summary')
    cashFlowData.value = cashflowRes.data.cashflow || []
  } catch (error) {
    // Handle error as needed
    incomes.value = []
    expenses.value = []
    cashFlowData.value = []
  }
}
onMounted(fetchData)

// Income Statement
const totalIncome = computed(() =>
  incomes.value.reduce((sum, i) => sum + Number(i.amount), 0)
)
const totalExpenses = computed(() =>
  expenses.value.reduce((sum, e) => sum + Number(e.amount), 0)
)
const netIncome = computed(() => totalIncome.value - totalExpenses.value)

// Balance Sheet (simple version: Assets = Income, Liabilities = Expenses, Equity = Income - Expenses)
const totalAssets = computed(() => totalIncome.value)
const totalLiabilities = computed(() => totalExpenses.value)
const totalEquity = computed(() => netIncome.value)

// Cash Flow Report
const totalInflows = computed(() => {
  // If cashFlowData is available, sum all inflows
  if (cashFlowData.value.length) {
    return cashFlowData.value.reduce((sum, c) => sum + Number(c.income), 0)
  }
  // Fallback to totalIncome
  return totalIncome.value
})
const totalOutflows = computed(() => {
  if (cashFlowData.value.length) {
    return cashFlowData.value.reduce((sum, c) => sum + Number(c.expense), 0)
  }
  return totalExpenses.value
})
const netCashFlow = computed(() => totalInflows.value - totalOutflows.value)

// Format currency
const formatCurrency = (value) =>
  Number(value).toLocaleString('en-PH', { minimumFractionDigits: 2 })

</script>
