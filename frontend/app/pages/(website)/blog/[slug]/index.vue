<script setup lang="ts">
import { useQuery } from "@tanstack/vue-query";
import { getBlogBySlug } from "~/api/BlogApi";
import { computed } from "vue";

const { params } = useRoute();
const slug = params.slug as string;

const { data, isLoading, error } = useQuery({
  queryKey: ["blogs", slug],
  queryFn: () => getBlogBySlug(slug),
  staleTime: 5 * 60 * 1000,
});

// ✅ FIXED: render HTML correctly
const formattedContent = computed(() => {
  if (!data.value?.content) return "";

  return data.value.content
    .split("\n")
    .map((line: string) => {
      const text = line.trim();
      if (!text) return "";

      // ១. ចំណងជើងលេខរៀង (១. ២. ៣.)
      if (/^[១-៩]\./.test(text)) {
        return `
          <h2 class="text-2xl font-bold text-school-dark mt-6 mb-2">
            ${text}
          </h2>
        `;
      }

      // ២. italic សម្រាប់ quote
      const italicText = text.replace(
        /"([^"]*)"/g,
        '<em class="khmer-italic">"$1"</em>',
      );

      // ៣. paragraph ធម្មតា
      return `<p>${italicText}</p>`;
    })
    .join("");
});

useSeoMeta({
  title: () =>
    data.value?.title
      ? `${data.value.title} | អនុវិទ្យាល័យហ៊ុនសែនរលួស`
      : "កំពុងទាញយក...",
  description: () => data.value?.content?.substring(0, 160),
  ogTitle: () => data.value?.title,
  ogImage: () =>
    data.value?.image?.image_url || "https://your-default-image.jpg",
});
</script>

<template>
  <section class="py-8 bg-white min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div v-if="isLoading" class="flex justify-center py-20">
        <p class="text-xl animate-pulse font-khmer">កំពុងទាញយកខ្លឹមសារ...</p>
      </div>

      <div v-else-if="error" class="text-center py-20">
        <p class="text-red-500 font-khmer">មិនអាចទាញយកទិន្នន័យបានទេ!</p>
      </div>

      <div v-else class="grid grid-cols-1 lg:grid-cols-4 gap-12">
        <article class="lg:col-span-3">
          <h1
            class="text-3xl md:text-4xl font-extrabold text-school-dark mb-6 leading-tight font-khmer"
          >
            {{ data?.title }}
          </h1>

          <div
            class="flex justify-between items-center border-y border-gray-200 py-4 mb-8"
          >
            <div class="flex items-center space-x-4">
              <img
                class="w-12 h-12 rounded-full object-cover border-2 border-school-blue"
                :src="
                  data?.teacher?.image?.image_url ||
                  'https://scontent.fpnh11-1.fna...'
                "
                :alt="data?.teacher?.name"
              />
              <div>
                <p class="font-semibold text-school-dark">
                  ដោយ {{ data?.teacher?.name }}
                </p>
                <p class="text-sm text-gray-500">
                  {{ data.teacher?.position }}
                </p>
              </div>
            </div>

            <div class="flex items-center space-x-3">
              <span class="text-gray-500 text-sm hidden sm:inline"
                >ចែករំលែក៖</span
              >
              <button class="share-btn">FB</button>
              <button class="share-btn">TG</button>
            </div>
          </div>

          <figure class="mb-8 rounded-2xl overflow-hidden shadow-xl">
            <img
              class="w-full h-auto object-cover max-h-[500px]"
              :src="data?.image?.image_url || 'https://sala.moeys.gov.kh/...'"
              :alt="data?.title"
            />
            <figcaption
              class="text-sm text-gray-500 text-center py-3 bg-gray-50 italic"
            >
              រូបភាព៖ បរិយាកាសសិក្សាតាមអ៊ីនធឺណិតប្រកបដោយផាសុកភាព
            </figcaption>
          </figure>

          <div
            class="khmer-content prose max-w-none text-lg leading-relaxed"
            v-html="formattedContent"
          ></div>

          <div class="mt-12 pt-6 border-t border-gray-100">
            <div class="flex flex-wrap gap-2">
              <span
                v-for="tag in data?.tag"
                :key="tag.id"
                class="px-4 py-1.5 bg-gray-100 text-school-blue text-sm rounded-full hover:bg-yellow-500 hover:text-white transition-all cursor-pointer"
              >
                #{{ tag.name }}
              </span>
            </div>
          </div>
        </article>

        <aside class="lg:col-span-1 space-y-8">
          <div class="sidebar-card border-l-4 border-school-gold">
            <h3 class="text-xl font-bold text-school-dark mb-4">
              អំពីអ្នកនិពន្ធ
            </h3>
            <img
              class="w-20 h-20 rounded-full mx-auto mb-4 border-2 border-gray-200"
              src="https://scontent.fpnh11-1.fna..."
            />
            <p class="font-bold">{{ data?.teacher?.name }}</p>
            <p class="text-sm text-gray-600 mb-4">បទពិសោធន៍បង្រៀន ៥ ឆ្នាំ</p>
            <NuxtLink
              to="/contact"
              class="text-school-blue font-medium hover:underline text-sm"
              >ទាក់ទងអ្នកនិពន្ធ</NuxtLink
            >
          </div>

          <div class="sidebar-card border-l-4 border-school-blue">
            <h3 class="text-xl font-bold text-school-dark mb-4">
              អត្ថបទពាក់ព័ន្ធ
            </h3>
            <div class="space-y-5">
              <div v-for="i in 2" :key="i" class="group cursor-pointer">
                <h4
                  class="text-gray-800 group-hover:text-school-gold font-medium leading-snug transition"
                >
                  តើគួររៀបចំកន្លែងសិក្សានៅផ្ទះយ៉ាងដូចម្តេច?
                </h4>
                <p class="text-xs text-gray-400 mt-2">៣ សប្តាហ៍មុន</p>
              </div>
            </div>
          </div>
        </aside>
      </div>
    </div>
  </section>
</template>

<style scoped>
.font-khmer {
  font-family: "Kantumruy Pro", "Siemreap", sans-serif;
}

.khmer-content {
  font-family: "Kantumruy Pro", sans-serif;
  color: #2d3748;
}

/* heading */
:deep(.khmer-content h2) {
  color: #1a365d;
  display: inline-block;
  padding-bottom: 4px;
}

/* paragraph */
:deep(.khmer-content p) {
  margin-bottom: 1rem;
}

/* italic quote */
:deep(.khmer-italic) {
  font-style: italic;
  background: #f7fafc;
  padding: 6px 10px;
  border-left: 4px solid #ecc94b;
  display: block;
  margin: 1rem 0;
}

/* sidebar */
.sidebar-card {
  background: #f9fafb;
  padding: 1.5rem;
  border-radius: 1rem;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}
</style>
