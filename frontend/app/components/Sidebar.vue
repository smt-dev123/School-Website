<script setup lang="ts">
import {
  ArrowDown,
  ArrowUp,
  DataAnalysis,
  Expand,
  Fold,
} from "@element-plus/icons-vue";
const collapsed = ref<boolean>(false);

const openDropdown = ref<string | null>(null);

const toggleDropdown = (key: string) => {
  openDropdown.value = openDropdown.value === key ? null : key;
};

const menuItems = [
  { key: "1", icon: DataAnalysis, label: "ផ្ទាំងគ្រប់គ្រង", url: "dashboard" },
  {
    key: "2",
    icon: DataAnalysis,
    label: "ទំព័រដើម",
    url: null,
    submenu: [
      { label: "ស្លាយ", url: "home/slide" },
      { label: "សិស្សអនុវត្តន៍ការងារ", url: "home/practice" },
      { label: "គ្រូបង្រៀន", url: "home/teacher" },
      { label: "ព័ត៌មាន និងព្រឹត្តិការណ៍ថ្មីៗ", url: "home/infomation" },
      { label: "ដៃគូសហការណ៍", url: "home/partner" },
    ],
  },
  { key: "3", icon: DataAnalysis, label: "កម្មវិធីសិក្សា", url: "curriculum" },
  { key: "4", icon: DataAnalysis, label: "លទ្ធផលប្រឡង", url: "exam" },
  { key: "5", icon: DataAnalysis, label: "ក្លឹបក្រៅម៉ោង", url: "club" },
  { key: "6", icon: DataAnalysis, label: "ប្លុកផុស", url: "blog" },
  { key: "7", icon: DataAnalysis, label: "អ្នកប្រើប្រាស់", url: "user" },
  { key: "8", icon: DataAnalysis, label: "ការកំណត់", url: "setting" },
];
</script>

<template>
  <aside
    :class="[
      'h-screen bg-white text-gray-900 transition-all duration-300 flex flex-col border-r border-gray-200',
      collapsed ? 'w-16' : 'w-64',
    ]"
  >
    <!-- Logo / Toggle -->
    <div
      class="h-16 flex items-center justify-between px-4 border-b border-gray-200"
    >
      <NuxtLink v-if="!collapsed" to="/admin/dashboard" class="block">
        <img
          class="w-10 h-auto"
          src="https://api.weteka.org/public/orgs/6603842b23d9386625ec762b/images/9b612c80-afff-4bb4-b4e7-330d65d5f9a3.png"
        />
      </NuxtLink>

      <button
        @click="collapsed = !collapsed"
        class="text-2xl text-gray-600 hover:text-black cursor-pointer"
      >
        <el-icon>
          <Expand v-if="collapsed" />
          <Fold v-else />
        </el-icon>
      </button>
    </div>

    <!-- Menu -->
    <nav class="font-khmer mt-4 flex-1 overflow-auto">
      <ul class="space-y-1 mx-2">
        <li v-for="menu in menuItems" :key="menu.key">
          <!-- Normal Link -->
          <NuxtLink
            v-if="!menu.submenu"
            :to="`/admin/${menu.url}`"
            class="flex items-center px-4 py-2 rounded hover:bg-[#e6f7ff]"
          >
            <el-icon class="text-xl">
              <component :is="menu.icon" />
            </el-icon>

            <span v-if="!collapsed" class="ml-3 line-clamp-1">
              {{ menu.label }}
            </span>
          </NuxtLink>

          <!-- Dropdown Toggle -->
          <div
            v-else
            @click="toggleDropdown(menu.key)"
            class="flex items-center px-4 py-2 rounded cursor-pointer hover:bg-[#e6f7ff]"
          >
            <el-icon class="text-xl">
              <component :is="menu.icon" />
            </el-icon>

            <span v-if="!collapsed" class="ml-3">{{ menu.label }}</span>

            <el-icon v-if="!collapsed" class="ml-auto">
              <ArrowDown v-if="openDropdown !== menu.key" />
              <ArrowUp v-else />
            </el-icon>
          </div>

          <!-- Dropdown Items -->
          <transition name="slide-fade">
            <ul
              v-if="openDropdown === menu.key && !collapsed"
              class="ml-10 mt-1 space-y-1"
            >
              <li v-for="sub in menu.submenu" :key="sub.url">
                <NuxtLink
                  :to="`/admin/${sub.url}`"
                  class="block px-3 py-2 text-sm rounded hover:bg-gray-100 line-clamp-1"
                >
                  {{ sub.label }}
                </NuxtLink>
              </li>
            </ul>
          </transition>
        </li>
      </ul>
    </nav>
  </aside>
</template>

<style scoped>
.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: all 0.25s ease;
}
/* .slide-fade-enter-from, */
/* .slide-fade-leave-to {
  opacity: 0;
  transform: translateY(-5px);
} */

.router-link-active {
  background-color: #e6f7ff !important;
  color: #1890ff !important;
}
.router-link-active .el-icon {
  color: #1890ff !important;
}
</style>
