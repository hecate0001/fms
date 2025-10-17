<template>
  <admin-layout>
    <div class="grid grid-cols-12 gap-4 md:gap-6">
      <!-- Header -->
      <div class="col-span-12 flex items-center justify-between">
        <h1 class="text-2xl font-bold mb-4 dark:text-white">Invoices Section</h1>
        <button @click="$router.push('/invoices/create')" 
                class="flex items-center bg-blue-600 text-white font-bold px-3 py-2 rounded-lg hover:bg-blue-700">
          <PlusIcon class="w-3 h-3 mr-2" />
          Create Invoice
        </button>
      </div>

<!-- Metrics -->
<div class="col-span-12 md:col-span-3" v-for="metric in [
  { label: 'Due', amount: dueAmount, count: pendingTotal },
  { label: 'Paid', amount: paidAmount, count: paidTotal },
  { label: 'Overdue', amount: overdueAmount, count: overdueTotal },
  { label: 'Total', amount: totalAmount, count: globalTotal }
]" :key="metric.label">
  <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h3 class="text-lg font-semibold mb-2 text-gray-500">{{ metric.label }}</h3>
    <p class="text-2xl font-bold dark:text-white">₱{{ metric.amount.toLocaleString() }}</p>
    <p class="text-sm text-gray-500">{{ metric.count }} invoices</p>
  </div>
</div>



      <!-- Invoices Table -->
      <div class="col-span-12">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
          <!-- Filters -->
          <div class="p-6 border-b border-gray-200 dark:border-gray-700 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h3 class="text-lg font-semibold dark:text-white">Invoices</h3>
            <div class="flex items-center gap-2 md:gap-4">
              <!-- Status buttons -->
              <div class="flex space-x-2">
                <button v-for="status in ['all','pending','paid','overdue']" :key="status"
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
              <input v-model="searchTerm" type="text" placeholder="Search invoices..."
                     @keyup.enter="handleSearch"
                     class="flex-1 max-w-md px-3 py-2 border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500"/>

              <!-- Date filter -->
              <div class="relative">
                <button @click="toggleDateFilter"
                        class="flex items-center px-3 py-2 border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 hover:bg-gray-50 dark:hover:bg-gray-600">
                  <span class="text-sm text-gray-500 font-bold">Filter</span>
                  <ChevronDownIcon :class="showDateFilter ? 'rotate-180' : ''" class="w-4 h-4 ml-1 transition-transform duration-200"/>
                </button>
                <div v-if="showDateFilter" class="absolute right-0 mt-1 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md shadow-lg p-3 z-10 min-w-[220px]">
                  <div class="flex items-center gap-2">
                    <input type="date" v-model="dateFrom" class="flex-1 px-2 py-1 border border-gray-300 rounded dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm"/>
                    <span class="text-gray-500 font-semibold dark:text-gray-400 text-sm">to</span>
                    <input type="date" v-model="dateTo" class="flex-1 px-2 py-1 border border-gray-300 rounded dark:bg-gray-700 dark:border-gray-600 dark:text-white text-sm"/>
                  </div>
                </div>
              </div>

              <!-- Export -->
              <button @click="exportToCSV"
                      class="flex items-center px-3 py-2 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700 font-semibold">
                <SendIcon class="w-4 h-4 mr-2"/> Export
              </button>
            </div>
          </div>

          <!-- Table -->
          <div class="overflow-x-auto">
            <table class="min-w-full">
              <thead>
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-bold text-gray-500">Invoice #</th>
                  <th class="px-6 py-3 text-left text-xs font-bold text-gray-500">Client</th>
                  <th class="px-6 py-3 text-left text-xs font-bold text-gray-500">Issue Date</th>
                  <th class="px-6 py-3 text-left text-xs font-bold text-gray-500">Due Date</th>
                  <th class="px-6 py-3 text-left text-xs font-bold text-gray-500">Amount</th>
                  <th class="px-6 py-3 text-left text-xs font-bold text-gray-500">Status</th>
                  <th class="px-6 py-3 text-left text-xs font-bold text-gray-500">Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="invoice in invoices" :key="invoice.id">
                  <td class="px-6 py-4 text-gray-900 dark:text-white">{{ invoice.invoice_number }}</td>
                  <td class="px-6 py-4 text-gray-900 dark:text-white">{{ invoice.client_name }}</td>
                  <td class="px-6 py-4 text-gray-900 dark:text-white">{{ formatDate(invoice.invoice_date) }}</td>
                  <td class="px-6 py-4 text-gray-900 dark:text-white">{{ formatDate(invoice.due_date) }}</td>
                  <td class="px-6 py-4 text-gray-900 dark:text-white">₱{{ Number(invoice.total).toLocaleString() }}</td>
                  <td class="px-6 py-4 text-gray-900 dark:text-white">{{ invoice.status }}</td>
                  <td class="px-6 py-4 flex items-center space-x-3">
                    <TrashIcon @click="deleteInvoice(invoice.id)" class="w-5 h-5 text-red-600 cursor-pointer hover:text-red-800 dark:text-red-400 dark:hover:text-red-300"/>
                  </td>
                </tr>
              </tbody>
            </table>

                        <!-- Pagination -->
            <div class="flex justify-end items-end space-x-2 p-4">
              <!-- Prev button -->
              <button
                @click="changePage(currentPage - 1)"
                :disabled="currentPage === 1"
                class="px-3 py-1 rounded border bg-gray-100 text-gray-700 disabled:opacity-50"
              >
                Prev
              </button>

              <!-- Page numbers -->
              <button
                v-for="page in lastPage"
                :key="page"
                @click="changePage(page)"
                :class="[
                  'px-3 py-1 rounded border',
                  page === currentPage
                    ? 'bg-blue-600 text-white border-blue-600'
                    : 'bg-white text-gray-700 hover:bg-gray-100'
                ]"
              >
                {{ page }}
              </button>

              <!-- Next button -->
              <button
                @click="changePage(currentPage + 1)"
                :disabled="currentPage === lastPage"
                class="px-3 py-1 rounded border bg-gray-100 text-gray-700 disabled:opacity-50"
              >
                Next
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </admin-layout>
</template>

             


