<template>
  <div class="font-poppins">
    <AdminLayout>
      <div class="space-y-8 p-6">
        <div>
          <h1 class="text-2xl font-bold dark:text-white mb-2">Transaction History</h1>
          <p class="text-gray-600 dark:text-gray-400">See Your Previous transactions.</p>
        </div>
        <section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow min-h-[600px] flex flex-col">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between md:gap-4 mb-4">
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search transactions..."
              class="px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white max-w-md mb-2 md:mb-0"
            />

          </div>
          <div class="overflow-x-auto flex-grow">
            <table class="min-w-full table-auto">
              <thead>
                <tr class="bg-gray-50 dark:bg-gray-700">
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Date</th>
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Description</th>
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Category</th>
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Type</th>
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Amount</th>
                </tr>
              </thead>
              <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                <tr v-for="transaction in paginatedTransactions" :key="transaction.id">
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ formatDate(transaction.date) }}</td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ transaction.description }}</td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ transaction.category }}</td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm">
                    <span
                      :class="transaction.type === 'credit' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'"
                      class="px-2 py-1 rounded-full text-xs font-semibold"
                    >
                      {{ transaction.type === 'credit' ? 'Income' : 'Expense' }}
                    </span>
                  </td>
                  <td
                    class="px-4 py-2 whitespace-nowrap text-sm dark:text-white"
                    :class="transaction.type === 'credit' ? 'text-green-600' : 'text-red-600'"
                  >
                    {{ transaction.type === 'credit' ? '+' : '-' }}{{ formatCurrency(transaction.amount) }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="flex justify-between items-center mt-4">
            <button
              class="px-3 py-2 font-semibold text-white bg-gray-300 rounded disabled:opacity-50"
              :disabled="currentPage === 1"
              @click="prevPage"
            >
              Previous
            </button>
            <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">
              Page {{ currentPage }} of {{ totalPages }}
            </span>
            <button
              class="px-3 py-2 font-semibold text-white bg-gray-300 rounded disabled:opacity-50"
              :disabled="currentPage === totalPages"
              @click="nextPage"
            >
              Next
            </button>
          </div>
        </section>

      </div>
    </AdminLayout>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import Swal from 'sweetalert2'
import AdminLayout from '@/components/layout/AdminLayout.vue'

import axios from '@/axios'

/**
 * Combined transactions list populated from AccountPayable (expenses) and AccountReceivable (incomes).
 * - expenses -> type: 'debit'
 * - incomes  -> type: 'credit'
 */

// data
const transactions = ref<any[]>([])
const searchQuery = ref('')
const selectedCategory = ref('All Categories')
const currentPage = ref(1)
const itemsPerPage = ref(10)

// helpers
const formatCurrency = (value) =>
  new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(Number(value) || 0)

const formatDate = (value: string | Date | number) => {
  if (!value) return ''
  const d = new Date(value)
  if (isNaN(d.getTime())) return ''
  // format as "DD Mon YYYY" (e.g. "17 Oct 2025")
  return new Intl.DateTimeFormat('en-PH', { day: '2-digit', month: 'short', year: 'numeric' }).format(d)
}

const parseListFromResponse = (res) => {
  if (!res || !res.data) return []
  const d = res.data
  if (Array.isArray(d)) return d
  if (Array.isArray(d.data)) return d.data
  if (d.expenses && Array.isArray(d.expenses.data)) return d.expenses.data
  if (d.incomes && Array.isArray(d.incomes.data)) return d.incomes.data
  // fallback: try common properties
  return d.items || d.records || []
}

const fetchTransactions = async () => {
  try {
    // request a large per_page to get recent items; adjust as needed
    const [expRes, incRes] = await Promise.all([
      axios.get('/api/expenses', { params: { per_page: 1000 } }),
      axios.get('/api/incomes', { params: { per_page: 1000 } })
    ])

    const expensesList = parseListFromResponse(expRes)
    const incomesList = parseListFromResponse(incRes)

    const mappedExpenses = (expensesList || []).map((e) => ({
      id: `exp-${e.id ?? Math.random().toString(36).slice(2,8)}`,
      date: e.expense_date || e.created_at || '',
      description: e.description || e.notes || 'Expense',
      category: e.category || 'Expense',
      amount: Number(e.amount || 0),
      type: 'debit'
    }))

    const mappedIncomes = (incomesList || []).map((i) => ({
      id: `inc-${i.id ?? Math.random().toString(36).slice(2,8)}`,
      date: i.income_date || i.created_at || '',
      description: i.description || i.notes || 'Income',
      category: i.category || 'Income',
      amount: Number(i.amount || 0),
      type: 'credit'
    }))

    // combine and sort by date descending
    transactions.value = [...mappedIncomes, ...mappedExpenses].sort((a, b) => {
      const ta = a.date ? new Date(a.date).getTime() : 0
      const tb = b.date ? new Date(b.date).getTime() : 0
      return tb - ta
    })
  } catch (err) {
    console.error('Failed to load transactions:', err)
    Swal.fire('Error', 'Failed to load transactions', 'error')
  }
}

// filters + pagination
const filteredTransactions = computed(() => {
  let filtered = transactions.value
  if (searchQuery.value) {
    const q = searchQuery.value.toLowerCase()
    filtered = filtered.filter(t =>
      (t.description || '').toLowerCase().includes(q) ||
      (t.category || '').toLowerCase().includes(q)
    )
  }
  if (selectedCategory.value && selectedCategory.value !== 'All Categories') {
    filtered = filtered.filter(t => t.category === selectedCategory.value)
  }
  return filtered
})

const paginatedTransactions = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value
  return filteredTransactions.value.slice(start, start + itemsPerPage.value)
})

const totalPages = computed(() => Math.max(1, Math.ceil(filteredTransactions.value.length / itemsPerPage.value)))

const nextPage = () => { if (currentPage.value < totalPages.value) currentPage.value++ }
const prevPage = () => { if (currentPage.value > 1) currentPage.value-- }

onMounted(() => {
  fetchTransactions()
})
</script>
