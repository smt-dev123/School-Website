<template>
  <div v-if="isPending || isFetching">Loading...</div>
  <div v-else class="flex flex-col gap-4 w-full">
    <!-- Header -->
    <el-card shadow="never">
      <el-page-header>
        <template #content>
          <span class="text-large font-600 mr-3"
            >ព័ត៌មាន និងព្រឹត្តិការណ៍ថ្មីៗ</span
          >
        </template>
        <template #extra>
          <AddTeacher />
        </template>
      </el-page-header>
    </el-card>

    <!-- Content -->
    <el-card shadow="never">
      <!-- Table -->
      <el-table :data="paginatedData" style="width: 100%">
        <el-table-column prop="id" label="ID" width="70" sortable fixed />

        <el-table-column label="រូបភាព" width="80">
          <template #default="{ row }">
            <el-image
              style="width: 30px; height: 30px"
              :src="row.image.image"
              :preview-src-list="[row.image.image]"
              fit="cover"
              preview-teleported
            />
          </template>
        </el-table-column>
        <el-table-column
          prop="title"
          label="ចំណងជើង"
          width="180"
          show-overflow-tooltip
        />
        <el-table-column
          prop="content"
          label="អត្តបទ"
          width="180"
          show-overflow-tooltip
        />
        <el-table-column prop="tag" label="ស្លាក" />
        <el-table-column label="ស្ថានភាព">
          <template #default="{ row }">
            <el-tag :type="row.is_active ? 'primary' : 'danger'">
              {{ row.is_active ? "បង្ហាញ" : "មិនបង្ហាញ" }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="created_at" label="បង្កើត" />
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

      <!-- Pagination -->
      <div class="flex items-center justify-end mt-4">
        <el-pagination
          background
          v-model:current-page="currentPage"
          v-model:page-size="pageSize"
          :page-sizes="[5, 10, 20, 50]"
          layout="total, sizes, prev, pager, next, jumper"
          :total="filteredData.length"
          @size-change="handleSizeChange"
          @current-change="handleCurrentChange"
        />
      </div>
    </el-card>
  </div>
</template>

<script setup lang="ts">
import { useQuery } from "@tanstack/vue-query";
import { getInfomation } from "~/api/InfomationApi";

// Fetch data from API
const { isPending, isFetching, data } = useQuery({
  queryKey: ["infomations"],
  queryFn: getInfomation,
});

// State
const search = ref("");
const currentPage = ref(1);
const pageSize = ref(10);

// Filter by search
const filteredData = computed(() => {
  if (!data.value) return [];
  if (!search.value) return data.value;

  return data.value.filter((item) => {
    const query = search.value.toLowerCase();
    const nameKh = item.nameKh?.toLowerCase() || "";
    const nameEn = item.nameEn?.toLowerCase() || "";

    return nameKh.includes(query) || nameEn.includes(query);
  });
});

// Paginate data
const paginatedData = computed(() => {
  const start = (currentPage.value - 1) * pageSize.value;
  const end = start + pageSize.value;
  return filteredData.value.slice(start, end);
});

// Handlers
const handleSizeChange = (val: number) => {
  pageSize.value = val;
  currentPage.value = 1;
};
const handleCurrentChange = (val: number) => {
  currentPage.value = val;
};
</script>
