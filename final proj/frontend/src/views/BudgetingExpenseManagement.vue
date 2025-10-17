
<template>
  <AdminLayout>
    <div class="space-y-8 p-6 font-poppins">
      <!-- Page Title -->
      <header>
        <h1 class="text-2xl font-bold dark:text-white mb-1">Budget Planning & Analysis</h1>
        <p class="text-sm text-gray-500">Plan allocations, monitor usage, and track overspending.</p>
      </header>

      <!-- Summary Cards -->
      <section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
        <div class="flex justify-between items-center">
          <h3 class="text-xl font-bold dark:text-white">Budget Overview</h3>
          <button
            @click="openBudgetModal"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold"
          >
            Add Budget
          </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div class="p-4 border rounded-lg bg-gray-50 dark:bg-gray-700">
            <h4 class="text-sm font-medium text-gray-500">Total Budget</h4>
            <p class="text-2xl font-bold dark:text-white">{{ formatCurrency(totalBudget) }}</p>
          </div>
          <div class="p-4 border rounded-lg bg-gray-50 dark:bg-gray-700">
            <h4 class="text-sm font-medium text-gray-500">Total Expenses</h4>
            <p class="text-2xl font-bold text-red-600">{{ formatCurrency(totalExpenses) }}</p>
          </div>
          <div class="p-4 border rounded-lg bg-gray-50 dark:bg-gray-700">
            <h4 class="text-sm font-medium text-gray-500">Remaining Budget</h4>
            <p class="text-2xl font-bold"
               :class="remainingBudget < 0 ? 'text-red-600' : 'text-green-600'">
              {{ formatCurrency(remainingBudget) }}
            </p>
          </div>
        </div>
      </section>

      <!-- Category Breakdown -->
      <section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
        <h3 class="text-xl font-bold dark:text-white">Category Breakdown</h3>
        <p class="text-sm text-gray-500">Compare allocated vs. spent per category.</p>
        <div v-if="categoryStats.length" class="grid md:grid-cols-2 gap-4">
          <div v-for="cat in categoryStats" :key="cat.category || 'unbudgeted'"
              class="p-4 border rounded-lg bg-gray-50 dark:bg-gray-700">
            <h4 class="font-semibold dark:text-white">
              {{ cat.category && cat.category.trim() !== '' ? cat.category : 'Unbudgeted' }}
            </h4>
            <p class="text-sm text-gray-500">
              {{ formatCurrency(cat.spent) }} / {{ formatCurrency(cat.allocated) }}
              ({{ cat.allocated > 0 ? Math.round((cat.spent / cat.allocated) * 100) : 0 }}%)
            </p>
            <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
              <div class="h-2 rounded-full"
                  :class="cat.spent > cat.allocated ? 'bg-red-500' : 'bg-green-500'"
                  :style="{ width: (cat.allocated > 0 ? Math.min(100, (cat.spent / cat.allocated) * 100) : 0) + '%' }">
              </div>
            </div>
          </div>

        </div>
        <div v-else class="text-gray-500 text-sm">No category budgets defined yet.</div>
      </section>

      <!-- Expense Table -->
      <section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
        <div class="flex justify-between items-center">
          <h3 class="text-xl font-bold dark:text-white">Expense Records</h3>
          <button
            @click="openModal"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold"
          >
            Add Expense
          </button>
        </div>
        <p class="text-sm text-gray-500">Detailed list of expenses (for budget impact only).</p>

        <!-- Empty State -->
        <div v-if="!expenses.length" class="text-center py-6 text-gray-500">No expenses found.</div>

        <!-- Table -->
        <div v-else class="overflow-x-auto">
          <table class="min-w-full table-auto border-collapse">
            <thead>
              <tr class="bg-gray-50 dark:bg-gray-700">
                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Description</th>
                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Amount</th>
                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Date</th>
                <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase">Category</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
              <tr v-for="expense in expenses" :key="expense.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                <td class="px-4 py-2 text-sm dark:text-white">{{ expense.description }}</td>
                <td class="px-4 py-2 text-sm dark:text-white">{{ formatCurrency(expense.amount) }}</td>
                <td class="px-4 py-2 text-sm dark:text-white">{{ formatDate(expense.expense_date) }}</td>
                <td class="px-4 py-2 text-sm dark:text-white">{{ expense.category }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Add Expense Modal -->
<div v-if="showModal" class="fixed inset-0 flex items-center justify-center z-50">
  <div class="fixed inset-0 bg-gray-900/50" @click="closeModal"></div>
  <div class="bg-white dark:bg-gray-800 p-6 rounded-lg max-w-md w-full mx-4 shadow-lg relative z-10">
    <h3 class="text-lg font-semibold dark:text-white mb-4">Add Expense</h3>
    <form @submit.prevent="handleSubmit" class="space-y-4">
      
      <!-- Description -->
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-1">Description</label>
        <input v-model="form.description" type="text" required
          class="w-full px-3 py-2 border rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
      </div>

      <!-- Amount -->
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-1">Amount</label>
        <input v-model.number="form.amount" type="number" step="0.01" min="1" required
          class="w-full px-3 py-2 border rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
      </div>

      <!-- Date -->
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-1">Date</label>
        <input v-model="form.expense_date" type="date" required
          min="2000-01-01" max="2025-12-31"
          class="w-full px-3 py-2 border rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
      </div>

      <!-- Category -->
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-1">Category</label>
        <select v-model="form.category" required
          class="w-full px-3 py-2 border rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white">
          <!-- Explicit placeholder -->
          <option disabled value="">Select category</option>

          <!-- Dynamically generated categories -->
          <option v-for="cat in availableCategories" :key="cat" :value="cat">
            {{ cat }}
          </option>
        </select>

      </div>

      <!-- Actions -->
      <div class="flex justify-end gap-2">
        <button type="button" @click="closeModal"
          class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 dark:bg-gray-600 dark:text-white">
          Cancel
        </button>
        <button type="submit"
          class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50">
          Save
        </button>
      </div>
    </form>
  </div>
</div>
<!-- End Add Expense Modal -->


<!-- Add Budget Modal -->
<div v-if="showBudgetModal" class="fixed inset-0 flex items-center justify-center z-50">
  <div class="fixed inset-0 bg-gray-900/50" @click="closeBudgetModal"></div>
  <div class="bg-white dark:bg-gray-800 p-6 rounded-lg max-w-md w-full mx-4 shadow-lg relative z-10">
    <h3 class="text-lg font-semibold dark:text-white mb-4">Add Budget</h3>
    <form @submit.prevent="handleBudgetSubmit" class="space-y-4">
      
      <!-- Amount -->
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-1">Amount</label>
        <input v-model.number="budgetForm.amount" type="number" step="0.01" required min="1" 
          class="w-full px-3 py-2 border rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
      </div>

      <!-- Category -->
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-1">Category</label>
        <select v-model="budgetForm.category" required
          class="w-full px-3 py-2 border rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white">
          <!-- Explicit placeholder -->
          <option disabled value="">Select category</option>

          <!-- Dynamically generated categories -->
          <option v-for="cat in availableCategories" :key="cat" :value="cat">
            {{ cat }}
          </option>
        </select>


      </div>

      <!-- Notes -->
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-1">Notes</label>
        <textarea v-model="budgetForm.notes" rows="2"
          class="w-full px-3 py-2 border rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white"
          placeholder="Optional notes or description"></textarea>
      </div>

      <!-- Actions -->
      <div class="flex justify-end gap-2">
        <button type="button" @click="closeBudgetModal"
          class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 dark:bg-gray-600 dark:text-white">
          Cancel
        </button>
        <button type="submit"
          :disabled="budgetLoading"
          class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50">
          {{ budgetLoading ? 'Saving…' : 'Save' }}
        </button>
      </div>
    </form>
  </div>
</div>
<!-- End Add Budget Modal -->



    </div>
  </AdminLayout>
</template>


<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import axios from '@/axios'
import Swal from 'sweetalert2'

interface Expense {
  id: number
  category: string
  description?: string
  amount: number
  expense_date: string
}

interface CategoryStat {
  category: string
  allocated: number
  spent: number
  remaining: number
}

const expenses = ref<Expense[]>([])
const categoryStats = ref<CategoryStat[]>([])

const showModal = ref(false)
const showBudgetModal = ref(false)

const totalBudget = ref(0)
const totalExpenses = ref(0)
const remainingBudget = ref(0)
const defaultCategories = ['Payroll', 'Travel', 'Marketing', 'Supplies']

const form = ref({
  category: '',
  description: '',
  amount: 0,
  expense_date: '',
})

const budgetForm = ref({
  amount: 0,
  category: '',
  notes: ''
})

// loading flags
const expenseLoading = ref(false)
const budgetLoading = ref(false)

// =======================
// Derived Categories for Dropdown
// =======================
const availableCategories = computed(() => {
  const cats = categoryStats.value
    .map(c => c.category?.trim())
    .filter(c => c && c !== '') // remove null/blank

  // Merge defaults + backend + Unbudgeted, deduplicated
  return Array.from(new Set([...defaultCategories, ...cats, 'Unbudgeted']))
})


// =======================
// API Calls
// =======================
async function fetchSummary() {
  try {
    const response = await axios.get('/api/budgets/summary', { withCredentials: true })
    if (response.data) {
      totalBudget.value = response.data.total_budget ?? 0
      totalExpenses.value = response.data.total_expenses ?? 0
      remainingBudget.value = response.data.remaining_budget ?? 0
    }
  } catch (err) {
    console.error('Failed to load summary:', err)
  }
}

async function fetchCategorySummary() {
  try {
    const response = await axios.get('/api/budgets/summary/categories', { withCredentials: true })
    categoryStats.value = Array.isArray(response.data) ? response.data : []
  } catch (err) {
    console.error('Failed to load category summary:', err)
    categoryStats.value = []
  }
}

async function fetchExpenses() {
  try {
    const response = await axios.get('/api/expenses', { withCredentials: true })
    if (response.data?.expenses?.data) {
      expenses.value = response.data.expenses.data
    } else {
      expenses.value = []
      console.warn('Unexpected response shape:', response.data)
    }
  } catch (err) {
    console.error('Failed to load expenses:', err)
    expenses.value = []
  }
}

async function handleSubmit() {
  if (expenseLoading.value) return
  expenseLoading.value = true
  try {
    // Ensure category is set, fallback to "Unbudgeted"
    if (!form.value.category) {
      form.value.category = 'Unbudgeted'
    }

    const response = await axios.post('/api/expenses', form.value, { withCredentials: true })
    if (response.data) {
      expenses.value.unshift(response.data)
      closeModal()
      await fetchSummary()
      await fetchCategorySummary()
      Swal.fire('Success', 'Expense added successfully', 'success')
    }
  } catch (err) {
    Swal.fire('Error', 'Failed to add expense', 'error')
  } finally {
    expenseLoading.value = false
  }
}

async function handleBudgetSubmit() {
  const amount = Number(budgetForm.value.amount) || 0
  if (amount <= 0) {
    await Swal.fire('Invalid amount', 'Please enter an amount greater than 0.', 'warning')
    return
  }

  if (budgetLoading.value) return
  budgetLoading.value = true

  try {
    const payload = {
      amount: budgetForm.value.amount,
      category: budgetForm.value.category || null,
      notes: budgetForm.value.notes || null,
    }

    const response = await axios.post('/api/budgets', payload, { withCredentials: true })
    if (response.data) {
      totalBudget.value = response.data.total_budget ?? 0
      totalExpenses.value = response.data.total_expenses ?? 0
      remainingBudget.value = response.data.remaining_budget ?? 0

      await fetchCategorySummary()
      closeBudgetModal()
      Swal.fire('Budget Added', `New total: ${formatCurrency(totalBudget.value)}`, 'success')
    }
  } catch (err) {
    Swal.fire('Error', 'Failed to add budget', 'error')
  } finally {
    budgetLoading.value = false
  }
}

// =======================
// Modal Controls
// =======================
function openModal() { showModal.value = true }
function closeModal() {
  showModal.value = false
  form.value = { category: '', description: '', amount: 0, expense_date: '' }
}
function openBudgetModal() { showBudgetModal.value = true }
function closeBudgetModal() {
  showBudgetModal.value = false
  budgetForm.value = { amount: 0, category: '', notes: '' }
}

// =======================
// Helpers
// =======================
function formatCurrency(value: number) {
  return new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' }).format(value)
}
function formatDate(date: string) {
  return new Date(date).toLocaleDateString('en-PH', { year: 'numeric', month: 'short', day: '2-digit' })
}

// =======================
// Lifecycle
// =======================
onMounted(async () => {
  await fetchSummary()
  await fetchCategorySummary()
  await fetchExpenses()
})
</script>
