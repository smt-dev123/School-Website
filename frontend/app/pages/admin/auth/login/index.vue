<script setup lang="ts">
import { ref, reactive } from "vue";
import { ElMessage } from "element-plus";

const loading = ref(false);
const auth = useAuthStore();

const loginForm = reactive({
  email: "",
  password: "",
});

definePageMeta({
  // ប្រសិនបើ User ចូលរួចហើយ ឱ្យរុញទៅ Dashboard វិញ
  middleware: [
    function (to, from) {
      const auth = useAuthStore();
      if (auth.isLoggedIn) {
        return navigateTo("/admin/dashboard");
      }
    },
  ],
});

const handleLogin = async () => {
  if (!loginForm.email || !loginForm.password) {
    ElMessage.warning("សូមបញ្ចូលអ៊ីម៉ែល និងពាក្យសម្ងាត់");
    return;
  }

  loading.value = true;
  try {
    await auth.login({
      email: loginForm.email,
      password: loginForm.password,
    });

    ElMessage.success("ចូលប្រើប្រាស់បានជោគជ័យ!");

    await navigateTo("/admin/dashboard");
  } catch (error: any) {
    console.error("Login Error:", error);
    ElMessage.error(
      error.response?.data?.message || "អ៊ីម៉ែល ឬពាក្យសម្ងាត់មិនត្រឹមត្រូវ",
    );
  } finally {
    loading.value = false;
  }
};
</script>

<template>
  <!-- Logo + School Name -->
  <div class="text-center mb-8">
    <img
      src="https://api.weteka.org/public/orgs/6603842b23d9386625ec762b/images/9b612c80-afff-4bb4-b4e7-330d65d5f9a3.png"
      alt="School Logo"
      class="mx-auto mb-4 w-24 h-24 object-contain"
    />
    <h2 class="text-2xl font-bold text-gray-700">អនុវិទ្យាល័យហ៊ុនសែនរលួស</h2>
  </div>

  <!-- Form -->
  <el-form
    ref="loginFormRef"
    :model="loginForm"
    label-position="top"
    class="space-y-4"
    @submit.prevent="handleLogin"
  >
    <el-form-item prop="email" label="អ៊ីម៉ែល" required>
      <el-input
        v-model="loginForm.email"
        placeholder="បញ្ចូល អ៊ីម៉ែល"
        type="email"
        size="large"
        class="w-full"
        clearable
      />
    </el-form-item>

    <el-form-item prop="password" label="ពាក្យសម្ងាត់" required>
      <el-input
        v-model="loginForm.password"
        type="password"
        placeholder="បញ្ចូល ពាក្យសម្ងាត់"
        show-password
        size="large"
        class="w-full"
      />
    </el-form-item>

    <div class="flex justify-between items-center mb-6 text-sm">
      <el-checkbox label="Remember me" size="small" />
      <a href="#" class="font-medium text-indigo-600 hover:text-indigo-500">
        Forgot your password?
      </a>
    </div>

    <!-- Login Button -->
    <el-form-item>
      <el-button
        type="primary"
        size="large"
        class="w-full"
        :loading="loading"
        @click="handleLogin"
      >
        ចូលគណនី
      </el-button>
    </el-form-item>
  </el-form>

  <!-- Footer -->
  <div class="text-center mt-6 text-sm text-gray-600">
    Don't have an account?
    <NuxtLink
      to="/admin/auth/register"
      class="font-medium text-indigo-600 hover:text-indigo-500"
    >
      Sign up
    </NuxtLink>
  </div>
</template>
