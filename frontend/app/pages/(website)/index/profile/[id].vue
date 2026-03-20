<script setup lang="ts">
import { useQuery } from "@tanstack/vue-query";
import { getTeacherById } from "~/api/TeacherApi";

const route = useRoute();
const id = route.params.id;

const { data, isLoading, error } = useQuery({
  queryKey: ["teachers", id],
  queryFn: () => getTeacherById(String(id)),
  staleTime: 5 * 60 * 1000,
});
</script>

<template>
  <section class="py-10 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div
        class="bg-white rounded-xl shadow-2xl overflow-hidden lg:grid lg:grid-cols-3"
      >
        <div
          class="bg-dark p-8 text-white lg:sticky lg:top-0 lg:self-start lg:h-full"
        >
          <div class="text-center mb-6">
            <img
              class="w-40 h-40 object-cover rounded-full mx-auto mb-4 border-4 border-gold shadow-lg"
              :src="
                data?.image?.image_url ??
                'https://static.vecteezy.com/system/resources/thumbnails/002/534/006/small/social-media-chatting-online-blank-profile-picture-head-and-body-icon-people-standing-icon-grey-background-free-vector.jpg'
              "
              :alt="data?.name"
            />
            <h1 class="text-3xl font-extrabold mb-1">{{ data?.name }}</h1>
            <p class="text-gold text-xl font-medium">{{ data?.position }}</p>
          </div>

          <div class="space-y-4 pt-4 border-t border-gray-700/50">
            <h3 class="text-lg font-semibold mb-2">ព័ត៌មានទំនាក់ទំនង</h3>

            <p class="flex items-center space-x-3">
              <svg
                class="w-5 h-5 text-gold shrink-0"
                fill="currentColor"
                viewBox="0 0 20 20"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"
                ></path>
                <path
                  d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"
                ></path>
              </svg>
              <span class="text-gray-200">{{ data?.email }}</span>
            </p>

            <p class="flex items-center space-x-3">
              <svg
                class="w-5 h-5 text-gold shrink-0"
                fill="currentColor"
                viewBox="0 0 20 20"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74A1 1 0 0118 16.847V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"
                ></path>
              </svg>
              <span class="text-gray-200">{{ data?.phone }}</span>
            </p>

            <a
              :href="`mailto:${data?.email}`"
              target="_blank"
              class="inline-flex items-center px-4 py-2 mt-4 text-dark font-semibold rounded-full bg-gold hover:bg-yellow-600 transition duration-300 w-full justify-center"
            >
              ផ្ញើសារផ្ទាល់
            </a>
          </div>
        </div>

        <div class="lg:col-span-2 p-10 lg:p-12 space-y-10">
          <div>
            <h2 class="text-3xl font-bold text-blue mb-4 border-b pb-2">
              សេចក្តីផ្តើម
            </h2>
            <p class="text-gray-700 leading-relaxed mb-4">
              {{ data?.about }}
            </p>
          </div>

          <div>
            <h2 class="text-2xl font-bold text-dark mb-4 border-b pb-2">
              ការអប់រំ
            </h2>
            <ul class="space-y-3 text-gray-700">
              <li
                v-for="item in data?.education"
                :key="item?.id"
                class="p-3 bg-gray-50 rounded-lg border-l-4 border-blue"
              >
                <span class="font-semibold block">{{ item?.title }}</span>
                <span class="text-sm text-gray-600"
                  >{{ item?.university }} ({{ item?.graduation_year }})</span
                >
              </li>
            </ul>
          </div>

          <div>
            <h2 class="text-2xl font-bold text-dark mb-4 border-b pb-2">
              បទពិសោធន៍ការងារ
            </h2>
            <ul class="space-y-4 text-gray-700">
              <li
                v-for="item in data?.experience"
                :key="item?.id"
                class="border-b pb-4 last:border-b-0"
              >
                <span class="font-semibold block"
                  >{{ item?.position }} - អនុវិទ្យាល័យហ៊ុនសែនរលួស</span
                >
                <span class="text-sm text-blue">{{ item?.year }}</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
