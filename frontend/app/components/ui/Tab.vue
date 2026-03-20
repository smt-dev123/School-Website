<script setup>
const curriculumData = [
  {
    id: 1,
    key: "grade7",
    label: "ថ្នាក់ទី ៧",
    title: "កម្មវិធីសិក្សា៖ ថ្នាក់ទី ៧",
    subtitle: "ឆ្នាំដំបូងនៃកម្រិតមធ្យមសិក្សាបឋមភូមិ",
    core_subjects: {
      heading: "មុខវិជ្ជាស្នូល (Core Subjects)",
      list: [
        "ភាសាខ្មែរ (៤ ម៉ោង/សប្តាហ៍)",
        "គណិតវិទ្យា (៥ ម៉ោង/សប្តាហ៍)",
        "រូបវិទ្យា និង គីមីវិទ្យា (២ ម៉ោង/សប្តាហ៍)",
        "ភាសាអង់គ្លេស (៥ ម៉ោង/សប្តាហ៍)",
        "ប្រវត្តិវិទ្យា និង ភូមិវិទ្យា",
      ],
    },
    additional_subjects: {
      heading: "មុខវិជ្ជាបន្ថែម និង ជំនាញ",
      list: [
        "អប់រំកាយ និង កីឡា",
        "សីលធម៌ ពលរដ្ឋវិទ្យា",
        "ព័ត៌មានវិទ្យា (IT) - កម្រិតមូលដ្ឋាន",
        "កសិកម្ម (មុខវិជ្ជាអនុវត្តន៍)",
      ],
    },
  },
  {
    id: 2,
    key: "grade8",
    label: "ថ្នាក់ទី ៨",
    title: "កម្មវិធីសិក្សា៖ ថ្នាក់ទី ៨",
    subtitle: "ពង្រឹងមូលដ្ឋានគ្រឹះវិទ្យាសាស្ត្រ",
    core_subjects: {
      heading: "មុខវិជ្ជាស្នូល (Core Subjects)",
      list: [
        "ភាសាខ្មែរ (៤ ម៉ោង/សប្តាហ៍)",
        "គណិតវិទ្យា (៥ ម៉ោង/សប្តាហ៍)",
        "រូបវិទ្យា គីមីវិទ្យា និង ជីវវិទ្យា (៣ ម៉ោង/សប្តាហ៍)",
        "ភាសាអង់គ្លេស (៥ ម៉ោង/សប្តាហ៍)",
        "ប្រវត្តិវិទ្យា និង ភូមិវិទ្យា",
      ],
    },
    additional_subjects: {
      heading: "មុខវិជ្ជាបន្ថែម និង ជំនាញ",
      list: [
        "សិល្បៈ និង គំនូរ",
        "ព័ត៌មានវិទ្យា (IT) - កម្រិតបន្ត",
        "មុខវិជ្ជា វិជ្ជាជីវៈ (Professional Studies)",
        "ការអប់រំសុខភាព",
      ],
    },
  },
  {
    id: 3,
    key: "grade9",
    label: "ថ្នាក់ទី ៩",
    title: "កម្មវិធីសិក្សា៖ ថ្នាក់ទី ៩",
    subtitle: "ផ្តោតលើការត្រៀមប្រឡងសញ្ញាបត្រមធ្យមសិក្សាបឋមភូមិ",
    core_subjects: {
      heading: "មុខវិជ្ជាស្នូល (Exam Focus)",
      list: [
        "ភាសាខ្មែរ និង អក្សរសាស្ត្រ",
        "គណិតវិទ្យា (ការដោះស្រាយលំហាត់កម្រិតខ្ពស់)",
        "វិទ្យាសាស្ត្រ (រូបវិទ្យា គីមីវិទ្យា ជីវវិទ្យា)",
        "ភាសាអង់គ្លេស (ត្រៀមប្រឡង)",
        "ប្រវត្តិវិទ្យា និង ភូមិវិទ្យា",
      ],
    },
    additional_subjects: {
      heading: "មុខវិជ្ជាត្រៀមប្រឡង និង បន្ថែម",
      list: [
        "វគ្គសិក្សាបន្ថែម (Tutorials) សម្រាប់មុខវិជ្ជាសំខាន់ៗ",
        "ការធ្វើតេស្តសាកល្បងប្រចាំខែ",
        "សីលធម៌ ពលរដ្ឋវិទ្យា",
        "ការប្រឹក្សាអាជីព និង ការសិក្សាបន្ត",
      ],
    },
  },
];

// State សម្រាប់ active tab
const activeTab = ref(curriculumData[0].key);

// Computed Property ដើម្បីយក data របស់ tab សកម្ម
const currentCurriculum = computed(() => {
  return curriculumData.find((item) => item.key === activeTab.value);
});
</script>

<template>
  <div
    class="flex flex-wrap justify-center gap-2 md:gap-4 border-b-2 border-gray-300 mb-10"
  >
    <button
      v-for="grade in curriculumData"
      :key="grade.key"
      @click="activeTab = grade.key"
      :class="[
        'px-8 py-2 text-lg font-bold rounded-t-lg transition-all duration-300',
        activeTab === grade.key
          ? 'bg-gold text-white shadow-lg border-b-4 border-gold'
          : 'bg-gray-200 text-dark hover:bg-gray-300',
      ]"
    >
      {{ grade.label }}
    </button>
  </div>

  <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
    <transition
      mode="out-in"
      enter-active-class="transition ease-out duration-300"
      enter-from-class="opacity-0 translate-y-4"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition ease-in duration-200"
      leave-from-class="opacity-100 translate-y-0"
      leave-to-class="opacity-0 translate-y-4"
    >
      <div
        v-if="currentCurriculum"
        :key="currentCurriculum.key"
        class="p-8 md:p-12"
      >
        <h3 class="text-3xl font-bold text-blue mb-4">
          {{ currentCurriculum.title }}
        </h3>
        <p
          class="text-xl text-gold italic mb-8"
          v-if="currentCurriculum.subtitle"
        >
          {{ currentCurriculum.subtitle }}
        </p>

        <div class="grid md:grid-cols-2 gap-10">
          <div>
            <h4 class="font-bold text-dark text-xl mb-4">
              {{ currentCurriculum.core_subjects.heading }}
            </h4>
            <ul
              class="list-disc list-inside space-y-3 text-gray-700 text-lg ml-4"
            >
              <li
                v-for="(subject, index) in currentCurriculum.core_subjects.list"
                :key="index"
              >
                {{ subject }}
              </li>
            </ul>
          </div>

          <div>
            <h4 class="font-bold text-dark text-xl mb-4">
              {{ currentCurriculum.additional_subjects.heading }}
            </h4>
            <ul
              class="list-disc list-inside space-y-3 text-gray-700 text-lg ml-4"
            >
              <li
                v-for="(subject, index) in currentCurriculum.additional_subjects
                  .list"
                :key="index"
              >
                {{ subject }}
              </li>
            </ul>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>
