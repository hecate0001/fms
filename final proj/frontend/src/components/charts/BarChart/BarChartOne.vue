<template>
  <div class="max-w-full overflow-x-auto custom-scrollbar">
    <div id="chartOne" class="-ml-5 min-w-[650px] xl:min-w-full pl-2">
      <VueApexCharts type="bar" height="300" :options="chartOptions" :series="series" />
    </div>
  </div>
</template>

<script setup>
import { ref, watch, defineProps } from 'vue'
import VueApexCharts from 'vue3-apexcharts'

// Props from Dashboard.vue
const props = defineProps({
  incomes: { type: Array, default: () => [] },
  expenses: { type: Array, default: () => [] }
})

// =======================
// Helper: group records by month
// Supports both {date: 'YYYY-MM-DD'} and {month: 'YYYY-MM'}
// =======================
function groupByMonth(records) {
  const monthly = Array(12).fill(0)

  records.forEach(r => {
    let monthIndex = -1

    if (r.date) {
      // Case 1: full date string
      monthIndex = new Date(r.date).getMonth()
    } else if (r.month) {
      // Case 2: aggregated month string
      const [year, month] = r.month.split('-')
      monthIndex = parseInt(month, 10) - 1
    }

    if (monthIndex >= 0 && monthIndex < 12) {
      monthly[monthIndex] += Number(r.amount)
    }
  })

  return monthly
}

// =======================
// Chart State
// =======================
const series = ref([
  { name: 'Income', data: [] },
  { name: 'Expenses', data: [] }
])

const chartOptions = ref({
  colors: ['#10b981', '#dc2626'],
  chart: {
    fontFamily: 'Poppins, sans-serif',
    type: 'bar',
    toolbar: { show: false },
  },
  plotOptions: {
    bar: {
      horizontal: false,
      columnWidth: '39%',
      borderRadius: 5,
      borderRadiusApplication: 'end',
    },
  },
  dataLabels: { enabled: false },
  stroke: { show: true, width: 2, colors: ['transparent'] },
  xaxis: {
    categories: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
    axisBorder: { show: false },
    axisTicks: { show: false },
  },
  legend: {
    show: true,
    position: 'top',
    horizontalAlign: 'left',
    fontFamily: 'Poppins',
    markers: {
      width: 12,
      height: 12,
      radius: 6,
    },
  },
  yaxis: { title: false },
  grid: { yaxis: { lines: { show: true } } },
  fill: { opacity: 1 },
  tooltip: {
    y: { formatter: val => `₱${val.toLocaleString()}` }
  },
})

// =======================
// Reactivity
// =======================
watch(
  () => [props.incomes, props.expenses],
  () => {
    series.value[0].data = groupByMonth(props.incomes)
    series.value[1].data = groupByMonth(props.expenses)
  },
  { deep: true, immediate: true }
)
</script>

<style>
.apexcharts-legend-text {
  font-weight: 600 !important;
}
.apexcharts-legend-marker {
  border-radius: 50% !important;
}
</style>
