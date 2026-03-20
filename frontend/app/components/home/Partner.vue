<script setup>
import { useQuery } from "@tanstack/vue-query";
import { getPartner } from "~/api/PartnerApi";

const logoContainer = ref(null);

const scrollLogos = (distance) => {
  if (logoContainer.value) {
    logoContainer.value.scrollLeft += distance;
  }
};

const { data, isLoading, error } = useQuery({
  queryKey: ["partners"],
  queryFn: getPartner,
  staleTime: 5 * 60 * 1000,
});
</script>

<template>
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <UiTitleHeaderContent title="ដៃគូសហការណ៍" />

      <div class="relative group">
        <!-- Scroll Container -->
        <div ref="logoContainer" class="scroll-container flex space-x-6 pb-4">
          <div
            v-for="partner in data"
            :key="partner.id"
            class="flex-shrink-0 w-48 p-4 border border-gray-200 rounded-xl shadow-md hover:shadow-lg transition duration-300 bg-white cursor-pointer"
          >
            <a :href="partner.url" target="_blank" class="block text-center">
              <img
                :src="partner.image.image_url"
                :alt="partner.name"
                class="h-20 w-auto mx-auto object-contain"
              />
              <p class="mt-3 text-sm font-medium text-gray-600">
                {{ partner.name }}
              </p>
            </a>
          </div>
        </div>

        <!-- Left Button -->
        <button
          @click="scrollLogos(-300)"
          class="absolute left-0 top-1/2 -mt-8 transform -translate-x-1/2 bg-white p-3 rounded-full shadow-lg border hover:bg-gray-100 transition duration-300 hidden md:block opacity-0 group-hover:opacity-100"
        >
          <svg
            class="w-6 h-6 text-school-blue"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M15 19l-7-7 7-7"
            />
          </svg>
        </button>

        <!-- Right Button -->
        <button
          @click="scrollLogos(300)"
          class="absolute right-0 top-1/2 -mt-8 transform translate-x-1/2 bg-white p-3 rounded-full shadow-lg border hover:bg-gray-100 transition duration-300 hidden md:block opacity-0 group-hover:opacity-100"
        >
          <svg
            class="w-6 h-6 text-school-blue"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 5l7 7-7 7"
            />
          </svg>
        </button>
      </div>
    </div>
  </section>
</template>

<style scoped>
.scroll-container {
  overflow-x: scroll;
  overflow-y: hidden;
  white-space: nowrap;
  -webkit-overflow-scrolling: touch;
  scroll-behavior: smooth;
}

/* Hide scrollbar */
.scroll-container::-webkit-scrollbar {
  display: none;
}
.scroll-container {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
