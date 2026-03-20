<script setup lang="ts">
import type { NuxtError } from "#app";

const props = defineProps<{ error: NuxtError }>();
const status = props.error.statusCode;

const title =
  status === 404
    ? "សូមអភ័យទោស! រកមិនឃើញទំព័រនេះទេ"
    : "សូមអភ័យទោស! មានបញ្ហាម៉ាស៊ីនមេ";

const description =
  status === 404
    ? "តំណភ្ជាប់ដែលអ្នកបានបញ្ចូលអាចខុស ឬទំព័រនេះត្រូវបានលុបចេញពីគេហទំព័រ។ សូមប្រើជម្រើសខាងក្រោមដើម្បីបន្តការរុករក។"
    : "គេហទំព័រកំពុងធ្វើបច្ចុប្បន្នភាព។ សូមប្រើជម្រើសខាងក្រោមដើម្បីបន្តការរុករក។";
</script>

<template>
  <main
    class="font-sans antialiased bg-gray-50 flex items-center justify-center min-h-screen"
  >
    <div
      class="max-w-xl mx-auto px-4 py-12 text-center bg-white rounded-xl shadow-2xl border-t-8 border-gold"
    >
      <h1 class="text-9xl font-extrabold text-blue/20 select-none">
        {{ error.statusCode }}
      </h1>

      <h2 class="text-4xl font-extrabold text-dark mb-4">
        {{ title }}
      </h2>

      <p class="text-lg text-gray-700 mb-8">
        {{ description }}
      </p>

      <div class="flex flex-col sm:flex-row justify-center gap-4">
        <NuxtLink
          to="/admin/dashboard"
          class="inline-flex items-center px-8 py-3 text-lg font-semibold rounded-full bg-blue text-white shadow-lg hover:bg-blue-700 transition duration-300 transform hover:scale-105"
        >
          <svg
            class="w-5 h-5 mr-2"
            fill="currentColor"
            viewBox="0 0 20 20"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"
            ></path>
          </svg>
          ត្រឡប់ទៅទំព័រដើម
        </NuxtLink>

        <NuxtLink
          to="/contact"
          class="inline-flex items-center px-8 py-3 text-lg font-semibold rounded-full border-2 border-gold text-dark hover:bg-gold hover:text-white transition duration-300 transform hover:scale-105"
        >
          <svg
            class="w-5 h-5 mr-2"
            fill="currentColor"
            viewBox="0 0 20 20"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              fill-rule="evenodd"
              d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
              clip-rule="evenodd"
            ></path>
          </svg>
          ទាក់ទងយើងខ្ញុំ
        </NuxtLink>
      </div>

      <p class="text-sm text-gray-400 mt-6">
        ប្រសិនបើអ្នកគិតថាវាជាកំហុស សូមរាយការណ៍មកកាន់ផ្នែក IT។
      </p>
    </div>
  </main>
</template>
