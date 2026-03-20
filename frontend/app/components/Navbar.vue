<template>
  <header
    class="flex justify-between items-center bg-white px-4 min-h-16 shadow-sm border-b-gray-200"
  >
    <h2 class="font-khmer text-lg font-medium">
      Late afternoon, <b class="font-semibold text-gray-800">លុយ សុមាត្រា</b>
    </h2>
    <NuxtLink to="/" class="flex items-center text-gray-600 hover:text-black">
      <el-icon><SwitchButton /></el-icon>
    </NuxtLink>
  </header>
</template>

<script lang="ts" setup>
import { SwitchButton } from "@element-plus/icons-vue";
</script>
