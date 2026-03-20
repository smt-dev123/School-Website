<template>
  <h2
    class="text-2xl font-bold text-school-dark mb-4 border-b pb-2 text-school-blue"
  >
    រូបសញ្ញា និង ចំណងជើងគេហទំព័រ
  </h2>
  <el-form :model="brandingForm" label-position="top" class="space-y-6">
    <el-form-item label="រូបសញ្ញាសាលា (100 x 100)">
      <div class="flex items-center space-x-6">
        <el-upload
          action="[YOUR_LOGO_UPLOAD_API]"
          :limit="1"
          :on-success="handleLogoSuccess"
          list-type="picture-card"
          :auto-upload="false"
          class="logo-uploader"
        >
          <el-icon><i class="fas fa-upload"></i></el-icon>
        </el-upload>

        <div v-if="brandingForm.logoUrl" class="text-center">
          <span class="text-sm text-gray-600 block mb-1"
            >រូបសញ្ញាបច្ចុប្បន្ន:</span
          >
          <img
            :src="brandingForm.logoUrl"
            alt="Current Logo"
            class="w-36 h-36 object-contain border rounded p-1 bg-white shadow-md"
          />
        </div>
      </div>
    </el-form-item>
    <el-form-item label="ចំណងជើងគេហទំព័រ (Site Title)">
      <el-input
        v-model="brandingForm.title"
        placeholder="អនុវិទ្យាល័យហ៊ុនសែនរលួស"
      ></el-input>
    </el-form-item>

    <el-form-item label="បាវចនាសាលា (School Motto)">
      <el-input
        v-model="brandingForm.motto"
        placeholder="គុណភាពអប់រំ និងសីលធម៌..."
      ></el-input>
    </el-form-item>

    <el-button type="primary" @click="saveBranding" class="mt-4">
      រក្សាទុកការកំណត់ Branding
    </el-button>
  </el-form>
</template>

<script setup>
const brandingForm = ref({
  title: "អនុវិទ្យាល័យហ៊ុនសែនរលួស",
  motto: "គុណភាពអប់រំ និងសីលធម៌ ជាមូលដ្ឋានគ្រឹះនៃភាពជោគជ័យ",
  logoUrl:
    "https://api.weteka.org/public/orgs/6603842b23d9386625ec762b/images/9b612c80-afff-4bb4-b4e7-330d65d5f9a3.png",
});

// --- Methods ---

const handleLogoSuccess = (response, file) => {
  brandingForm.value.logoUrl = URL.createObjectURL(file.raw);
  ElMessage.success("រូបសញ្ញាត្រូវបានផ្ទុកឡើងដោយជោគជ័យ!");
};

const saveBranding = () => {
  console.log("Saving Branding:", brandingForm.value);
  ElMessage.success("ការកំណត់ Branding ត្រូវបានរក្សាទុក");
};
</script>
