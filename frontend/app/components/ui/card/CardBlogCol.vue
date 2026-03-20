<template>
  <article
    class="bg-gray-50 rounded-xl shadow-xl overflow-hidden border-t-4 border-gold md:flex md:h-80 hover:shadow-2xl transition duration-300"
  >
    <div class="md:w-1/2 h-48 md:h-full overflow-hidden">
      <img
        class="w-full h-full object-cover transition duration-500 hover:scale-105"
        src="https://sala.moeys.gov.kh/_next/image?url=https%3A%2F%2Fapi.weteka.org%2Fpublic%2Forgs%2F68107d80b6cd11f124fe8f3a%2Fimages%2F9c7d6ea8-ab0f-427a-9b23-1f144764893e.image%5B1%5D&w=1920&q=75"
        alt="Featured school event photo"
      />
    </div>
    <div class="md:w-1/2 p-6 flex flex-col justify-center">
      <p class="text-sm font-semibold text-gold uppercase mb-2">ព័ត៌មានសាលា</p>
      <h2 class="text-2xl font-bold text-dark mb-3">
        ពិធីប្រគល់សញ្ញាបត្រ និងរង្វាន់លើកទឹកចិត្តប្រចាំឆ្នាំ ២០២៥
      </h2>
      <p class="text-gray-600 mb-4 line-clamp-3">
        សូមអបអរសាទរដល់សិស្សានុសិស្សទាំងអស់
        ដែលបានបញ្ចប់ការសិក្សានៅថ្នាក់អនុវិទ្យាល័យដោយជោគជ័យ។
        ពិធីនេះត្រូវបានប្រារព្ធឡើងយ៉ាងអធិកអធមជាមួយនឹងការចូលរួមពីមាតាបិតា
        និងថ្នាក់ដឹកនាំ។
      </p>
      <NuxtLink
        to="/blog/1"
        class="text-blue hover:text-blue-700 font-medium flex items-center"
      >
        អានអត្ថបទពេញលេញ
        <svg
          class="w-4 h-4 ml-1"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"
          ></path>
        </svg>
      </NuxtLink>
    </div>
  </article>
</template>
