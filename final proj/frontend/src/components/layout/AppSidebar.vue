<template>
  <aside
    :class="[
      'fixed mt-16 flex flex-col lg:mt-0 top-0 px-5 left-0 bg-white dark:bg-gray-900 dark:border-gray-800 text-gray-900 h-screen transition-all duration-300 ease-in-out z-99999 border-r border-gray-200',
      {
        'lg:w-[290px]': isExpanded || isMobileOpen || isHovered,
        'lg:w-[90px]': !isExpanded && !isHovered,
        'translate-x-0 w-[290px]': isMobileOpen,
        '-translate-x-full': !isMobileOpen,
        'lg:translate-x-0': true,
      },
    ]"
    @mouseenter="!isExpanded && (isHovered = true)"
    @mouseleave="isHovered = false"
  >
    <!-- Logo -->
    <div
      :class="[
        'py-8 flex',
        !isExpanded && !isHovered ? 'lg:justify-center' : 'justify-start',
      ]"
    >
      <router-link to="/">
        <span
          v-if="isExpanded || isHovered || isMobileOpen"
          class="text-md font-bold text-gray-900 dark:text-gray-300"
        >
          Financial Management <br> System
        </span>
        <span v-else class="text-sm font-bold text-gray-900 dark:text-gray-300">
          FMS
        </span>
      </router-link>
    </div>

    <!-- Menu -->
    <div class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar">
      <nav class="mb-6">
        <div class="flex flex-col gap-4">
          <div v-for="(menuGroup, groupIndex) in visibleMenuGroups" :key="groupIndex">
            <!-- Group Title -->
            <h2
              :class="[
                'mb-4 text-xs uppercase flex leading-[20px] text-gray-400',
                !isExpanded && !isHovered ? 'lg:justify-center' : 'justify-start',
              ]"
            >
              <template v-if="isExpanded || isHovered || isMobileOpen">
                {{ menuGroup.title }}
              </template>
              <HorizontalDots v-else />
            </h2>

            <!-- Group Items -->
            <ul class="flex flex-col gap-4">
              <li v-for="(item, index) in menuGroup.items" :key="item.name">
                <!-- Submenu Parent -->
                <button
                  v-if="item.subItems"
                  type="button"
                  @click="toggleSubmenu(groupIndex, index)"
                  :class="[
                    'menu-item group w-full',
                    {
                      'menu-item-active': isSubmenuOpen(groupIndex, index),
                      'menu-item-inactive': !isSubmenuOpen(groupIndex, index),
                    },
                    !isExpanded && !isHovered ? 'lg:justify-center' : 'justify-start',
                  ]"
                >
                  <span
                    :class="[
                      isSubmenuOpen(groupIndex, index)
                        ? 'menu-item-icon-active'
                        : 'menu-item-icon-inactive',
                    ]"
                  >
                    <component :is="item.icon" />
                  </span>
                  <span
                    v-if="isExpanded || isHovered || isMobileOpen"
                    class="menu-item-text"
                  >
                    {{ item.name }}
                  </span>
                  <ChevronDownIcon
                    v-if="isExpanded || isHovered || isMobileOpen"
                    :class="['ml-auto w-5 h-5 transition-transform duration-200']"
                    :style="{
                      transform: isSubmenuOpen(groupIndex, index) ? 'rotate(180deg)' : 'rotate(0deg)',
                      color: isSubmenuOpen(groupIndex, index) ? 'var(--color-brand-500)' : 'inherit',
                    }"
                  />
                </button>

                <!-- Normal Item -->
                <router-link
                  v-else-if="item.path"
                  :to="item.path"
                  :class="[
                    'menu-item group',
                    {
                      'menu-item-active': isActive(item.path),
                      'menu-item-inactive': !isActive(item.path),
                    },
                  ]"
                >
                  <span
                    :class="[
                      isActive(item.path)
                        ? 'menu-item-icon-active'
                        : 'menu-item-icon-inactive',
                    ]"
                  >
                    <component :is="item.icon" />
                  </span>
                  <span
                    v-if="isExpanded || isHovered || isMobileOpen"
                    class="menu-item-text"
                  >
                    {{ item.name }}
                  </span>
                </router-link>

                <!-- Submenu Items -->
                <div
                  v-if="isSubmenuOpen(groupIndex, index) && (isExpanded || isHovered || isMobileOpen)"
                >
                  <ul class="mt-2 space-y-1 ml-9">
                    <li v-for="subItem in item.subItems" :key="subItem.name">
                      <router-link
                        :to="subItem.path"
                        @click="closeSubmenu"
                        :class="[
                          'menu-dropdown-item',
                          {
                            'menu-dropdown-item-active': isActive(subItem.path),
                            'menu-dropdown-item-inactive': !isActive(subItem.path),
                          },
                        ]"
                      >
                        {{ subItem.name }}
                        <span class="flex items-center gap-1 ml-auto">
                          <span
                            v-if="subItem.new"
                            :class="[
                              'menu-dropdown-badge',
                              {
                                'menu-dropdown-badge-active': isActive(subItem.path),
                                'menu-dropdown-badge-inactive': !isActive(subItem.path),
                              },
                            ]"
                          >
                            new
                          </span>
                          <span
                            v-if="subItem.pro"
                            :class="[
                              'menu-dropdown-badge',
                              {
                                'menu-dropdown-badge-active': isActive(subItem.path),
                                'menu-dropdown-badge-inactive': !isActive(subItem.path),
                              },
                            ]"
                          >
                            pro
                          </span>
                        </span>
                      </router-link>
                    </li>
                  </ul>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </nav>

      <SidebarWidget v-if="isExpanded || isHovered || isMobileOpen" />
    </div>
  </aside>
