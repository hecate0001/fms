<template>
  <div>
    <AdminLayout>
      <div class="grid grid-cols-12 gap-4 md:gap-6">
        <div class="col-span-12">
          <h1 class="text-2xl font-bold mb-4 dark:text-white">Project Accounting</h1>
          <p class="text-gray-600 dark:text-gray-400 mb-6">Allocate costs and revenues to specific projects for better tracking.</p>
        </div>

        <!-- Dashboard Summary -->
       
        <!-- Projects Overview -->
        <div class="col-span-12">
          <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
          <div class="flex justify-between items-center mb-4">
              <h3 class="text-lg font-semibold dark:text-white">Projects</h3>
              <div class="flex items-center gap-4">
                <Button size="sm" variant="primary" @click="isModalOpen = true" className="font-bold flex items-center gap-2">
                  <PlusIcon />
                  Add Project
                </Button>
                <Button size="sm" variant="primary" @click="generateReport" className="font-bold flex items-center gap-2">
                  <PieChartIcon class="w-4 h-4" />
                  Generate Financial Report
                </Button>
                <Button size="sm" variant="primary" @click="exportExcel" className="font-bold flex items-center gap-2">
                  <SendIcon class="w-4 h-4" />
                  Export to Excel
                </Button>
                <Button size="sm" variant="primary" @click="exportPDF" className="font-bold flex items-center gap-2">
                  <SendIcon class="w-4 h-4" />
                  Export to PDF
                </Button>
              </div>
            </div>
            <div class="mb-4">
              <input v-model="searchQuery" type="text" placeholder="Search projects..." class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
            </div>
            <ProjectTable :projects="filteredProjects" @delete="deleteProject" />
          </div>
        </div>

       <!-- Combined Allocation and Categories Summary -->
<div class="col-span-12 bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg">
  <h3 class="text-2xl font-bold mb-6 text-gray-800 dark:text-white text-center">Project Financial Summary</h3>

  <!-- Allocation Table -->
  <div class="overflow-x-auto">
    <table class="w-full border border-gray-300 dark:border-gray-700 rounded-lg overflow-hidden">
      <thead class="bg-gray-100 dark:bg-gray-700">
        <tr>
          <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Category</th>
          <th class="px-4 py-3 text-right text-sm font-semibold text-red-600">Cost</th>
          <th class="px-4 py-3 text-right text-sm font-semibold text-green-600">Revenue</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-sm">
        
        <!-- Project Allocations -->
        <tr v-for="project in projects" :key="project.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
          <td class="px-4 py-3 font-medium text-gray-800 dark:text-white">{{ project.name }}</td>
          <td class="px-4 py-3 text-right text-red-600 font-semibold">₱{{ project.actualExpenses.toLocaleString() }}</td>
          <td class="px-4 py-3 text-right text-green-600 font-semibold">₱{{ project.revenues.toLocaleString() }}</td>
        </tr>

        <!-- Section Divider -->
        <tr class="bg-gray-50 dark:bg-gray-700">
          <td colspan="3" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
            Cost Categories
          </td>
        </tr>
        <!-- Cost Categories -->
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
          <td class="px-4 py-3 text-gray-700 dark:text-white">Labor Costs</td>
          <td class="px-4 py-3 text-right text-red-600">₱{{ (projects.reduce((s,p)=>s+p.actualExpenses,0)*0.4).toLocaleString() }}</td>
          <td class="px-4 py-3"></td>
        </tr>
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
          <td class="px-4 py-3 text-gray-700 dark:text-white">Materials</td>
          <td class="px-4 py-3 text-right text-red-600">₱{{ (projects.reduce((s,p)=>s+p.actualExpenses,0)*0.3).toLocaleString() }}</td>
          <td class="px-4 py-3"></td>
        </tr>
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
          <td class="px-4 py-3 text-gray-700 dark:text-white">Overheads</td>
          <td class="px-4 py-3 text-right text-red-600">₱{{ (projects.reduce((s,p)=>s+p.actualExpenses,0)*0.2).toLocaleString() }}</td>
          <td class="px-4 py-3"></td>
        </tr>
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
          <td class="px-4 py-3 text-gray-700 dark:text-white">Subcontractor Costs</td>
          <td class="px-4 py-3 text-right text-red-600">₱{{ (projects.reduce((s,p)=>s+p.actualExpenses,0)*0.1).toLocaleString() }}</td>
          <td class="px-4 py-3"></td>
        </tr>

        <!-- Section Divider -->
        <tr class="bg-gray-50 dark:bg-gray-700">
          <td colspan="3" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
            Revenue Categories
          </td>
        </tr>
        <!-- Revenue Categories -->
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
          <td class="px-4 py-3 text-gray-700 dark:text-white">Client Billings</td>
          <td class="px-4 py-3"></td>
          <td class="px-4 py-3 text-right text-green-600">₱{{ (projects.reduce((s,p)=>s+p.revenues,0)*0.7).toLocaleString() }}</td>
        </tr>
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
          <td class="px-4 py-3 text-gray-700 dark:text-white">Milestone Payments</td>
          <td class="px-4 py-3"></td>
          <td class="px-4 py-3 text-right text-green-600">₱{{ (projects.reduce((s,p)=>s+p.revenues,0)*0.2).toLocaleString() }}</td>
        </tr>
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
          <td class="px-4 py-3 text-gray-700 dark:text-white">Other Income</td>
          <td class="px-4 py-3"></td>
          <td class="px-4 py-3 text-right text-green-600">₱{{ (projects.reduce((s,p)=>s+p.revenues,0)*0.1).toLocaleString() }}</td>
        </tr>

        <!-- Totals -->
        <tr class="bg-gray-100 dark:bg-gray-800 font-bold">
          <td class="px-4 py-3 text-gray-800 dark:text-white">Total</td>
          <td class="px-4 py-3 text-right text-red-600">
            ₱{{ projects.reduce((s,p)=>s+p.actualExpenses,0).toLocaleString() }}
          </td>
          <td class="px-4 py-3 text-right text-green-600">
            ₱{{ projects.reduce((s,p)=>s+p.revenues,0).toLocaleString() }}
          </td>
        </tr>
        <tr class="bg-gray-200 dark:bg-gray-900 font-bold">
          <td class="px-4 py-3 text-gray-900 dark:text-white">Net Income</td>
          <td colspan="2" class="px-4 py-3 text-right"
              :class="projects.reduce((s,p)=>s+p.revenues,0) - projects.reduce((s,p)=>s+p.actualExpenses,0) >= 0 ? 'text-green-600' : 'text-red-600'">
            ₱{{ (projects.reduce((s,p)=>s+p.revenues,0) - projects.reduce((s,p)=>s+p.actualExpenses,0)).toLocaleString() }}
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>


