<template>
  <div class="max-w-full overflow-x-auto custom-scrollbar">
    <div id="pieChart" class="-ml-5 min-w-[400px] xl:min-w-full pl-2">
      <vue-apex-charts
        type="pie"
        :options="chartOptions"
        :series="series"
        height="300"
      />
    </div>
  </div>
</template>

<script setup>
import { ref, watch, defineProps } from 'vue'
import VueApexCharts from 'vue3-apexcharts'

const props = defineProps({
  expenses: { type: Array, default: () => [] }
})

function groupByCategory(records) {
  const categories = {}
  records.forEach(r => {
    const cat = r.category || 'Other'
    categories[cat] = (categories[cat] || 0) + Number(r.amount)
  })
  return categories
}

const series = ref([])
const chartOptions = ref({
  colors: ['#dc2626', '#2563eb', '#16a34a', '#ca8a04', '#9333ea'],
  chart: {
    fontFamily: 'Outfit, sans-serif',
    type: 'pie',
  },
  labels: [],
  legend: {
    position: 'bottom',
    fontFamily: 'Outfit',
  },
  tooltip: {
    y: {
      formatter: val => `₱${val.toLocaleString()}`
    }
  },
})

watch(() => props.expenses, (newVal) => {
  const grouped = groupByCategory(newVal)
  series.value = Object.values(grouped)
  chartOptions.value.labels = Object.keys(grouped)
}, { deep: true, immediate: true })
</script>
