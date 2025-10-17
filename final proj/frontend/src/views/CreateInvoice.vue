<template>
  <admin-layout>
    <div class="space-y-6 w-full p-0 m-0">
      <!-- Page Title and Breadcrumb -->
      <div class="col-span-12">
        <nav class="flex mb-4" aria-label="Breadcrumb">
          <router-link
            to="/invoices"
            class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white mr-4"
          >
            <ChevronRightIcon class="w-4 h-4 transform -rotate-180" />
            Back to Invoices
          </router-link>
        </nav>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">
          Create Invoice
        </h1>
      </div>

<!-- Invoice Details Card -->
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-6">
  <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
    Invoice Details
  </h3>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Invoice Number -->
    <div>
  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
    Invoice Number
  </label>
  <input
    v-model="formData.invoiceNumber"
    type="text"
    readonly
    class="block w-full rounded-md border border-gray-300 bg-gray-100 text-gray-600 
           px-3 py-2 text-sm shadow-sm cursor-not-allowed
           dark:bg-gray-700 dark:border-gray-600 dark:text-gray-400"
  />
  <small class="text-gray-500 dark:text-gray-400">Automatically generated</small>
</div>


    <!-- Customer Name -->
    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
        Customer Name
      </label>
      <input
        v-model="formData.clientName"
        type="text"
        placeholder="Enter customer name"
        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm 
               shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500
               dark:bg-gray-700 dark:border-gray-600 dark:text-white 
               placeholder-gray-400 dark:placeholder-gray-500"
      />
    </div>

    <!-- Customer Email -->
    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
        Customer Email
      </label>
      <input
        v-model="formData.clientEmail"
        type="email"
        placeholder="Enter customer email"
        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm 
               shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500
               dark:bg-gray-700 dark:border-gray-600 dark:text-white 
               placeholder-gray-400 dark:placeholder-gray-500"
      />
    </div>

    <!-- Customer Address -->
    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
        Customer Address
      </label>
      <input
        v-model="formData.clientAddress"
        type="text"
        placeholder="Enter customer address"
        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm 
               shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500
               dark:bg-gray-700 dark:border-gray-600 dark:text-white 
               placeholder-gray-400 dark:placeholder-gray-500"
      />
    </div>

    <!-- Payment Condition -->
    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
        Payment Condition
      </label>
      <select
        v-model="formData.paymentConditions"
        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm 
               shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500
               dark:bg-gray-700 dark:border-gray-600 dark:text-white"
      >
        <option value="">Select Payment Condition</option>
        <option v-for="condition in paymentConditions" :key="condition" :value="condition">
          {{ condition }}
        </option>
      </select>
    </div>

    <!-- Currency -->
    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
        Currency
      </label>
      <select
        v-model="formData.currency"
        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm 
               shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500
               dark:bg-gray-700 dark:border-gray-600 dark:text-white"
      >
        <option value="PHP">PHP</option>
      </select>
    </div>

    <!-- Issue Date -->
    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
        Issue Date
      </label>
      <input
        v-model="formData.invoiceDate"
        type="date"
        min="2000-01-01"
        max="2025-12-31"
        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm 
               shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500
               dark:bg-gray-700 dark:border-gray-600 dark:text-white"
      />
    </div>

    <!-- Due Date -->
    <div>
      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
        Due Date
      </label>
      <input
        v-model="formData.dueDate"
        type="date"
        min="2000-01-01"
        max="2025-12-31"
        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm 
               shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500
               dark:bg-gray-700 dark:border-gray-600 dark:text-white"
      />
    </div>
  </div>

  <!-- Additional Info -->
  <div>
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
      Additional Info
    </label>
    <textarea
      v-model="formData.additionalInfo"
      rows="2"
      placeholder="Receipt info (optional)"
      class="block w-full rounded-md border border-gray-300 bg-white px-3 py-10 text-sm 
             shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500
             dark:bg-gray-700 dark:border-gray-600 dark:text-white resize-none 
             placeholder-gray-400 dark:placeholder-gray-500"
    ></textarea>
  </div>
