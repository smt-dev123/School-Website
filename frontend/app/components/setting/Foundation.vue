<template>
  <h2
    class="text-2xl font-bold text-school-dark mb-4 border-b pb-2 text-school-gold"
  >
    ប្រវត្តិ បេសកកម្ម និងទស្សនវិស័យ
  </h2>
  <el-form :model="institutionalForm" label-position="top" class="space-y-6">
    <el-form-item label="ប្រវត្តិសាលា (School History - អត្ថបទវែង)">
      <el-input
        v-model="institutionalForm.history"
        type="textarea"
        :rows="8"
        placeholder="សូមបញ្ចូលអត្ថបទពេញលេញស្តីពីប្រវត្តិសាលា..."
      ></el-input>
    </el-form-item>

    <el-form-item label="បេសកកម្ម (Mission)">
      <el-input
        v-model="institutionalForm.mission"
        type="textarea"
        :rows="3"
        placeholder="សូមបញ្ចូលបេសកកម្មសំខាន់ៗ..."
      ></el-input>
    </el-form-item>

    <el-form-item label="ទស្សនវិស័យ (Vision)">
      <el-input
        v-model="institutionalForm.vision"
        type="textarea"
        :rows="3"
        placeholder="សូមបញ្ចូលទស្សនវិស័យរយៈពេលវែង..."
      ></el-input>
    </el-form-item>

    <el-button type="warning" @click="saveInstitutional" class="mt-4">
      រក្សាទុកព័ត៌មានស្ថាប័ន
    </el-button>
  </el-form>
</template>

<script setup>
const institutionalForm = ref({
  history:
    "អនុវិទ្យាល័យហ៊ុនសែនរលួស ត្រូវបានបង្កើតឡើងក្នុងឆ្នាំ ២០១០ ក្រោមគំនិតផ្តួចផ្តើមនៃថ្នាក់ដឹកនាំរាជរដ្ឋាភិបាល...",
  mission:
    "បេសកកម្មរបស់យើងគឺផ្តល់នូវបរិយាកាសសិក្សាប្រកបដោយសុវត្ថិភាព លើកទឹកចិត្ត និងបរិយាប័ន្ន...",
  vision:
    "ក្លាយជាអនុវិទ្យាល័យគំរូឈានមុខគេនៅកម្ពុជា ដែលត្រូវបានទទួលស្គាល់ចំពោះការបណ្តុះបណ្តាលសិស្សប្រកបដោយសមត្ថភាពខ្ពស់...",
});

// --- Methods ---

const saveInstitutional = () => {
  console.log("Saving Institutional Info:", institutionalForm.value);
  ElMessage.success("ព័ត៌មានស្ថាប័នត្រូវបានរក្សាទុក");
};
</script>