<script>
import AdminLayout from '../components/layout/AdminLayout.vue'
import { TrashIcon, ChevronDownIcon, SendIcon, PlusIcon } from '@/icons'
import Swal from 'sweetalert2'
import axios from '@/axios'

export default {
  components: { AdminLayout, TrashIcon, ChevronDownIcon, SendIcon, PlusIcon },
  name: 'Invoices',
  data() {
    return {
      invoices: [],
      currentPage: 1,
      lastPage: 1,
      perPage: 10,
      total: 0,
      loading: false,
      filterStatus: 'all',
      searchTerm: '',
      dateFrom: '',
      dateTo: '',
      showDateFilter: false,

      // global counts from backend
      globalTotal: 0,
      paidTotal: 0,
      pendingTotal: 0,
      overdueTotal: 0,
      draftTotal: 0,

      // global amounts from backend
      globalAmount: 0,
      paidAmountGlobal: 0,
      pendingAmountGlobal: 0,
      overdueAmountGlobal: 0,
      draftAmountGlobal: 0
    }
  },
  computed: {
    paidCount() { return this.paidTotal },
    dueCount() { return this.pendingTotal },
    overdueCount() { return this.overdueTotal },
    totalCount() { return this.globalTotal },

    paidAmount() { return this.paidAmountGlobal },
    dueAmount() { return this.pendingAmountGlobal },
    overdueAmount() { return this.overdueAmountGlobal },
    totalAmount() { return this.globalAmount }
  },
  watch: {
    searchTerm(newVal) {
      if (newVal === '') {
        this.fetchInvoices(1)
      }
    }
  },
  methods: {
    async fetchInvoices(page = 1) {
      this.loading = true
      try {
        const res = await axios.get('http://localhost:8000/api/invoices', {
          params: {
            page,
            per_page: this.perPage,
            status: this.filterStatus !== '' && this.filterStatus !== 'all' ? this.filterStatus : null,
            search: this.searchTerm?.trim() || null,
            date_from: this.dateFrom || null,
            date_to: this.dateTo || null
          }
        })

        const invoicesPaginator = res.data.invoices

        this.invoices = invoicesPaginator.data
        this.currentPage = invoicesPaginator.current_page
        this.lastPage = invoicesPaginator.last_page
        this.total = invoicesPaginator.total

        if (res.data.counts) {
          this.globalTotal = res.data.counts.total
          this.paidTotal = res.data.counts.paid
          this.pendingTotal = res.data.counts.pending
          this.overdueTotal = res.data.counts.overdue
          this.draftTotal = res.data.counts.draft
        }

        if (res.data.amounts) {
          this.globalAmount = res.data.amounts.total
          this.paidAmountGlobal = res.data.amounts.paid
          this.pendingAmountGlobal = res.data.amounts.pending
          this.overdueAmountGlobal = res.data.amounts.overdue
          this.draftAmountGlobal = res.data.amounts.draft
        }
      } catch (error) {
        console.error(error)
        Swal.fire('Error', 'Failed to load invoices', 'error')
      } finally {
        this.loading = false
      }
    },
    changePage(page) {
      if (page >= 1 && page <= this.lastPage) {
        this.fetchInvoices(page)
      }
    },
    setFilterStatus(status) {
      this.filterStatus = status
      this.searchTerm = ''
      this.dateFrom = ''
      this.dateTo = ''
      this.fetchInvoices(1)
    },
    clearDateFilters() {
      this.dateFrom = ''
      this.dateTo = ''
      this.fetchInvoices(1)
    },
    toggleDateFilter() {
      this.showDateFilter = !this.showDateFilter
    },
    exportToCSV() {
      const headers = ['Invoice #', 'Client', 'Issue Date', 'Due Date', 'Amount', 'Status']
      const csvContent = [
        headers.join(','),
        ...this.invoices.map(inv => [
          inv.invoice_number,
          inv.client_name,
          this.formatDate(inv.invoice_date), // 👈 formatted
          this.formatDate(inv.due_date),     // 👈 formatted
          inv.total,
          inv.status
        ].join(','))
      ].join('\n')

      const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' })
      const link = document.createElement('a')
      const url = URL.createObjectURL(blob)
      link.setAttribute('href', url)
      link.setAttribute('download', 'invoices.csv')
      link.style.visibility = 'hidden'
      document.body.appendChild(link)
      link.click()
      document.body.removeChild(link)
      URL.revokeObjectURL(url)
    },
    async deleteInvoice(id) {
      Swal.fire({
        title: 'Are you sure?',
        text: "This will permanently remove the invoice.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
      }).then(async (result) => {
        if (result.isConfirmed) {
          try {
            await axios.delete(`http://localhost:8000/api/invoices/${id}`)
            this.fetchInvoices(this.currentPage)
            Swal.fire('Deleted!', 'Invoice has been deleted.', 'success')
          } catch (error) {
            console.error(error)
            Swal.fire('Error', 'Failed to delete invoice', 'error')
          }
        }
      })
    },
    handleSearch() {
      this.fetchInvoices(1)
    },
    // 👇 New helper for formatting dates
    formatDate(dateStr) {
      if (!dateStr) return ''
      return new Date(dateStr).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short', // Dec
        day: '2-digit'  // 12
      })
    }
  },
  mounted() {
    this.fetchInvoices()
  }
}
</script>








