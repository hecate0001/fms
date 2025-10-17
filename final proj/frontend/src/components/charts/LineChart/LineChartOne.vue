<template>
  <div class="max-w-full overflow-x-auto custom-scrollbar">
    <div id="chartThree" class="-ml-4 min-w-[1000px] xl:min-w-full pl-2">
      <VueApexCharts type="area" height="310" :options="chartOptions" :series="series" />
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import VueApexCharts from 'vue3-apexcharts'

// Accepts the cashflow array: [{ month: "YYYY-MM", income: 123, expense: 45 }, ...]
const props = defineProps<{
  data: Array<{ month: string, income: number, expense: number }>
}>()

// Prepare month labels (Jan, Feb, ...) from the data
const monthLabels = computed(() => {
  // If you want to show only months present in data:
  // return props.data.map(item => item.month)
  // If you want to always show Jan-Dec:
  return ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']
})

// Map data to monthly values (fill 0 if missing)
function getMonthlySeries(key: 'income' | 'expense') {
  const monthMap = Object.fromEntries(props.data.map(item => [item.month, item[key] || 0]))
  // If your backend returns months as "YYYY-MM", extract the month number
  return monthLabels.value.map((label, idx) => {
    // Find the month in data (assumes current year)
    const monthNum = (idx + 1).toString().padStart(2, '0')
    const year = new Date().getFullYear()
    const keyStr = `${year}-${monthNum}`
    return monthMap[keyStr] || 0
  })
}

const series = computed(() => [
  {
    name: 'Income',
    data: getMonthlySeries('income'),
  },
  {
    name: 'Expense',
    data: getMonthlySeries('expense'),
  },
])

const chartOptions = computed(() => ({
  legend: {
    show: true,
    position: 'top',
    horizontalAlign: 'left',
  },
  colors: ['#10B981', '#EF4444'],
  chart: {
    fontFamily: 'Outfit, sans-serif',
    type: 'area',
    toolbar: { show: false },
  },
  fill: {
    gradient: {
      enabled: true,
      opacityFrom: 0.55,
      opacityTo: 0,
    },
  },
  stroke: {
    curve: 'straight',
    width: [2, 2],
  },
  markers: { size: 0 },
  labels: { show: false, position: 'top' },
  grid: {
    xaxis: { lines: { show: false } },
    yaxis: { lines: { show: true } },
  },
  dataLabels: { enabled: false },
  tooltip: {
    y: {
      formatter: (val: number) => '₱' + val.toLocaleString(),
    },
  },
  xaxis: {
    type: 'category',
    categories: monthLabels.value,
    axisBorder: { show: false },
    axisTicks: { show: false },
    tooltip: { enabled: false },
  },
  yaxis: {
    title: { style: { fontSize: '0px' } },
    labels: {
      formatter: (val: number) => '₱' + val.toLocaleString(),
    },
  },
}))
</script>

<style scoped>
.area-chart {
  width: 100%;
}
</style>
