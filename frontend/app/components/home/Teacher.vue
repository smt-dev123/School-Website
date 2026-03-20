<script setup lang="ts">
import { useQuery } from "@tanstack/vue-query";
import { getTeacher } from "~/api/TeacherApi";

const { data, isLoading, error } = useQuery({
  queryKey: ["teachers"],
  queryFn: getTeacher,
  staleTime: 5 * 60 * 1000,
});
</script>

<template>
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <UiTitleHeaderContent title="គ្រូបង្រៀនតាមមុខវិជ្ជា" />

      <div
        class="grid grid-cols-1 gap-8 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4"
      >
        <div
          v-for="item in data"
          key="item.id"
          class="bg-gray-50 rounded-xl shadow-lg border-t-4 border-blue hover:shadow-2xl transition duration-300 text-center p-6"
        >
          <img
            class="w-24 h-24 rounded-full mx-auto mb-4 object-cover"
            :src="
              item?.image?.image_url ??
              'https://static.vecteezy.com/system/resources/thumbnails/002/534/006/small/social-media-chatting-online-blank-profile-picture-head-and-body-icon-people-standing-icon-grey-background-free-vector.jpg'
            "
            :alt="item.name"
          />
          <h3 class="text-xl font-bold text-dark mb-1">{{ item.name }}</h3>
          <p class="text-blue font-semibold mb-3">{{ item.position }}</p>
          <NuxtLink
            :to="`/profile/${item.id}`"
            class="text-gray-600 hover:text-gold text-sm"
            >មើលប្រវត្តិរូប</NuxtLink
          >
        </div>
      </div>
    </div>
  </section>
</template>
