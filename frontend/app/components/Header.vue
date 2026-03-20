<script setup lang="ts">
const isOpen = ref(false);

const menu = [
  { key: 1, title: "ទំព័រដើម", url: "/" },
  { key: 2, title: "កម្មវិធីសិក្សា", url: "/curriculum" },
  { key: 3, title: "លទ្ធផលប្រឡង", url: "/exam" },
  { key: 4, title: "ក្លឹបក្រៅម៉ោង", url: "/club" },
  { key: 5, title: "ប្លុក", url: "/blog" },
  { key: 6, title: "ទំនាក់ទំនង", url: "/contact" },
  { key: 7, title: "អំពីយើង", url: "/about" },
];
</script>

<template>
  <header class="sticky top-0 z-50 bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <!-- Logo / School Name -->
        <div class="shrink-0 flex items-center">
          <NuxtLink to="/" class="transition duration-200">
            <img
              src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSJk-iAXBT4QkYD8BeT5P_UoL5MWKKkHoCjDA&s"
              alt="Rolous Secondary School"
              class="w-auto h-12"
            />
          </NuxtLink>
        </div>

        <!-- Desktop Navigation -->
        <nav class="hidden md:flex items-center space-x-8">
          <NuxtLink
            v-for="item in menu"
            :key="item.key"
            :to="item.url"
            prefetch
            class="text-dark hover:text-blue font-medium transition duration-200"
            active-class="active"
          >
            {{ item.title }}
          </NuxtLink>
        </nav>

        <!-- Desktop Right Button -->
        <div class="hidden md:block">
          <!-- Dark Mode & Lang -->
          <a href="/admin/auth/login" target="_blank">
            <UiButton class="text-sm bg-blue">ចូលគណនី</UiButton>
          </a>
        </div>

        <!-- Mobile menu button -->
        <button
          @click="isOpen = !isOpen"
          class="md:hidden p-2 rounded-md text-dark hover:text-blue hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue"
          aria-label="Toggle menu"
        >
          <svg
            class="h-6 w-6"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              v-if="!isOpen"
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M4 6h16M4 12h16M4 18h16"
            />
            <path
              v-else
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M6 18L18 6M6 6l12 12"
            />
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile Menu Dropdown -->
    <transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="transform -translate-y-4 opacity-0"
      enter-to-class="transform translate-y-0 opacity-100"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="transform translate-y-0 opacity-100"
      leave-to-class="transform -translate-y-4 opacity-0"
    >
      <div
        v-show="isOpen"
        class="md:hidden absolute w-full bg-white border-t border-gray-200"
      >
        <div class="px-4 pt-2 pb-4 space-y-1">
          <NuxtLink
            v-for="item in menu"
            :key="item.key"
            :to="item.url"
            class="block px-4 py-3 rounded-lg text-base font-medium text-dark hover:bg-blue hover:text-white transition"
            active-class="active-mobile"
            @click="isOpen = false"
          >
            {{ item.title }}
          </NuxtLink>

          <!-- Mobile Login Button -->
          <a
            href="/admin/auth/login"
            target="_blank"
            class="mt-4 block w-full text-center px-6 py-3 text-sm font-semibold rounded-full bg-blue text-white shadow-lg hover:bg-blue-600 transition"
            @click="isOpen = false"
          >
            ចូលគណនី
          </a>
        </div>
      </div>
    </transition>
  </header>
</template>

<style scoped>
.active {
  color: #1a56db;
}
.active-mobile {
  color: #fff;
  background-color: #1a56db;
}
</style>