</div>





      <!-- Products & Order Summary Section -->
      <div class="col-span-12">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-6">
          <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Products</h3>

          <!-- Product Table -->
          <div class="overflow-x-auto">
            <table class="min-w-full">
              <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                  <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 dark:text-gray-300 uppercase">#</th>
                  <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 dark:text-gray-300 uppercase">Product Name</th>
                  <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 dark:text-gray-300 uppercase">Price</th>
                  <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 dark:text-gray-300 uppercase">Quantity</th>
                  <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 dark:text-gray-300 uppercase">Discount</th>
                  <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 dark:text-gray-300 uppercase">Total</th>
                  <th class="px-6 py-3 text-left text-sm font-medium text-gray-500 dark:text-gray-300 uppercase">Actions</th>
                </tr>
              </thead>
              <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                <tr v-for="(product, index) in products" :key="index">
                  <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">{{ index + 1 }}</td>
                  <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">{{ product.productName }}</td>
                  <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">₱{{ formatCurrency(product.unitCost) }}</td>
                  <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">{{ product.quantity }}</td>
                  <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">{{ product.discount }}%</td>
                  <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">₱{{ formatCurrency(product.total) }}</td>
                                    <td class="px-6 py-4">
                    <TrashIcon 
                      @click="removeRow(index)" 
                      class="w-5 h-5 text-red-600 cursor-pointer hover:text-red-800 
                             dark:text-red-400 dark:hover:text-red-300" 
                    />
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Add Product Form -->
          <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
            <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
              Add Product
            </h4>
            <div class="grid grid-cols-12 gap-4 items-end">
              <!-- Product Name -->
              <div class="col-span-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Product Name
                </label>
                <input
                  v-model="newProduct.productName"
                  type="text"
                  placeholder="Product Name"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm 
                         focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                         dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                />
              </div>

              <!-- Price -->
              <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Price
                </label>
                <input
                  v-model.number="newProduct.unitCost"
                  type="number"
                  min="0"
                  step="0.01"
                  placeholder="0.00"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm 
                         focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                         dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                />
              </div>

              <!-- Quantity -->
              <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Quantity
                </label>
                <input
                  v-model.number="newProduct.quantity"
                  type="number"
                  min="1"
                  placeholder="1"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm 
                         focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                         dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                />
              </div>

              <!-- Discount -->
              <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Discount (%)
                </label>
                <input
                  v-model.number="newProduct.discount"
                  type="number"
                  min="0"
                  max="100"
                  placeholder="0"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm 
                         focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                         dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                />
              </div>

              <!-- Add Button -->
              <div class="col-span-2 flex">
                <button
                  @click="addProduct"
                  type="button"
                  class="self-end bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 
                         font-bold w-full shadow-sm"
                >
                  Add
                </button>
              </div>
            </div>
          </div>

          <!-- Order Summary -->
          <div class="pt-6 border-t border-gray-200 dark:border-gray-700">
            <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
              Order Summary
            </h4>
            <div class="bg-blue-50 dark:bg-blue-900/20 p-6 rounded-lg space-y-4">
              <div class="flex justify-between text-base text-gray-700 dark:text-gray-300">
                <span class="font-medium">Subtotal</span>
                <span class="font-semibold">₱{{ formatCurrency(subtotal) }}</span>
              </div>
              <div class="flex justify-between text-base text-gray-700 dark:text-gray-300">
                <span class="font-medium">VAT</span>
                <span class="font-semibold">₱{{ formatCurrency(vat) }}</span>
              </div>
              <div class="flex justify-between text-2xl font-bold text-gray-900 dark:text-white pt-4 border-t border-gray-200 dark:border-gray-700">
                <span>Total</span>
                <span>₱{{ formatCurrency(total) }}</span>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="flex justify-end space-x-4 pt-6">
            <router-link
              to="/invoices"
              class="px-6 py-3 bg-gray-200 font-bold text-gray-700 rounded-lg hover:bg-gray-300 
                     focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors duration-200"
            >
              Cancel
            </router-link>
            <button
              @click="saveInvoice(true)"
              :disabled="saving"
              type="submit"
              class="px-6 py-3 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 
                     focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-200 flex items-center gap-2"
            >
              Save Invoice
            </button>
          </div>
        </div>
      </div>
    </div>
  </admin-layout>
</template>


               

<script>
import AdminLayout from '../components/layout/AdminLayout.vue'
import { TrashIcon, ChevronRightIcon } from '@/icons'
import Swal from 'sweetalert2'
import axios from '@/axios'

