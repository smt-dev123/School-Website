<script setup lang="ts">
import { useQuery } from "@tanstack/vue-query";
import { getBlog } from "~/api/BlogApi";

const { data, isLoading, error } = useQuery({
  queryKey: ["blogs"],
  queryFn: getBlog,
  staleTime: 5 * 60 * 1000,
});
</script>

<template>
  <UiTitleHeaderTitle
    title="ប្លុកសាលា"
    description="ព័ត៌មានថ្មីៗ អត្ថបទអប់រំ និងការបំផុសគំនិត"
  />

  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <div class="lg:col-span-2 space-y-12">
          <UiCardBlogCol />

          <h2 class="text-3xl font-bold text-dark border-b pb-2 mb-6">
            អត្ថបទថ្មីៗ
          </h2>

          <!-- Main Post -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <UiCardBlog
              v-for="item in data"
              :key="item.id"
              :image="item.image.image_url"
              :title="item.title"
              :slug="item.slug"
              :content="item.content"
              :tag="item.tag"
              :created_at="item.created_at"
            />
          </div>

          <div class="flex justify-center mt-10">
            <nav
              class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px"
              aria-label="Pagination"
            >
              <a
                href="#"
                class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"
              >
                មុន
              </a>
              <a
                href="#"
                class="bg-blue border-blue text-white relative inline-flex items-center px-4 py-2 border text-sm font-medium"
              >
                ១
              </a>
              <a
                href="#"
                class="bg-white border-gray-300 text-gray-700 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium"
              >
                ២
              </a>
              <a
                href="#"
                class="bg-white border-gray-300 text-gray-700 hover:bg-gray-50 relative inline-flex items-center px-4 py-2 border text-sm font-medium"
              >
                ៣
              </a>
              <a
                href="#"
                class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"
              >
                បន្ទាប់
              </a>
            </nav>
          </div>
        </div>

        <div class="space-y-10">
          <div
            class="bg-gray-50 p-6 rounded-xl shadow-md border-t-2 border-blue"
          >
            <h3 class="text-xl font-bold text-dark mb-4">ស្វែងរកក្នុងប្លុក</h3>
            <div class="flex">
              <input
                type="text"
                placeholder="វាយពាក្យគន្លឹះ..."
                class="w-full px-4 py-2 border border-gray-300 rounded-l-md focus:ring-gold focus:border-gold"
              />
              <button
                type="button"
                class="px-4 py-2 bg-gold text-white rounded-r-md hover:bg-yellow-600 transition duration-300"
              >
                <svg
                  class="w-5 h-5"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                  ></path>
                </svg>
              </button>
            </div>
          </div>

          <div
            class="bg-gray-50 p-6 rounded-xl shadow-md border-t-2 border-blue"
          >
            <h3 class="text-xl font-bold text-dark mb-4">ប្រភេទអត្ថបទ</h3>
            <ul class="space-y-2">
              <li>
                <a
                  href="#"
                  class="text-gray-600 hover:text-gold flex justify-between items-center"
                  ><span>ព័ត៌មានសាលា</span>
                  <span class="text-sm text-gray-400">(12)</span></a
                >
              </li>
              <li>
                <a
                  href="#"
                  class="text-gray-600 hover:text-gold flex justify-between items-center"
                  ><span>ការអប់រំ</span>
                  <span class="text-sm text-gray-400">(8)</span></a
                >
              </li>
              <li>
                <a
                  href="#"
                  class="text-gray-600 hover:text-gold flex justify-between items-center"
                  ><span>សិស្ស</span>
                  <span class="text-sm text-gray-400">(5)</span></a
                >
              </li>
              <li>
                <a
                  href="#"
                  class="text-gray-600 hover:text-gold flex justify-between items-center"
                  ><span>មាតាបិតា</span>
                  <span class="text-sm text-gray-400">(4)</span></a
                >
              </li>
              <li>
                <a
                  href="#"
                  class="text-gray-600 hover:text-gold flex justify-between items-center"
                  ><span>បច្ចេកវិទ្យា</span>
                  <span class="text-sm text-gray-400">(3)</span></a
                >
              </li>
            </ul>
          </div>

          <div
            class="bg-gray-50 p-6 rounded-xl shadow-md border-t-2 border-blue"
          >
            <h3 class="text-xl font-bold text-dark mb-4">អត្ថបទពេញនិយម</h3>
            <ul class="space-y-4">
              <li class="border-b border-gray-200 pb-4 last:border-b-0">
                <a
                  href="#"
                  class="text-gray-700 hover:text-gold font-medium block"
                  >១. គន្លឹះប្រឡងជាប់ថ្នាក់ទី ៩ ដោយជោគជ័យ</a
                >
                <p class="text-xs text-gray-500 mt-1">
                  ដោយ លោកគ្រូ ឃុន | ៣ សប្តាហ៍មុន
                </p>
              </li>
              <li class="border-b border-gray-200 pb-4 last:border-b-0">
                <a
                  href="#"
                  class="text-gray-700 hover:text-gold font-medium block"
                  >២. ភាពជោគជ័យនៃក្លឹបរ៉ូបូតថ្នាក់តំបន់</a
                >
                <p class="text-xs text-gray-500 mt-1">
                  ដោយ អ្នកគ្រូ សុភា | ១ ខែមុន
                </p>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
