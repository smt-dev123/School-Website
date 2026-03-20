import { defineStore } from "pinia";

export const useAuthStore = defineStore("auth", () => {
  const user = ref(null);
  const isLoggedIn = computed(() => !!user.value);

  // បង្កើត API Instance ដែលមាន withCredentials: true ជាស្រេច
  const { $api } = useNuxtApp();

  async function register(formData: any) {
    try {
      const { data } = await $api.post("/auth/register", formData);
      user.value = data.user;
    } catch (error) {
      throw error;
    }
  }

  async function login(credentials: any) {
    try {
      const { data } = await $api.post("/auth/login", credentials);
      // NestJS នឹងបាញ់ Set-Cookie មកកាន់ Browser ដោយស្វ័យប្រវត្តិ
      user.value = data.user;
      await navigateTo("/admin/dashboard");
    } catch (error) {
      throw error;
    }
  }

  async function fetchMe() {
    try {
      const { data } = await $api.get("/auth/me");
      user.value = data;
    } catch (error) {
      user.value = null;
    }
  }

  async function logout() {
    try {
      await $api.post("/auth/logout");
    } finally {
      // ទោះ API Error ក៏យើងត្រូវសម្អាត State ក្នុង Frontend ដែរ
      user.value = null;
      navigateTo("/login");
    }
  }

  return { user, isLoggedIn, register, login, fetchMe, logout };
});