</template>



<script setup>
import { ref, computed, watch } from "vue";
import { useRoute } from "vue-router";
import { useAuthStore } from "@/stores/auth";

import {
  GridIcon,
  PageIcon,
  UserGroupIcon,
  ChevronDownIcon,
  HorizontalDots,
  TableIcon,
} from "../../icons";
import SidebarWidget from "./SidebarWidget.vue";
import MoneyIcon from "@/icons/MoneyIcon.vue";
import { useSidebar } from "@/composables/useSidebar";

const route = useRoute();
const { isExpanded, isMobileOpen, isHovered } = useSidebar();

// track which submenu is open
const openSubmenu = ref(null);

// get user role
const auth = useAuthStore();
const user = auth.user || JSON.parse(localStorage.getItem("user") || "null");
const role = user?.role || null;

// menu definition with role restrictions
const menuGroups = [
  {
    title: "Menu",
    items: [
      { icon: GridIcon, name: "Dashboard", path: "/dashboard", roles: ["admin", "staff", "user"] },
      {
        icon: MoneyIcon,
        name: "Accounts Payable & Receivable",
        subItems: [
          { name: "Account Payable", path: "/accounts-payable-receivable/account-payable" },
          { name: "Account Receivable", path: "/accounts-payable-receivable/account-receivable" },
        ],
        roles: ["admin", "staff"],
      },
      {
        icon: MoneyIcon,
        name: "Banking & Cash Management",
        subItems: [
          { name: "Bank Reconciliation", path: "/banking-cash-management/bank-reconciliation" },
          { name: "Cash Flow Monitoring", path: "/banking-cash-management/cash-flow-bank-accounts" },
          { name: "Transaction History", path: "/banking-cash-management/transaction-management" },
        ],
        roles: ["admin", "staff"],
      },
      { icon: PageIcon, name: "Invoices", path: "/invoices", roles: ["admin", "staff"] },


      
      { icon: TableIcon, name: "Budget Planning & Analysis", path: "/budgeting-expense-management", roles: ["admin", "staff"] },
      { icon: PageIcon, name: "Financial Reports", path: "/financial-reports", roles: ["admin", "staff"] },
      { icon: PageIcon, name: "Financial Reporting & Analytics", path: "/financial-reporting-analytics", roles: ["admin"] },
      { icon: UserGroupIcon, name: "Staff Control Center", path: "/staff-control-center", roles: ["admin"] },
    ],
  },
];

// filter items based on role
const visibleMenuGroups = computed(() => {
  return menuGroups.map((group) => ({
    ...group,
    items: group.items.filter((item) => !item.roles || item.roles.includes(role)),
  }));
});

// active route check (also highlights parent if child is active)
const isActive = (path) =>
  route.path === path || route.path.startsWith(path + "/");

// toggle submenu open/close
const toggleSubmenu = (groupIndex, itemIndex) => {
  const key = `${groupIndex}-${itemIndex}`;
  openSubmenu.value = openSubmenu.value === key ? null : key;
};

// check if submenu is open
const isSubmenuOpen = (groupIndex, itemIndex) => {
  const key = `${groupIndex}-${itemIndex}`;
  return openSubmenu.value === key;
};

// auto-open submenu if current route matches a child
watch(
  () => route.path,
  (newPath) => {
    visibleMenuGroups.value.forEach((group, gIndex) => {
      group.items.forEach((item, iIndex) => {
        if (item.subItems?.some((sub) => newPath.startsWith(sub.path))) {
          openSubmenu.value = `${gIndex}-${iIndex}`;
        }
      });
    });
  },
  { immediate: true }
);

// close submenu after clicking a child
const closeSubmenu = () => {
  openSubmenu.value = null;
};
</script>