export default {
  components: { AdminLayout, TrashIcon, ChevronRightIcon },
  name: 'CreateInvoice',
  data() {
    return {
      formData: {
        invoiceNumber: '',
        clientName: '',
        clientEmail: '',
        clientAddress: '',
        paymentConditions: '',
        currency: 'PHP',
        invoiceDate: '',
        dueDate: '',
        additionalInfo: '',
        status: 'Pending',
      },
      products: [],
      newProduct: { productName: '', unitCost: 0, quantity: 1, discount: 0 },
      paymentConditions: ['Net 30', 'Net 60', 'Due on Receipt', 'COD'],
      currencies: ['PHP'],
      saving: false   // 👈 flag to prevent spamming
    }
  },
  computed: {
    subtotal() {
      return this.products.reduce((sum, product) => sum + (product.total || 0), 0)
    },
    vat() {
      return this.subtotal * 0.12 // ✅ flat 12% VAT
    },
    total() {
      return this.subtotal + this.vat
    }
  },
  methods: {
    async fetchInvoiceNumber() {
      try {
        const res = await axios.get('http://localhost:8000/api/invoices/generate-number')
        this.formData.invoiceNumber = res.data.invoice_number
      } catch (error) {
        console.error('Failed to fetch invoice number', error)
        Swal.fire('Error!', 'Could not generate invoice number.', 'error')
      }
    },

    isValidDate(dateStr) {
      if (!dateStr) return false
      const date = new Date(dateStr)
      if (isNaN(date.getTime())) return false
      const year = date.getFullYear()
      return year >= 1900 && year <= 2100
    },

    isValidEmail(email) {
      const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
      return re.test(email)
    },

    addProduct() {
      if (!this.newProduct.productName || this.newProduct.unitCost <= 0 || this.newProduct.quantity < 1) {
        Swal.fire('Error!', 'Please fill in valid product details.', 'error')
        return
      }
      const total = this.newProduct.quantity * this.newProduct.unitCost * (1 - this.newProduct.discount / 100)
      this.products.push({ ...this.newProduct, total })
      this.newProduct = { productName: '', unitCost: 0, quantity: 1, discount: 0 }
      Swal.fire('Success!', 'Product added successfully!', 'success')
    },

    calculateTotal(index) {
      const product = this.products[index]
      product.total = product.quantity * product.unitCost * (1 - product.discount / 100)
    },

    async saveInvoice() {
      if (this.saving) return   // 👈 prevent multiple clicks
      this.saving = true

      try {
        // ✅ validations
        if (!this.formData.invoiceNumber || !this.formData.clientName) {
          Swal.fire('Error!', 'Please fill in all required fields.', 'error')
          return
        }
        if (this.products.length === 0 || this.products.some(p => !p.productName)) {
          Swal.fire('Error!', 'Please add at least one valid product.', 'error')
          return
        }
        if (this.formData.clientEmail && !this.isValidEmail(this.formData.clientEmail)) {
          Swal.fire('Invalid Email!', 'Please enter a valid email address.', 'error')
          return
        }
        if (!this.isValidDate(this.formData.invoiceDate)) {
          Swal.fire('Invalid Date!', 'Please enter a valid invoice date (YYYY-MM-DD).', 'error')
          return
        }
        if (this.formData.dueDate && !this.isValidDate(this.formData.dueDate)) {
          Swal.fire('Invalid Date!', 'Please enter a valid due date (YYYY-MM-DD).', 'error')
          return
        }
        if (this.formData.dueDate) {
          const invoice = new Date(this.formData.invoiceDate)
          const due = new Date(this.formData.dueDate)
          if (due < invoice) {
            Swal.fire('Invalid Due Date!', 'Due date cannot be earlier than the invoice date.', 'error')
            return
          }
        }

        // ✅ save invoice
        await axios.post('http://localhost:8000/api/invoices', {
          invoice_number: this.formData.invoiceNumber,
          client_name: this.formData.clientName,
          client_email: this.formData.clientEmail,
          client_address: this.formData.clientAddress,
          payment_conditions: this.formData.paymentConditions,
          currency: this.formData.currency,
          invoice_date: this.formData.invoiceDate,
          due_date: this.formData.dueDate,
          status: this.formData.status || 'Pending',
          subtotal: this.subtotal,
          vat: this.vat,
          total: this.total,
          products: this.products,
          additional_info: this.formData.additionalInfo,
        })

        await Swal.fire('Success!', `Invoice ${this.formData.invoiceNumber} created successfully!`, 'success')
        this.$router.push('/invoices')
      } catch (error) {
        console.error(error)
        Swal.fire('Error!', 'Failed to save invoice.', 'error')
      } finally {
        this.saving = false   // 👈 re-enable button
      }
    },

    formatCurrency(value) {
      if (value == null || isNaN(value)) return '0.00'
      return Number(value).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      })
    }
  },
  mounted() {
    this.fetchInvoiceNumber() // ✅ auto-fetch when page loads
  }
}
</script>

<style scoped>

</style>
