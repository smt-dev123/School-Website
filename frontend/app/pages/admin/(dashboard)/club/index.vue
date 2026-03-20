<template>
  <div class="flex flex-col gap-4 w-full">
    <!-- Header -->
    <el-card shadow="never">
      <el-page-header>
        <template #content>
          <span class="text-large font-600 mr-3">ក្លឹបសិក្សាក្រៅម៉ោង</span>
        </template>
        <template #extra>
          <el-button type="primary"> កំណត់ចំណងជើង </el-button>
          <el-button type="primary"> បន្ថែមក្លឹបសិក្សាក្រៅម៉ោង </el-button>
          <AddTeacher />
        </template>
      </el-page-header>
    </el-card>

    <!-- Content -->
    <el-card shadow="never">
      <!-- Table -->
      <el-table :data="data" style="width: 100%">
        <el-table-column prop="id" label="ID" width="70" sortable fixed />
        <el-table-column prop="title" label="ចំណងជើង" />
        <el-table-column prop="description" label="ការពិពណ៌នា" />
        <el-table-column prop="teacher" label="គ្រូបង្រៀន" />
        <el-table-column label="ស្លាក">
          <template #default="{ row }">
            <el-tag>
              {{ row.tag }}
            </el-tag>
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
    title: "ក្លឹបវិទ្យាសាស្ត្រ និង រ៉ូបូត ",
    description:
      "រៀនសរសេរកូដ និងសាងសង់មនុស្សយន្តតូចៗសម្រាប់ចូលរួមការប្រកួតប្រជែង។",
    tag: "ក្លឹបសិក្សា និង វិទ្យាសាស្ត្រ",
    icon: "ប្រើ Element+",
    teacher: "លុយ​ សុមាត្រា",
  },
];
</script>
