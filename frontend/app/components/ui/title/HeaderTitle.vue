<template>
  <div class="bg-blue py-10 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl font-extrabold mb-2">
        <slot name="title">{{ props.title }}</slot>
      </h1>
      <span class="text-lg font-semibold">
        <slot name="description">{{ props.description }}</slot>
      </span>
    </div>
  </div>
</template>

<script setup lang="ts">
const props = defineProps<{
  title: string;
  description?: string;
}>();
</script>
