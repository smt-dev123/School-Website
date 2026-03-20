<template>
  <button
    :type="type"
    :disabled="disabled"
    class="inline-block px-6 py-2 font-semibold rounded-full shadow-lg transition duration-300 transform hover:scale-105 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-yellow-300 disabled:opacity-50 disabled:cursor-not-allowed"
    :class="variantClasses"
    v-bind="$attrs"
  >
    <slot />
  </button>
</template>

<script setup lang="ts">
const props = defineProps<{
  variant?: "primary" | "secondary" | "outline" | "danger";
  type?: "button" | "submit" | "reset";
  disabled?: boolean;
}>();

const variantClasses = {
  primary: "bg-gold text-white hover:bg-yellow-600",
  secondary: "bg-gray-700 text-white hover:bg-gray-800",
  outline:
    "bg-transparent border-2 border-gold text-gold hover:bg-gold hover:text-white",
  danger: "bg-red-600 text-white hover:bg-red-700",
}[props.variant ?? "primary"];
</script>
