<template>
  <h2
    class="text-3xl font-extrabold text-dark mb-10 border-b-2 border-blue pb-2"
  >
    <slot name="title">{{ title }}</slot>
  </h2>
</template>

<script setup lang="ts">
const props = defineProps<{
  title: string;
}>();
</script>
