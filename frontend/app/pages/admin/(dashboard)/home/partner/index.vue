<template>
  <div class="flex flex-col gap-4 w-full">
    <!-- Header -->
    <el-card shadow="never">
      <el-page-header>
        <template #content>
          <span class="text-large font-600 mr-3">ដៃគូសហការណ៍</span>
        </template>
        <template #extra>
          <el-button type="primary"> កំណត់ចំណងជើង </el-button>
          <el-button type="primary"> បន្ថែមដៃគូសហការណ៍ </el-button>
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
              style="width: 50px; height: 50px"
              :src="row.image"
              :preview-src-list="[row.image]"
              fit="cover"
              preview-teleported
            />
          </template>
        </el-table-column>
        <el-table-column prop="name" label="ឈ្មោះ" />
        <el-table-column prop="description" label="ការពិពណ៌នា" />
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
    id: 1,
    name: "ក្រសួងអប់រំ យុវជន និងកីឡា",
    description: "ក្រសួងអប់រំ",
    is_active: true,
    image:
      "https://upload.wikimedia.org/wikipedia/commons/thumb/6/60/MoEYS-Cambodia.svg/960px-MoEYS-Cambodia.svg.png",
  },
  {
    id: 2,
    name: "សាលាឌីជីថល",
    description: "សាលារៀនបែបឌីជីថល",
    is_active: true,
    image:
      "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT0CYxciMhWiXe3QVjeYGTxCZ94CMstIo4Mkw&s",
  },
  {
    id: 3,
    name: "ថ្នាលមឋម",
    description: "កម្មវិធីរៀនខ្លួនឯង",
    is_active: true,
    image:
      "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR014c6rZV1LGOSx3tq_3nhya14b2KHA8kmiA&s",
  },
];
</script>
