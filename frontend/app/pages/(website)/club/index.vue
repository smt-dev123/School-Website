<template>
  <UiTitleHeaderTitle
    title="ក្លឹបក្រៅម៉ោង"
    description="ពង្រីកចំណេះដឹង និងចំណង់ចំណូលចិត្តរបស់អ្នក"
  />

  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <h2 class="text-3xl font-extrabold text-school-dark mb-4">
        ចូលរួមជាមួយសហគមន៍សាលារបស់យើង
      </h2>
      <p class="text-lg text-gray-700 max-w-3xl mx-auto mb-8">
        ក្លឹបក្រៅម៉ោងរបស់យើងផ្តល់ឱកាសឱ្យសិស្សបានស្វែងយល់ពីចំណាប់អារម្មណ៍ថ្មីៗ
        អភិវឌ្ឍជំនាញភាពជាអ្នកដឹកនាំ និងបង្កើតមិត្តភក្តិ។
        ការចុះឈ្មោះបើកសម្រាប់ត្រីមាសបន្ទាប់!
      </p>

      <UiButton> ចុះឈ្មោះចូលក្លឹបថ្ងៃនេះ </UiButton>
    </div>
  </section>

  <section class="py-16 bg-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <UiTitleHeaderContent
        title="១. ក្លឹបសិក្សា និង វិទ្យាសាស្ត្រ (Academic & STEM)"
      />

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <UiCardText v-for="(item, index) in 3" :key="index" />
      </div>
    </div>
  </section>

  <section class="py-16 bg-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <UiTitleHeaderContent
        title="២. ក្លឹបកីឡា និង សុខភាព (Sports & Wellness)"
      />

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <UiCardText v-for="(item, index) in 3" :key="index" />
      </div>
    </div>
  </section>
</template>
