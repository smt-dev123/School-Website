<script setup lang="ts">
import { useQuery } from "@tanstack/vue-query";
import { getPractice } from "~/api/PracticeApi";

const { data, isLoading, error } = useQuery({
  queryKey: ["practices"],
  queryFn: getPractice,
  staleTime: 5 * 60 * 1000,
});
</script>

<template>
  <section class="py-16 bg-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <UiTitleHeaderContent title="រូបភាពសិស្សអនុវត្តន៍ការងារ" />

      <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <UiCardBlog
          v-for="item in data"
          :key="item.id"
          :image="item.image.image"
          :title="item.title"
          :slug="item.slug"
          :content="item.content"
          :tag="item.tag"
          :created_at="item.created_at"
        />
      </div>
    </div>
  </section>
</template>
