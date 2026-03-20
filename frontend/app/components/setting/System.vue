<template>
  <h2
    class="text-2xl font-bold text-school-dark mb-4 border-b pb-2 text-red-600"
  >
    ឧបករណ៍ប្រើប្រាស់ប្រព័ន្ធ
  </h2>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <el-card shadow="hover" class="rounded-lg border-l-4 border-school-blue">
      <template #header>
        <span class="font-semibold">ស្ថានភាពប្រព័ន្ធ</span>
      </template>
      <div class="space-y-3 text-sm">
        <p class="flex justify-between items-center">
          <span>បង្កើតដោយ:</span> <span>លុយ សុមាត្រា</span>
        </p>

        <p class="flex justify-between items-center">
          <span>ការធ្វើបច្ចុប្បន្នភាពចុងក្រោយ:</span>
          <span class="text-gray-600">២០២៥-១២-១០</span>
        </p>
        <p class="flex justify-between items-center">
          <span>កំណែគេហទំព័រ:</span> <el-tag>V 1.0.0</el-tag>
        </p>
        <el-button type="info" class="w-full mt-2"
          >ពិនិត្យមើលការ Update</el-button
        >
      </div>
    </el-card>

    <el-card shadow="hover" class="rounded-lg border-l-4 border-red-500">
      <template #header>
        <span class="font-semibold text-red-700">គ្រប់គ្រង Cache</span>
      </template>
      <p class="text-sm text-gray-600 mb-4">
        ជម្រះឃ្លាំងសម្ងាត់ទាំងអស់ដើម្បីធានាថាអ្នកប្រើប្រាស់ឃើញខ្លឹមសារថ្មីបំផុត។
      </p>
      <el-button type="danger" @click="clearCache" class="w-full">
        ជម្រះ Cache ឥឡូវនេះ
      </el-button>
    </el-card>
  </div>
</template>

<script setup>
// --- Methods ---
const clearCache = () => {
  console.log("Clearing Cache...");
  ElMessage.warning("កំពុងជម្រះ Cache... សូមរង់ចាំ!");
  setTimeout(() => {
    ElMessage.success("Cache ត្រូវបានជម្រះដោយជោគជ័យ។");
  }, 1500);
};
</script>
