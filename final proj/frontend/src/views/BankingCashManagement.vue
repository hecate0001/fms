<template>
  <div class="font-poppins">
    <AdminLayout>
      <div class="space-y-8 p-6">
        <div>
          <h1 class="text-3xl font-bold dark:text-white mb-2">Banking & Cash Management</h1>
          <p class="text-gray-600 dark:text-gray-400">Reconciles bank statements, monitors cash flow, and manages transactions.</p>
        </div>

        <!-- Bank Reconciliation -->
        <section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
          <div class="flex justify-between items-center">
            <h3 class="text-2xl font-bold dark:text-white">Bank Reconciliation</h3>
            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-bold flex items-center gap-2">
              <PlusIcon />
              Upload Statement
            </button>
          </div>
          <p class="text-sm text-gray-500">Reconcile bank statements with system transactions.</p>
          <div class="overflow-x-auto">
            <table class="min-w-full table-auto">
              <thead>
                <tr class="bg-gray-50 dark:bg-gray-700">
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Date</th>
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Description</th>
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Amount</th>
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                  <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                </tr>
              </thead>
              <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                <tr v-for="item in reconciliationItems" :key="item.id">
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ item.date }}</td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ item.description }}</td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">₱{{ item.amount }}</td>
                  <td class="px-4 py-2 whitespace-nowrap">
                    <span :class="item.status === 'Reconciled' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                      {{ item.status }}
                    </span>
                  </td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm font-medium">
                    <button v-if="item.status !== 'Reconciled'" class="px-3 py-1 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200 font-semibold text-sm">
                      Reconcile
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Cash Flow Monitoring -->
        <section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
          <h3 class="text-2xl font-bold mb-2 dark:text-white">Cash Flow Monitoring</h3>
          <p class="text-sm text-gray-500">Track inflows vs outflows and current balances.</p>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-4 border border-gray-200 rounded-lg">
              <h4 class="text-lg font-semibold text-gray-500 mb-2">Total Inflows</h4>
              <p class="text-2xl font-bold dark:text-white">₱125,000</p>
            </div>
            <div class="p-4 border border-gray-200 rounded-lg">
              <h4 class="text-lg font-semibold text-gray-500 mb-2">Total Outflows</h4>
              <p class="text-2xl font-bold dark:text-white">₱98,500</p>
            </div>
            <div class="p-4 border border-gray-200 rounded-lg">
              <h4 class="text-lg font-semibold text-gray-500 mb-2">Net Cash Flow</h4>
              <p class="text-2xl font-bold dark:text-white">₱26,500</p>
            </div>
          </div>
          <div class="h-64 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center mt-4">
            <p class="text-gray-500">Cash Flow Chart Placeholder</p>
          </div>
        </section>

        <!-- Bank Accounts -->
        <section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
          <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold dark:text-white">Bank Accounts</h3>
            <button class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-bold flex items-center gap-2">
              <PlusIcon />
              Add Account
            </button>
          </div>
          <div class="space-y-4">
            <div v-for="account in bankAccounts" :key="account.id" class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
              <div class="flex justify-between items-center">
                <div>
                  <h4 class="font-medium text-gray-900 dark:text-white">{{ account.name }}</h4>
                  <p class="text-sm text-gray-500">{{ account.type }}</p>
                </div>
                <div class="text-right">
                  <p class="text-lg font-bold text-gray-900 dark:text-white">₱{{ account.balance }}</p>
                  <span v-if="account.primary" class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">Primary</span>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Transaction Management -->
        <section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
          <div class="flex justify-between items-center">
            <h3 class="text-2xl font-bold dark:text-white">Transaction Management</h3>
            <button class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-bold flex items-center gap-2">
              <PlusIcon />
              Add Transaction
            </button>
          </div>
          <div class="flex flex-col md:flex-row md:items-center md:gap-4 mb-4">
            <input type="text" placeholder="Search transactions..." class="flex-1 px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white mb-2 md:mb-0" />
            <select class="px-4 py-2 border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white w-full md:w-48">
              <option>All Categories</option>
              <option>Operating</option>
              <option>Investing</option>
              <option>Financing</option>
            </select>
          </div>
          <div class="overflow-x-auto">
            <table class="min-w-full table-auto">
              <thead>
                <tr class="bg-gray-50 dark:bg-gray-700">
                  <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Date</th>
                  <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Description</th>
                  <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Category</th>
                  <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Amount</th>
                  <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                </tr>
              </thead>
              <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                <tr v-for="transaction in transactions" :key="transaction.id">
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ transaction.date }}</td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ transaction.description }}</td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ transaction.category }}</td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900 dark:text-white" :class="transaction.type === 'credit' ? 'text-green-600' : 'text-red-600'">
                    {{ transaction.type === 'credit' ? '+' : '-' }}₱{{ transaction.amount }}
                  </td>
                  <td class="px-4 py-2 whitespace-nowrap text-sm font-medium flex items-center gap-2">
                    <button class="text-blue-600 hover:text-blue-900 w-6 h-6 flex items-center justify-center" aria-label="Edit">
                      <EditIcon />
                    </button>
                    <button class="text-red-600 hover:text-red-900 w-6 h-6 flex items-center justify-center" aria-label="Delete">
                      <TrashIcon />
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Reports & Export -->
        <section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
          <h3 class="text-2xl font-bold mb-2 dark:text-white">Reports & Export</h3>
          <p class="text-sm text-gray-500">Generate and export financial reports.</p>
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <button class="p-6 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 text-left">
              <h4 class="font-medium text-gray-900 dark:text-white mb-1">Cash Flow Statement</h4>
              <p class="text-sm text-gray-500">Generate monthly cash flow report</p>
            </button>
            <button class="p-6 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 text-left">
              <h4 class="font-medium text-gray-900 dark:text-white mb-1">Reconciliation Report</h4>
              <p class="text-sm text-gray-500">Export reconciliation summary</p>
            </button>
            <button class="p-6 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 text-left">
              <h4 class="font-medium text-gray-900 dark:text-white mb-1">Transaction History</h4>
              <p class="text-sm text-gray-500">Export transaction data</p>
            </button>
            <button class="p-6 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 text-left">
              <h4 class="font-medium text-gray-900 dark:text-white mb-1">Bank Balances</h4>
              <p class="text-sm text-gray-500">Export account balances</p>
            </button>
          </div>
        </section>
      </div>
    </AdminLayout>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import PlusIcon from '@/icons/PlusIcon.vue'
