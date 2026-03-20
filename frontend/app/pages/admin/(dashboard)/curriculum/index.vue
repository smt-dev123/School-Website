<template>
  <div class="flex flex-col gap-4 w-full">
    <!-- Header -->
    <el-card shadow="never">
      <el-page-header>
        <template #content>
          <span class="text-large font-600 mr-3">កម្មវិធីសិក្សា</span>
        </template>
        <template #extra>
          <el-button type="primary"> កំណត់ចំណងជើង </el-button>
          <el-button type="primary"> បន្ថែមកម្មវិធីសិក្សា </el-button>
          <AddTeacher />
        </template>
      </el-page-header>
    </el-card>

    <!-- Content -->
    <el-card shadow="never">
      <!-- Table -->
      <el-table :data="data" style="width: 100%">
        <el-table-column prop="id" label="ID" width="70" sortable fixed />
        <el-table-column prop="label" label="កម្រិតថ្នាក់" />
        <el-table-column prop="title" label="កម្មវិធីសិក្សា" />
        <!-- មិនចាំបាច់ -->
        <!-- <el-table-column prop="subtitle" label="ការណែនាំ" /> -->
        <el-table-column label="មុខវិជ្ជាស្នូល" width="250">
          <template #default="{ row }">
            <div
              v-for="(subject, index) in row.core_subjects.list"
              :key="index"
              class="line-clamp-2"
            >
              {{ subject }}
            </div>
          </template>
        </el-table-column>

        <el-table-column label="មុខវិជ្ជាបន្ថែម និងជំនាញ" width="250">
          <template #default="{ row }">
            <div
              v-for="(subject, index) in row.additional_subjects.list"
              :key="index"
              class="line-clamp-2"
            >
              {{ subject }}
            </div>
          </template>
        </el-table-column>
        <el-table-column width="180" fixed="right">
          <template #header>
            <!-- Search -->
            <div class="flex items-center gap-2">
              <el-input
                v-model="search"
                placeholder="ស្វែងរកឈ្មោះ..."
                clearable
                style="width: 250px"
              />
            </div>
          </template>
          <template #default="scope">
            <UpdateTeacher :data="scope.row" />
            <DeleteTeacher :data="scope.row" />
          </template>
        </el-table-column>
      </el-table>
    </el-card>
  </div>
</template>

<script setup lang="ts">
const search = ref("");

const data = [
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
</script>
