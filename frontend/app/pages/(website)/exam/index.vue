<template>
  <UiTitleHeaderTitle
    title="លទ្ធផលប្រឡង"
    description="ការវាយតម្លៃ និងសមិទ្ធផលសិក្សាប្រចាំឆ្នាំ"
  />

  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <h2 class="text-3xl font-extrabold text-dark text-center mb-10">
        សមិទ្ធផលរួមថ្នាក់ទី ៩ (ឆ្នាំសិក្សា ២០២៤-២០២៥)
      </h2>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
        <div class="p-8 bg-blue rounded-xl shadow-xl text-white">
          <p class="text-5xl font-extrabold mb-1">៩២%</p>
          <p class="text-xl font-semibold">អត្រាជាប់សញ្ញាបត្រ</p>
          <p class="text-sm opacity-80">មធ្យមសិក្សាបឋមភូមិ</p>
        </div>

        <div class="p-8 bg-gold rounded-xl shadow-xl text-dark">
          <p class="text-5xl font-extrabold mb-1">១៨.៥</p>
          <p class="text-xl font-semibold">ពិន្ទុខ្ពស់បំផុត</p>
          <p class="text-sm opacity-90">ពី ២០.០០</p>
        </div>

        <div class="p-8 bg-dark rounded-xl shadow-xl text-white">
          <p class="text-5xl font-extrabold mb-1">១៥</p>
          <p class="text-xl font-semibold">សិស្សពូកែចំណាត់ថ្នាក់</p>
          <p class="text-sm opacity-80">ទទួលបានអាហារូបករណ៍</p>
        </div>
      </div>

      <p class="text-center text-gray-600 mt-8 italic">
        លទ្ធផលទាំងនេះឆ្លុះបញ្ចាំងពីការខិតខំប្រឹងប្រែងរបស់សិស្ស លោកគ្រូ អ្នកគ្រូ
        និងការគាំទ្រពីមាតាបិតា។
      </p>
    </div>
  </section>

  <section class="py-16 bg-gray-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      <h2 class="text-3xl font-extrabold text-dark text-center mb-4">
        ស្វែងរកលទ្ធផលផ្ទាល់ខ្លួន
      </h2>
      <p class="text-lg text-gray-700 text-center mb-8">
        សូមបញ្ចូលលេខសម្គាល់សិស្ស និងឆ្នាំសិក្សាដើម្បីមើលពិន្ទុលម្អិតរបស់អ្នក។
      </p>

      <div class="bg-white p-8 rounded-xl shadow-2xl border-t-4 border-blue">
        <form action="#" method="POST" class="space-y-6">
          <div>
            <label
              for="student_id"
              class="block text-sm font-medium text-gray-700 mb-1"
              >លេខសម្គាល់សិស្ស (Student ID)</label
            >
            <input
              type="text"
              name="student_id"
              id="student_id"
              required
              placeholder="ឧទាហរណ៍៖ HSR07-2025"
              class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-gold focus:border-gold"
            />
          </div>

          <div>
            <label
              for="year"
              class="block text-sm font-medium text-gray-700 mb-1"
              >ជ្រើសរើសឆ្នាំសិក្សា</label
            >
            <select
              id="year"
              name="year"
              required
              class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-gold focus:border-gold bg-white"
            >
              <option value="2024-2025">២០២៤ - ២០២៥ (ថ្មីបំផុត)</option>
              <option value="2023-2024">២០២៣ - ២០២៤</option>
              <option value="2022-2023">២០២២ - ២០២៣</option>
            </select>
          </div>

          <div>
            <button
              type="submit"
              class="w-full inline-flex justify-center py-3 px-6 border border-transparent shadow-md text-base font-semibold rounded-full text-white bg-blue hover:bg-blue-700 transition duration-300 mt-4"
            >
              ស្វែងរកលទ្ធផល
            </button>
          </div>
        </form>

        <p class="text-xs text-red-500 mt-4 text-center">
          **ចំណាំ:** លទ្ធផលផ្លូវការអាចមានសុពលភាពត្រឹមតែ ១៨០ ថ្ងៃប៉ុណ្ណោះ។
          សូមទាក់ទងសាលាសម្រាប់ការបញ្ជាក់បន្ថែម។
        </p>
      </div>
    </div>
  </section>

  <section class="py-12 bg-blue/10">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <h3 class="text-2xl font-bold text-dark mb-4">
        តារាងប្រឡង និង គោលការណ៍ណែនាំ
      </h3>
      <p class="text-gray-700 mb-6">
        ទាញយកឯកសារណែនាំសម្រាប់តារាងប្រឡងថ្នាក់ទី ៩ បន្ទាប់ និងគោលការណ៍វាយតម្លៃ។
      </p>
      <a
        href="#"
        class="inline-flex items-center px-8 py-3 text-lg font-semibold rounded-full bg-gold text-white shadow-xl hover:bg-yellow-600 transition duration-300"
      >
        <svg
          class="w-5 h-5 mr-2"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"
          ></path>
        </svg>
        ទាញយកឯកសារ (PDF)
      </a>
    </div>
  </section>
</template>
