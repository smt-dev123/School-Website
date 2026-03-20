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
        <el-table-column label="រូបភាព" width="70">
          <template #default="{ row }">
            <el-image
              style="width: 30px; height: 30px"
              :src="row.image"
              :preview-src-list="[row.image]"
              fit="cover"
              preview-teleported
            />
          </template>
        </el-table-column>
        <el-table-column prop="username" label="អ្នកប្រើប្រាស់" />
        <el-table-column prop="gender" label="ភេទ" width="70" />
        <el-table-column prop="email" label="អ៊ីម៉ែល" />
        <el-table-column prop="role" label="តួនាទី" />
        <el-table-column label="ការបង្ហាញ">
          <template #default="{ row }">
            <el-tag :type="row.is_active ? 'primary' : 'danger'">
              {{ row.is_active ? "បង្ហាញ" : "មិនបង្ហាញ" }}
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
    id: "1",
    username: "លុយ សុមាត្រា",
    gender: "ប្រុស",
    email: "smt@gmail.com",
    role: "admin",
    is_active: true,
    image:
      "https://sala.moeys.gov.kh/_next/image?url=https%3A%2F%2Fapi.weteka.org%2Fpublic%2Forgs%2F68107d80b6cd11f124fe8f3a%2Fimages%2F9c7d6ea8-ab0f-427a-9b23-1f144764893e.image%5B1%5D&w=1920&q=75",
    created_at: "01/01/2025",
    updated_at: "01/02/2025",
  },
];
</script>