<!-- Reports & Insights -->
<div class="col-span-12">
  <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg">
    <h3 class="text-2xl font-bold mb-6 text-gray-800 dark:text-white text-center">Reports & Insights</h3>

    <!-- Table style layout -->
    <div class="overflow-x-auto">
      <table class="w-full border border-gray-300 dark:border-gray-700 rounded-lg overflow-hidden">
        <thead class="bg-gray-100 dark:bg-gray-700">
          <tr>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Metric</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Details</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-sm">
          
          <!-- Profitability -->
          <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
            <td class="px-6 py-6 font-medium text-gray-800 dark:text-white">Profitability by Project</td>
            <td class="px-6 py-6 space-y-4">
              <div v-for="project in projects" :key="project.id" class="flex justify-between">
                <span class="dark:text-white">{{ project.name }}</span>
                <span :class="(project.revenues - project.actualExpenses) >= 0 ? 'text-green-600 font-semibold' : 'text-red-600 font-semibold'">
                  ₱{{ (project.revenues - project.actualExpenses).toLocaleString() }}
                </span>
              </div>
            </td>
          </tr>

          <!-- Expense Breakdown -->
          <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
            <td class="px-6 py-6 font-medium text-gray-800 dark:text-white">Expense Breakdown</td>
            <td class="px-6 py-6 space-y-2">
              <p class="text-gray-700 dark:text-gray-300">Total Expenses: 
                <span class="font-semibold text-red-600">₱{{ projects.reduce((s, p) => s + p.actualExpenses, 0).toLocaleString() }}</span>
              </p>
              <p class="text-gray-700 dark:text-gray-300">Average per Project: 
                <span class="font-semibold text-gray-800 dark:text-white">₱{{ (projects.reduce((s, p) => s + p.actualExpenses, 0) / projects.length).toLocaleString() }}</span>
              </p>
            </td>
          </tr>

          <!-- Budget Utilization -->
          <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
            <td class="px-6 py-6 font-medium text-gray-800 dark:text-white">Budget Utilization</td>
            <td class="px-6 py-6 space-y-6">
              <div v-for="project in projects" :key="project.id">
                <div class="flex justify-between text-sm mb-1">
                  <span class="dark:text-white">{{ project.name }}</span>
                  <span :class="(project.actualExpenses / project.budget) <= 1 ? 'text-green-600 font-semibold' : 'text-red-600 font-semibold'">
                    {{ ((project.actualExpenses / project.budget) * 100).toFixed(1) }}%
                  </span>
                </div>
                <div class="w-full bg-gray-200 dark:bg-gray-600 rounded h-3">
                  <div 
                    class="h-3 rounded" 
                    :class="(project.actualExpenses / project.budget) <= 1 ? 'bg-green-500' : 'bg-red-500'" 
                    :style="{ width: Math.min((project.actualExpenses / project.budget) * 100, 100) + '%' }">
                  </div>
                </div>
              </div>
            </td>
          </tr>

        </tbody>
      </table>
    </div>
  </div>
