<template>
  <div
    class="fixed inset-0 z-[99999] flex items-center justify-center px-4 py-6 sm:px-0"
    role="dialog"
    aria-modal="true"
  >
    <!-- Overlay -->
    <div
      class="fixed inset-0 bg-black/50 transition-opacity"
      aria-hidden="true"
      @click="$emit('close')"
    ></div>

    <!-- Modal content -->
    <div
      class="relative z-10 w-full max-w-lg mx-auto bg-white dark:bg-gray-900 rounded-xl shadow-lg overflow-hidden"
    >
      <!-- Header slot (optional) -->
      <div v-if="$slots.header" class="p-4 border-b border-gray-200 dark:border-gray-700">
        <slot name="header"></slot>
      </div>

      <!-- Body slot -->
      <div class="p-4">
        <slot name="body"></slot>
      </div>

      <!-- Footer slot -->
      <div
        v-if="$slots.footer"
        class="p-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3"
      >
        <slot name="footer"></slot>
      </div>
    </div>
  </div>
</template>

<script setup>
// no script needed
</script>
