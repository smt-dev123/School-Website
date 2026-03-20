<template>
  <h2
    class="text-2xl font-bold text-school-dark mb-4 border-b pb-2 text-school-dark"
  >
    ទីតាំង ទូរស័ព្ទ អ៊ីមែល និងម៉ោងធ្វើការ
  </h2>
  <el-form :model="contactForm" label-position="top" class="space-y-6">
    <el-form-item label="អាសយដ្ឋានសាលា (School Address / ទីតាំង)">
      <el-input
        v-model="contactForm.address"
        type="textarea"
        :rows="2"
        placeholder="១២៣ ផ្លូវសាលារៀន, ក្រុងគំរូ, ខេត្តគំរូ"
      ></el-input>
    </el-form-item>

    <div class="grid grid-cols-2 gap-4">
      <el-form-item label="លេខទូរស័ព្ទរដ្ឋបាល">
        <el-input
          v-model="contactForm.phone"
          placeholder="(555) 123-4567"
        ></el-input>
      </el-form-item>

      <el-form-item label="អ៊ីមែលផ្លូវការ (Email)">
        <el-input
          v-model="contactForm.email"
          placeholder="info@rolous.edu"
        ></el-input>
      </el-form-item>
    </div>

    <el-form-item label="ម៉ោងធ្វើការការិយាល័យ (Office Hours)">
      <el-input
        v-model="contactForm.hoursWeekday"
        placeholder="ថ្ងៃច័ន្ទ - សុក្រ: ៧:៣០ ព្រឹក - ៤:៣០ ល្ងាច"
      ></el-input>
      <el-input
        v-model="contactForm.hoursSaturday"
        class="mt-2"
        placeholder="ថ្ងៃសៅរ៍: ៧:៣០ ព្រឹក - ១១:៣០ ព្រឹក"
      ></el-input>
    </el-form-item>

    <el-button type="info" @click="saveContact" class="mt-4">
      រក្សាទុកព័ត៌មានទំនាក់ទំនង
    </el-button>
  </el-form>
</template>

<script setup>
const contactForm = ref({
  address: "១២៣ ផ្លូវសាលារៀន, ភូមិរលួស, ស្រុកគំរូ, ខេត្តគំរូ",
  phone: "(555) 123-4567",
  email: "info@rolous.edu",
  hoursWeekday: "៧:៣០ ព្រឹក - ៤:៣០ ល្ងាច",
  hoursSaturday: "៧:៣០ ព្រឹក - ១១:៣០ ព្រឹក",
});
</script>
