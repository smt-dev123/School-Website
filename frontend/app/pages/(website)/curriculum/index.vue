<template>
  <UiTitleHeaderTitle
    title="កម្មវិធីសិក្សា"
    description="រចនាសម្ព័ន្ធអប់រំ និងមុខវិជ្ជាស្នូល"
  />

  <!-- Overview Section -->
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <h2
        class="text-3xl md:text-4xl font-extrabold text-school-dark text-center mb-10"
      >
        ទិដ្ឋភាពទូទៅនៃកម្មវិធីអនុវិទ្យាល័យ
      </h2>
      <p
        class="text-lg text-gray-700 max-w-4xl mx-auto text-center mb-12 leading-relaxed"
      >
        កម្មវិធីអនុវិទ្យាល័យរបស់យើង (ថ្នាក់ទី ៧ ដល់ ទី ៩)
        ផ្តោតលើការអភិវឌ្ឍជំនាញមូលដ្ឋាន និងជំរុញការគិតបែបត្រិះរិះពិចារណា
        ដែលរៀបចំសិស្សសម្រាប់កម្រិតវិទ្យាល័យ។
      </p>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Card 1 -->
        <div
          class="text-center p-8 border-2 border-school-blue rounded-2xl shadow-lg bg-school-blue/5 hover:shadow-xl transition"
        >
          <svg
            class="w-12 h-12 text-school-blue mx-auto mb-4"
            fill="currentColor"
            viewBox="0 0 20 20"
          >
            <path
              d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"
            ></path>
          </svg>
          <h3 class="text-2xl font-bold text-school-dark mb-3">
            ការអភិវឌ្ឍមូលដ្ឋាន
          </h3>
          <p class="text-gray-600">
            ពង្រឹងជំនាញាជាមូលដ្ឋានក្នុងមុខវិជ្ជា គណិតវិទ្យា ភាសាខ្មែរ
            និងវិទ្យាសាស្ត្រ។
          </p>
        </div>

        <!-- Card 2 -->
        <div
          class="text-center p-8 border-2 border-school-blue rounded-2xl shadow-lg bg-school-blue/5 hover:shadow-xl transition"
        >
          <svg
            class="w-12 h-12 text-school-blue mx-auto mb-4"
            fill="currentColor"
            viewBox="0 0 20 20"
          >
            <path
              d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM6 14a1 1 0 00-1 1v1a1 1 0 102 0v-1a1 1 0 00-1-1zM10 14a1 1 0 00-1 1v1a1 1 0 102 0v-1a1 1 0 00-1-1zM14 14a1 1 0 00-1 1v1a1 1 0 102 0v-1a1 1 0 00-1-1z"
            ></path>
          </svg>
          <h3 class="text-2xl font-bold text-school-dark mb-3">ភាសាបរទេស</h3>
          <p class="text-gray-600">
            ផ្តល់ការបង្រៀនភាសាអង់គ្លេសប្រចាំថ្ងៃ និងភាសាបារាំង/ចិនជាជម្រើស។
          </p>
        </div>

        <!-- Card 3 -->
        <div
          class="text-center p-8 border-2 border-school-blue rounded-2xl shadow-lg bg-school-blue/5 hover:shadow-xl transition"
        >
          <svg
            class="w-12 h-12 text-school-blue mx-auto mb-4"
            fill="currentColor"
            viewBox="0 0 20 20"
          >
            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
            <path
              fill-rule="evenodd"
              d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z"
              clip-rule="evenodd"
            ></path>
          </svg>
          <h3 class="text-2xl font-bold text-school-dark mb-3">បច្ចេកវិទ្យា</h3>
          <p class="text-gray-600">
            សមាហរណកម្មជំនាញបច្ចេកវិទ្យាព័ត៌មានវិទ្យា
            និងការអប់រំឌីជីថលជាកាតព្វកិច្ច។
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Tabs Section -->
  <section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <h2
        class="text-3xl md:text-4xl font-extrabold text-school-dark text-center mb-12"
      >
        មុខវិជ្ជាតាមកម្រិតថ្នាក់
      </h2>
    </div>
  </section>

  <UiTab />

  <!-- Download Section -->
  <section class="py-16 bg-school-blue/10">
    <div class="max-w-4xl mx-auto px-6 text-center">
      <h3 class="text-3xl font-bold text-school-dark mb-6">
        ឯកសារកម្មវិធីសិក្សាពេញលេញ
      </h3>
      <p class="text-lg text-gray-700 mb-8 max-w-2xl mx-auto">
        ទាញយកឯកសារលម្អិតរបស់យើង ដែលរៀបរាប់អំពីគោលបំណងកម្មវិធីសិក្សា
        និងលទ្ធផលរំពឹងទុករបស់សិស្សគ្រប់កម្រិត។
      </p>
      <UiButton class="bg-blue">
        <svg
          class="w-6 h-6 mr-3"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"
          ></path>
        </svg>
        ទាញយក PDF (2025-2026)
      </UiButton>
    </div>
  </section>
</template>
