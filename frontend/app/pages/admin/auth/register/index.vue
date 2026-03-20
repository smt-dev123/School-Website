<template>
  <!-- Logo + Title -->
  <div class="text-center mb-8">
    <img
      src="https://api.weteka.org/public/orgs/6603842b23d9386625ec762b/images/9b612c80-afff-4bb4-b4e7-330d65d5f9a3.png"
      class="mx-auto w-20 h-20 mb-3 object-contain"
    />
    <h2 class="text-2xl font-bold text-gray-700">បង្កើតគណនីថ្មី</h2>
  </div>

  <!-- Register Form -->
  <el-form
    ref="registerRef"
    :model="registerForm"
    label-position="top"
    class="space-y-4"
    @submit.prevent="handleRegister"
  >
    <el-form-item label="ឈ្មោះពេញ" prop="fullname" required>
      <el-input v-model="registerForm.fullname" size="large" clearable />
    </el-form-item>

    <el-form-item label="អ៊ីម៉ែល" prop="email" required>
      <el-input
        v-model="registerForm.email"
        type="email"
        size="large"
        clearable
      />
    </el-form-item>

    <el-form-item label="លេខទូរស័ព្ទ" prop="phone">
      <el-input
        v-model="registerForm.phone"
        type="tel"
        size="large"
        clearable
      />
    </el-form-item>

    <el-form-item label="ពាក្យសម្ងាត់" prop="password" required>
      <el-input
        v-model="registerForm.password"
        type="password"
        show-password
        placeholder="បញ្ចូលពាក្យសម្ងាត់"
        size="large"
      />
    </el-form-item>

    <el-form-item label="បញ្ជាក់ពាក្យសម្ងាត់" prop="confirmPassword" required>
      <el-input
        v-model="registerForm.confirmPassword"
        type="password"
        show-password
        placeholder="វាយពាក្យសម្ងាត់ម្ដងទៀត"
        size="large"
      />
    </el-form-item>

    <!-- Register button -->
    <el-button
      type="primary"
      size="large"
      class="w-full"
      :loading="loading"
      @click="handleRegister"
    >
      បង្កើតគណនី
    </el-button>
  </el-form>

  <!-- Footer -->
  <div class="text-center text-sm text-gray-600 mt-6">
    មានគណនីរួចហើយ?
    <span class="text-blue-600 font-semibold hover:underline cursor-pointer">
      <NuxtLink to="/admin/auth/login"> ចូលគណនី</NuxtLink>
    </span>
  </div>
</template>

<script setup lang="ts">
import { reactive, ref } from "vue";
import { ElMessage } from "element-plus";
import { useRouter } from "vue-router";

const router = useRouter();
const loading = ref(false);
const registerRef = ref();

const registerForm = reactive({
  fullname: "",
  email: "",
  phone: "",
  password: "",
  confirmPassword: "",
});

const handleRegister = () => {
  if (registerForm.password !== registerForm.confirmPassword) {
    return ElMessage.error("ពាក្យសម្ងាត់មិនដូចគ្នា!");
  }

  loading.value = true;
};
</script>