</div>


      </div>
    </AdminLayout>

    <!-- Add Project Modal -->
    <Modal v-if="isModalOpen" @close="isModalOpen = false" fullScreenBackdrop="true" placement="center"
      :visible="isModalOpen">
      <template #body>
        <div class="h-full flex flex-col p-6 overflow-y-auto">
          <div class="flex items-center justify-between mb-6">
            <div class="flex items-center">
              <BoxIcon class="w-6 h-6 text-brand-500 mr-3" />
              <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Add Project</h2>
            </div>
            <button @click="isModalOpen = false"
              class="text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>
          <p class="text-gray-600 dark:text-gray-400 mb-6">
            Create a new project to allocate costs and revenues.
          </p>
          <form @submit.prevent="addProject" class="space-y-6 flex-1">
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold mb-2 dark:text-white">Project Name</label>
                <input v-model="projectName" type="text" placeholder="Project name" required
                  class="block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:placeholder-gray-400" />
              </div>
              <div>
                <label class="block text-sm font-semibold mb-2 dark:text-white">Project Code/ID</label>
                <input v-model="projectCode" type="text" placeholder="PA-001" required
                  class="block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:placeholder-gray-400" />
              </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold mb-2 dark:text-white">Start Date</label>
                <input v-model="projectStartDate" type="date" required
                  class="block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
              </div>
              <div>
                <label class="block text-sm font-semibold mb-2 dark:text-white">End Date</label>
                <input v-model="projectEndDate" type="date" required
                  class="block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
              </div>
            </div>
            <div>
              <label class="block text-sm font-semibold mb-2 dark:text-white">Status</label>
              <select v-model="projectStatus"
                class="block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                <option value="Active">Active</option>
                <option value="Pending">Pending</option>
                <option value="Completed">Completed</option>
              </select>
            </div>
            <div class="grid grid-cols-3 gap-4">
              <div>
                <label class="block text-sm font-semibold mb-2 dark:text-white">Budget</label>
                <input v-model="projectBudget" type="number" placeholder="0.00" required
                  class="block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:placeholder-gray-400" />
              </div>
              <div>
                <label class="block text-sm font-semibold mb-2 dark:text-white">Actual Expenses</label>
                <input v-model="projectActualExpenses" type="number" placeholder="0.00" required
                  class="block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:placeholder-gray-400" />
              </div>
              <div>
                <label class="block text-sm font-semibold mb-2 dark:text-white">Revenues</label>
                <input v-model="projectRevenues" type="number" placeholder="0.00" required
                  class="block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:placeholder-gray-400" />
              </div>
            </div>
            <div class="flex w-full justify-center space-x-3 pt-4 mt-auto">
              <button type="button" @click="isModalOpen = false"
                class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-bold">
                Cancel
              </button>
              <button type="submit" :disabled="!projectName || !projectCode"
                class="px-6 py-3 bg-brand-500 text-white rounded-lg hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors duration-200 flex items-center gap-2">
                <PlusIcon class="w-4 h-4" />
                Add Project
              </button>
            </div>
          </form>
        </div>
      </template>
    </Modal>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ProjectTable from '@/components/tables/basic-tables/ProjectTable.vue'