import EditIcon from '@/icons/EditIcon.vue'
import TrashIcon from '@/icons/TrashIcon.vue'

const reconciliationItems = ref([
  { id: 1, date: '2025-01-15', description: 'Salary Deposit', amount: '50000', status: 'Reconciled' },
  { id: 2, date: '2025-01-16', description: 'Office Rent', amount: '15000', status: 'Pending' },
  { id: 3, date: '2025-01-17', description: 'Client Payment', amount: '25000', status: 'Reconciled' },
  { id: 4, date: '2025-01-18', description: 'Utility Bill', amount: '5000', status: 'Pending' },
])

const bankAccounts = ref([
  { id: 1, name: 'Main Checking', type: 'Checking Account', balance: '75000', primary: true },
  { id: 2, name: 'Savings Account', type: 'Savings Account', balance: '150000', primary: false },
  { id: 3, name: 'Business Account', type: 'Business Checking', balance: '25000', primary: false },
])

const transactions = ref([
  { id: 1, date: '2025-01-15', description: 'Salary Deposit', category: 'Operating', amount: '50000', type: 'credit' },
  { id: 2, date: '2025-01-16', description: 'Office Rent Payment', category: 'Operating', amount: '15000', type: 'debit' },
  { id: 3, date: '2025-01-17', description: 'Client Invoice Payment', category: 'Operating', amount: '25000', type: 'credit' },
  { id: 4, date: '2025-01-18', description: 'Electricity Bill', category: 'Operating', amount: '5000', type: 'debit' },
  { id: 5, date: '2025-01-19', description: 'Equipment Purchase', category: 'Investing', amount: '30000', type: 'debit' },
])
</script>
