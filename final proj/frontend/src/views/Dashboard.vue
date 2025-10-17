<template>
  <AdminLayout>
    <div class="grid grid-cols-12 gap-6">
      <!-- KPI Cards -->
      <div class="col-span-12 md:col-span-4">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
          <h3 class="text-sm font-semibold text-gray-500">Total Inflows</h3>
          <p class="text-3xl font-bold text-green-600 dark:text-green-400 mt-2">
            ₱{{ totalIncome.toLocaleString() }}
          </p>
        </div>
      </div>

      <div class="col-span-12 md:col-span-4">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
          <h3 class="text-sm font-semibold text-gray-500">Total Outflows</h3>
          <p class="text-3xl font-bold text-red-600 dark:text-red-400 mt-2">
            ₱{{ totalExpenses.toLocaleString() }}
          </p>
        </div>
      </div>

      <div class="col-span-12 md:col-span-4">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
          <h3 class="text-sm font-semibold text-gray-500">Net Cash Flow</h3>
          <p :class="balance >= 0 ? 'text-3xl font-bold text-green-600 dark:text-green-400 mt-2' : 'text-3xl font-bold text-red-600 dark:text-red-400 mt-2'">
            ₱{{ balance.toLocaleString() }}
          </p>
        </div>
      </div>


      <!-- Charts -->
      <div class="col-span-12 lg:col-span-8">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
          <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold dark:text-white">Income & Expenses</h3>
            <select v-model="chartFilter"
              class="px-3 py-1 text-sm rounded-md border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
              <option value="month">This Month</option>
              <option value="lastMonth">Last Month</option>
              <option value="ytd">Year to Date</option>
            </select>
          </div>
          <BarChartOne :incomes="filteredIncomes" :expenses="filteredExpenses" />
        </div>
      </div>

      <div class="col-span-12 lg:col-span-4">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
          <h3 class="text-lg font-semibold mb-4 dark:text-white">Cash Flow Trend</h3>
          <LineChartOne :data="cashFlowData" />
        </div>
      </div>
    
      <!-- Recent Transactions -->
      <div class="col-span-12">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
          <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold dark:text-white">Recent Transactions</h3>
            <router-link to="/banking-cash-management/transaction-management"
              class="text-blue-600 dark:text-blue-400 text-sm font-semibold hover:underline">
              View All
            </router-link>
          </div>
          <!-- ✅ Pass incomes and expenses separately -->
          <BasicTableOne :incomes="recentIncomes" :expenses="recentExpenses" :limit="5" />
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import axios from '@/axios'
import AdminLayout from '../components/layout/AdminLayout.vue'
import BarChartOne from '../components/charts/BarChart/BarChartOne.vue'
import LineChartOne from '../components/charts/LineChart/LineChartOne.vue'
import BasicTableOne from '../components/tables/basic-tables/BasicTableOne.vue'

// =======================
// State
// =======================
const recentIncomes = ref<any[]>([])
const recentExpenses = ref<any[]>([])
const chartIncomes = ref<any[]>([])
const chartExpenses = ref<any[]>([])
const cashFlowData = ref<any[]>([])
const chartFilter = ref<'month' | 'lastMonth' | 'ytd'>('month')

// Totals
const totalIncome = ref(0)
const totalExpenses = ref(0)
const balance = computed(() => totalIncome.value - totalExpenses.value)


// Bank Balances
const bankBalances = ref([
  { id: 1, name: 'Main Checking', balance: 75000 },
  { id: 2, name: 'Savings Account', balance: 150000 },
  { id: 3, name: 'Business Account', balance: 25000 },
])


// =======================
// Helpers
// =======================
function applyFilter(data: any[], filter: string) {
  if (!data.length) return []
  const now = new Date()
  const currentMonth = now.toISOString().slice(0, 7)
  const lastMonthDate = new Date(now.getFullYear(), now.getMonth() - 1, 1)
  const lastMonth = lastMonthDate.toISOString().slice(0, 7)
  const currentYear = now.getFullYear().toString()

  switch (filter) {
    case 'month': return data.filter(d => d.month === currentMonth)
    case 'lastMonth': return data.filter(d => d.month === lastMonth)
    case 'ytd': return data.filter(d => d.month.startsWith(currentYear))
    default: return data
  }
}

const filteredIncomes = computed(() => applyFilter(chartIncomes.value, chartFilter.value))
const filteredExpenses = computed(() => applyFilter(chartExpenses.value, chartFilter.value))

// =======================
// Fetch data
// =======================
const fetchData = async () => {
  try {
    const res = await axios.get('/api/dashboard/summary')

    // Totals
    totalIncome.value = res.data.totalIncome || 0
    totalExpenses.value = res.data.totalExpenses || 0

    // ✅ Normalize recent incomes (use DB fields directly)
    recentIncomes.value = (res.data.recentIncomes || []).map((i: any) => ({
      date: i.income_date || i.created_at || '',
      description: i.description || '—',
      category: i.category || '—',
      amount: i.amount || 0,
      type: 'Income',
      status: i.status || 'Received'
    }))

    // ✅ Normalize recent expenses (use DB fields directly)
    recentExpenses.value = (res.data.recentExpenses || []).map((e: any) => ({
      date: e.expense_date || e.created_at || '',
      description: e.description || '—',
      category: e.category || '—',
      amount: e.amount || 0,
      type: 'Expense',
      status: e.status || 'Paid'
    }))

    // Cashflow for charts
    cashFlowData.value = res.data.cashflow || []
    chartIncomes.value = cashFlowData.value.map((c: any) => ({
      month: c.month,
      amount: c.income
    }))
    chartExpenses.value = cashFlowData.value.map((c: any) => ({
      month: c.month,
      amount: c.expense
    }))

    // Other sections
    outstandingPayables.value = res.data.outstandingPayables || outstandingPayables.value
    outstandingReceivables.value = res.data.outstandingReceivables || outstandingReceivables.value
    bankBalances.value = res.data.bankBalances || bankBalances.value
    actualIncome.value = res.data.actualIncome || actualIncome.value
    actualExpenses.value = res.data.actualExpenses || actualExpenses.value
  } catch (error) {
    console.error('Failed to load dashboard data', error)
  }
}

onMounted(fetchData)
</script>
