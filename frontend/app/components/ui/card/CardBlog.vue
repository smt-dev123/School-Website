<script setup lang="ts">
const props = defineProps<{
  title: string;
  content?: string;
  tag?: any[];
  slug: string;
  image?: string;
  created_at: string;
}>();
</script>

<template>
  <article
    class="bg-white rounded-xl shadow-lg hover:shadow-xl transition duration-300 border border-gray-100"
  >
    <img
      class="h-48 w-full object-cover rounded-t-xl"
      :src="props.image"
      :alt="props.title"
    />
    <div class="p-5">
      <p class="text-xs font-semibold text-blue uppercase mb-1">
        <!-- <span v-for="tag in props.tag" :key="tag.id" class="mr-2">{{
          tag.name
        }}</span> -->
        {{ props.created_at }}
      </p>
      <h3 class="text-xl font-bold text-dark mb-2 line-clamp-2">
        {{ props.title }}
      </h3>
      <p class="text-gray-600 text-sm line-clamp-3">
        {{ props.content }}
      </p>
      <NuxtLink
        :to="`/blog/${props.slug}`"
        class="mt-3 inline-block text-blue hover:underline text-sm font-medium"
        >អានបន្ត</NuxtLink
      >
    </div>
  </article>
</template>
