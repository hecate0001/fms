import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  scrollBehavior(to, from, savedPosition) {
    return savedPosition || { left: 0, top: 0 }
  },
  routes: [
    { path: '/', redirect: '/signin' },

    // Guest routes
    {
      path: '/signin',
      name: 'Signin',
      component: () => import('../views/Auth/Signin.vue'),
      meta: { title: 'Signin', requiresVisitor: true },
    },

    // Authenticated routes
    {
      path: '/dashboard',
      name: 'Dashboard', 
      component: () => import('../views/Dashboard.vue'),
      meta: { title: 'Dashboard', requiresAuth: true, roles: ['admin', 'staff'] },
    },
    {
      path: '/calendar',
      name: 'Calendar',
      component: () => import('../views/Others/Calendar.vue'),
      meta: { title: 'Calendar', requiresAuth: true, roles: ['admin', 'staff'] },
    },
    {
      path: '/profile',
      name: 'Profile',
      component: () => import('../views/Others/UserProfile.vue'),
      meta: { title: 'Profile', requiresAuth: true, roles: ['admin', 'staff', 'user'] },
    },

    // Forms / Tables
    {
      path: '/form-elements',
      name: 'Form Elements',
      component: () => import('../views/Forms/FormElements.vue'),
      meta: { title: 'Form Elements', requiresAuth: true, roles: ['admin'] },
    },
    {
      path: '/basic-tables',
      name: 'Basic Tables',
      component: () => import('../views/Tables/BasicTables.vue'),
      meta: { title: 'Basic Tables', requiresAuth: true, roles: ['admin'] },
    },

    // Charts
    {
      path: '/line-chart',
      name: 'Line Chart',
      component: () => import('../views/Chart/LineChart/LineChart.vue'),
      meta: { title: 'Line Chart', requiresAuth: true, roles: ['admin', 'staff'] },
    },
    {
      path: '/bar-chart',
      name: 'Bar Chart',
      component: () => import('../views/Chart/BarChart/BarChart.vue'),
      meta: { title: 'Bar Chart', requiresAuth: true, roles: ['admin', 'staff'] },
    },

    // Invoices
    {
      path: '/invoices',
      name: 'Invoices',
      component: () => import('../views/Invoices.vue'),
      meta: { title: 'Invoices', requiresAuth: true, roles: ['admin', 'staff'] },
    },
    {
      path: '/invoices/create',
      name: 'Create Invoice',
      component: () => import('../views/CreateInvoice.vue'),
      meta: { title: 'Create Invoice', requiresAuth: true, roles: ['admin'] },
    },



    // Staff
    {
      path: '/staff-control-center',
      name: 'Staff Control Center',
      component: () => import('../views/StaffControlCenter.vue'),
      meta: { title: 'Staff Control Center', requiresAuth: true, roles: ['admin'] },
    },
    {
      path: '/create-staff',
      name: 'CreateStaff',
      component: () => import('../views/CreateStaff.vue'),
      meta: { title: 'Create Staff', requiresAuth: true, roles: ['admin'] },
    },

    // ✅ Accounts Payable & Receivable (parent + children)
    {
      path: '/accounts-payable-receivable',
      name: 'Accounts Payable & Receivable',
      // This parent can be a simple wrapper or redirect
      meta: { title: 'Accounts Payable & Receivable', requiresAuth: true, roles: ['admin', 'staff'] },
      children: [
        {
          path: 'account-payable',
          name: 'Accounts Payable',
          component: () => import('../views/AccountPayable.vue'),
          meta: { title: 'Accounts Payable', requiresAuth: true, roles: ['admin', 'staff'] },
        },
        {
          path: 'account-receivable',
          name: 'Accounts Receivable',
          component: () => import('../views/AccountReceivable.vue'),
          meta: { title: 'Accounts Receivable', requiresAuth: true, roles: ['admin', 'staff'] },
        },
      ],
    },



    // ✅ Budgeting & Expense Management
    {
      path: '/budgeting-expense-management',
      name: 'Budgeting & Expense Management',
      component: () => import('../views/BudgetingExpenseManagement.vue'),
      meta: { title: 'Budgeting & Expense Management', requiresAuth: true, roles: ['admin', 'staff'] },
    },

    // ✅ Banking & Cash Management
    {
      path: '/banking-cash-management',
      name: 'Banking Cash Management',
      component: () => import('../views/BankingCashManagement.vue'),
      meta: { title: 'Banking Cash Management', requiresAuth: true, roles: ['admin', 'staff'] },
    },
    {
      path: '/banking-cash-management/bank-reconciliation',
      name: 'Bank Reconciliation',
      component: () => import('../views/BankReconciliation.vue'),
      meta: { title: 'Bank Reconciliation', requiresAuth: true, roles: ['admin', 'staff'] },
    },
    {
      path: '/banking-cash-management/cash-flow-bank-accounts',
      name: 'Cash Flow & Bank Accounts',
      component: () => import('../views/CashFlowAndBankAccounts.vue'),
      meta: { title: 'Cash Flow & Bank Accounts', requiresAuth: true, roles: ['admin', 'staff'] },
    },
    {
      path: '/banking-cash-management/transaction-management',
      name: 'Transaction Management',
      component: () => import('../views/TransactionManagement.vue'),
      meta: { title: 'Transaction Management', requiresAuth: true, roles: ['admin', 'staff'] },
    },

    // ✅ Financial Reports
    {
      path: '/financial-reports',
      name: 'Financial Reports',
      component: () => import('../views/FinancialReports.vue'),
      meta: { title: 'Financial Reports', requiresAuth: true, roles: ['admin', 'staff'] },
    },
    {
      path: '/financial-reporting-analytics',
      name: 'Financial Reporting & Analytics',
      component: () => import('../views/FinancialReportingAnalytics.vue'),
      meta: { title: 'Financial Reporting & Analytics', requiresAuth: true, roles: ['admin'] },
    },

    // UI Elements
    {
      path: '/alerts',
      name: 'Alerts',
      component: () => import('../views/UiElements/Alerts.vue'),
      meta: { title: 'Alerts', requiresAuth: true, roles: ['admin', 'staff'] },
    },
    {
      path: '/avatars',
      name: 'Avatars',
      component: () => import('../views/UiElements/Avatars.vue'),
      meta: { title: 'Avatars', requiresAuth: true, roles: ['admin', 'staff'] },
    },
    {
      path: '/badge',
      name: 'Badge',
      component: () => import('../views/UiElements/Badges.vue'),
      meta: { title: 'Badge', requiresAuth: true, roles: ['admin', 'staff'] },
    },
    {
      path: '/buttons',
      name: 'Buttons',
      component: () => import('../views/UiElements/Buttons.vue'),
      meta: { title: 'Buttons', requiresAuth: true, roles: ['admin', 'staff'] },
    },
    {
      path: '/images',
      name: 'Images',
      component: () => import('../views/UiElements/Images.vue'),
      meta: { title: 'Images', requiresAuth: true, roles: ['admin', 'staff'] },
    },
        {
      path: '/videos',
      name: 'Videos',
      component: () => import('../views/UiElements/Videos.vue'),
      meta: { title: 'Videos', requiresAuth: true, roles: ['admin', 'staff'] },
    },
    {
      path: '/blank',
      name: 'Blank',
      component: () => import('../views/Pages/BlankPage.vue'),
      meta: { title: 'Blank', requiresAuth: true, roles: ['admin', 'staff'] },
    },

    // Error page
    {
      path: '/error-404',
      name: '404 Error',
      component: () => import('../views/Errors/FourZeroFour.vue'),
      meta: { title: '404 Error' },
    },

    // Catch-all
    { path: '/:pathMatch(.*)*', redirect: '/error-404' },
  ],
})

// Global navigation guard
router.beforeEach((to, from, next) => {
  const auth = useAuthStore()

  // set document title
  if (to.meta.title) {
    document.title = `Vue.js ${to.meta.title} | Financial System - Vue.js Tailwind CSS Dashboard Template`
  }

  const token = auth.token || localStorage.getItem('token')
  const user = auth.user || JSON.parse(localStorage.getItem('user') || 'null')

  // 🚨 Block access to auth-required routes if not logged in
  if (to.meta.requiresAuth && !token) {
    return next('/signin')
  }

  // 🚨 Block access to guest-only routes if already logged in
  if (to.meta.requiresVisitor && token) {
    return next('/dashboard')
  }

  // 🚨 Role-based access
  if (to.meta.roles) {
    if (!user || !user.role || !to.meta.roles.includes(user.role)) {
      return next('/error-404')
    }
  }

  // ✅ Allow navigation
  next()
})

export default router
