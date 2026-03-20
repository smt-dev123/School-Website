<template>
  <UiTitleHeaderTitle
    title="ទំនាក់ទំនង"
    description="យើងរីករាយនឹងស្វាគមន៍រាល់សំណួររបស់អ្នក"
  />

  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <div
          class="lg:col-span-2 p-8 bg-gray-50 rounded-xl shadow-lg border-t-4 border-gold"
        >
          <h2 class="text-3xl font-bold text-dark mb-6">
            ផ្ញើសារមកកាន់ការិយាល័យរដ្ឋបាល
          </h2>

          <form action="#" method="POST" class="space-y-6">
            <div>
              <label
                for="name"
                class="block text-sm font-medium text-gray-700 mb-1"
                >ឈ្មោះពេញ</label
              >
              <input
                type="text"
                name="name"
                id="name"
                required
                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue focus:border-blue"
              />
            </div>

            <div>
              <label
                for="email"
                class="block text-sm font-medium text-gray-700 mb-1"
                >អ៊ីមែល (Email)</label
              >
              <input
                type="email"
                name="email"
                id="email"
                required
                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue focus:border-blue"
              />
            </div>

            <div>
              <label
                for="subject"
                class="block text-sm font-medium text-gray-700 mb-1"
                >ប្រធានបទ</label
              >
              <select
                id="subject"
                name="subject"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue focus:border-blue bg-white"
              >
                <option>សាកសួរព័ត៌មានទូទៅ</option>
                <option>ការចុះឈ្មោះចូលរៀន</option>
                <option>បញ្ហាជាមួយសិស្ស</option>
                <option>សំណួរអំពីការងារ</option>
              </select>
            </div>

            <div>
              <label
                for="message"
                class="block text-sm font-medium text-gray-700 mb-1"
                >សារ/សំណួរ</label
              >
              <textarea
                id="message"
                name="message"
                rows="4"
                required
                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue focus:border-blue"
              ></textarea>
            </div>

            <div>
              <button
                type="submit"
                class="w-full inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-base font-semibold rounded-full text-white bg-blue hover:bg-blue-700 transition duration-300"
              >
                ផ្ញើសារទំនាក់ទំនង
              </button>
            </div>
          </form>
        </div>

        <div class="space-y-8">
          <div class="p-6 bg-blue text-white rounded-xl shadow-lg">
            <h3 class="text-2xl font-bold mb-4">ព័ត៌មានលម្អិត</h3>

            <div class="space-y-3">
              <p class="flex items-center">
                <svg
                  class="w-5 h-5 mr-3 text-gold"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path
                    d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74A1 1 0 0118 16.847V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"
                  ></path>
                </svg>
                <span class="font-semibold">ទូរស័ព្ទ:</span> (555) 123-4567
              </p>
              <p class="flex items-center">
                <svg
                  class="w-5 h-5 mr-3 text-gold"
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
                <span class="font-semibold">អ៊ីមែល:</span> info@rolous.edu
              </p>
              <p class="flex items-start">
                <svg
                  class="w-5 h-5 mt-1 mr-3 text-gold flex-shrink-0"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path
                    fill-rule="evenodd"
                    d="M5.05 4.05a7 7 0 1110.9 0L17 5.845a9 9 0 10-14 0L5.05 4.05zM10 12a2 2 0 100-4 2 2 0 000 4z"
                    clip-rule="evenodd"
                  ></path>
                </svg>
                <span class="font-semibold">ទីតាំង:</span> ១២៣ ផ្លូវសាលារៀន,
                ក្រុងគំរូ, ខេត្តគំរូ ១២៣៤៥
              </p>
            </div>
          </div>

          <div
            class="p-6 bg-gray-100 rounded-xl shadow-lg border-l-4 border-gold"
          >
            <h3 class="text-xl font-bold text-dark mb-4">
              ម៉ោងធ្វើការការិយាល័យ
            </h3>
            <ul class="space-y-2 text-gray-700">
              <li class="flex justify-between">
                <span class="font-semibold">ថ្ងៃច័ន្ទ - សុក្រ:</span>
                <span>៧:៣០ ព្រឹក - ៤:៣០ ល្ងាច</span>
              </li>
              <li class="flex justify-between">
                <span class="font-semibold">ថ្ងៃសៅរ៍:</span> <span>បិទ</span>
              </li>
              <li class="flex justify-between">
                <span class="font-semibold">ថ្ងៃអាទិត្យ:</span> <span>បិទ</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <h2 class="text-3xl font-bold text-dark mb-6 text-center">
        ស្វែងរកទីតាំងរបស់យើង
      </h2>
      <div
        class="h-96 w-full rounded-xl shadow-2xl border-4 border-gray-200 overflow-hidden"
      >
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3912.9232449244923!2d103.99252233001246!3d13.323139664507394!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x311023454804560f%3A0x256358d88f76616a!2sRolous%20Secondary%20School!5e0!3m2!1sen!2skh!4v1765422735729!5m2!1sen!2skh"
          width="100%"
          height="500px"
          style="border: 0"
          allowfullscreen="true"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
        ></iframe>
      </div>
      <p class="text-center mt-4 text-gray-500">ចុចលើផែនទីដើម្បីមើលទិសដៅ</p>
    </div>
  </section>
</template>
