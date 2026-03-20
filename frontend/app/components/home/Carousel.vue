<script setup>
import { useQuery } from "@tanstack/vue-query";
import { getSlide } from "~/api/SlideApi";

const { data, isLoading, error } = useQuery({
  queryKey: ["slides"],
  queryFn: getSlide,
  staleTime: 5 * 60 * 1000,
});

// Safe computed data
const slides = computed(() => data.value || []);
const row = computed(() => slides.value.length);

const title = "អនុវិទ្យាល័យហ៊ុនសែនរលួស";
const subtitle = "គុណភាពអប់រំ និងសីលធម៌ ជាមូលដ្ឋានគ្រឹះនៃភាពជោគជ័យ";

const current = ref(0);
let intervalId;

const startSlider = () => {
  if (intervalId) clearInterval(intervalId);

  intervalId = setInterval(() => {
    if (row.value > 0) {
      current.value = (current.value + 1) % row.value;
    }
  }, 8000);
};

// Start slider only when data is ready
watch(
  () => data.value,
  (newVal) => {
    if (newVal && newVal.length > 0) startSlider();
  },
);

onUnmounted(() => clearInterval(intervalId));
</script>

<template>
  <div class="relative w-full h-[590px] overflow-hidden">
    <!-- Background Slider -->
    <div
      v-for="(img, index) in data"
      :key="img.id"
      class="absolute inset-0 transition-opacity duration-1000"
      :class="current === index ? 'opacity-100' : 'opacity-0'"
    >
      <!-- Image -->
      <div
        class="w-full h-full bg-cover bg-center"
        :style="{ backgroundImage: `url(${img.image.image_url})` }"
      ></div>

      <!-- Dark overlay to make text more readable -->
      <div class="absolute inset-0 bg-black/30"></div>
    </div>

    <!-- Text overlay -->
    <div
      class="absolute inset-0 flex flex-col justify-center items-center text-white text-center px-6"
    >
      <h1 class="text-5xl font-bold drop-shadow-lg mb-4">{{ title }}</h1>
      <p class="text-lg drop-shadow">{{ subtitle }}</p>

      <div class="mt-6">
        <UiButton>
          <NuxtLink to="about"> អានបន្ថែម </NuxtLink>
        </UiButton>
      </div>
    </div>
  </div>
</template>