import PlusIcon from '@/icons/PlusIcon.vue'
import Modal from '@/components/ui/Modal.vue'
import Button from '@/components/ui/Button.vue'
import BoxIcon from '@/icons/BoxIcon.vue'
import PieChartIcon from '@/icons/PieChartIcon.vue'
import SendIcon from '@/icons/SendIcon.vue'
import Swal from 'sweetalert2'

const projects = ref([
  {
    id: 1,
    name: 'Project Alpha',
    code: 'PA-001',
    startDate: '2024-01-01',
    endDate: '2024-06-30',
    status: 'Active',
    budget: 50000,
    actualExpenses: 35000,
    revenues: 60000,
  },
  {
    id: 2,
    name: 'Project Beta',
    code: 'PB-002',
    startDate: '2024-02-15',
    endDate: '2024-08-15',
    status: 'Pending',
    budget: 30000,
    actualExpenses: 10000,
    revenues: 15000,
  },
])

const searchQuery = ref('')
const filteredProjects = computed(() => projects.value.filter(p => p.name.toLowerCase().includes(searchQuery.value.toLowerCase()) || p.code.toLowerCase().includes(searchQuery.value.toLowerCase())))

const totalProjects = computed(() => projects.value.length)
const totalBudget = computed(() => projects.value.reduce((sum, p) => sum + p.budget, 0))
const totalExpenses = computed(() => projects.value.reduce((sum, p) => sum + p.actualExpenses, 0))
const totalRevenues = computed(() => projects.value.reduce((sum, p) => sum + p.revenues, 0))
const netProfit = computed(() => totalRevenues.value - totalExpenses.value)

const isModalOpen = ref(false)
const projectName = ref('')
const projectCode = ref('')
const projectStartDate = ref('')
const projectEndDate = ref('')
const projectStatus = ref('Active')
const projectBudget = ref('')
const projectActualExpenses = ref('')
const projectRevenues = ref('')

// Add project (mock)
const addProject = () => {
  const newProject = {
    id: projects.value.length + 1,
    name: projectName.value,
    code: projectCode.value,
    startDate: projectStartDate.value,
    endDate: projectEndDate.value,
    status: projectStatus.value,
    budget: Number(projectBudget.value),
    actualExpenses: Number(projectActualExpenses.value),
    revenues: Number(projectRevenues.value),
  }
  projects.value.push(newProject)
  Swal.fire('Success!', 'Project added successfully!', 'success')
  projectName.value = ''
  projectCode.value = ''
  projectStartDate.value = ''
  projectEndDate.value = ''
  projectStatus.value = 'Active'
  projectBudget.value = ''
  projectActualExpenses.value = ''
  projectRevenues.value = ''
  isModalOpen.value = false
}

// Delete project (mock)
const deleteProject = (id) => {
  Swal.fire({
    title: 'Are you sure?',
    text: "This will permanently remove the project.",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, delete it!'
  }).then((result) => {
    if (result.isConfirmed) {
      projects.value = projects.value.filter(p => p.id !== id)
      Swal.fire('Deleted!', 'Project has been deleted.', 'success')
    }
  })
}

onMounted(() => {
  // No fetch needed for mock data
})

// Mock action functions
const generateReport = () => {
  Swal.fire({
    title: 'Generate Financial Report',
    text: 'Are you sure you want to generate the financial report?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Yes, generate',
    cancelButtonText: 'Cancel'
  }).then((result) => {
    if (result.isConfirmed) {
      Swal.fire('Report Generated!', 'Financial report has been generated successfully.', 'success')
    }
  })
}

const exportExcel = () => {
  Swal.fire({
    title: 'Export to Excel',
    text: 'Are you sure you want to export the data to Excel?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Yes, export',
    cancelButtonText: 'Cancel'
  }).then((result) => {
    if (result.isConfirmed) {
      Swal.fire('Export Started!', 'Data is being exported to Excel format.', 'info')
    }
  })
}

const exportPDF = () => {
  Swal.fire({
    title: 'Export to PDF',
    text: 'Are you sure you want to export the data to PDF?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Yes, export',
    cancelButtonText: 'Cancel'
  }).then((result) => {
    if (result.isConfirmed) {
      Swal.fire('Export Started!', 'Data is being exported to PDF format.', 'info')
    }
  })
}
</script>
