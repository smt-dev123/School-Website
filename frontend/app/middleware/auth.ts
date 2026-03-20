export default defineNuxtRouteMiddleware(async (to, from) => {
  const auth = useAuthStore();

  // ១. ប្រសិនបើក្នុង Store មិនទាន់មានទិន្នន័យ User ទេ (ករណី User ចុច Refresh Page)
  // យើងត្រូវហៅ fetchMe() ដើម្បីឆែកមើលថាមាន Cookie ជាប់នៅ Browser ឬអត់
  if (!auth.user) {
    await auth.fetchMe();
  }

  // ២. បន្ទាប់ពីឆែករួច បើនៅតែអត់មាន User (មានន័យថា Cookie អត់មាន ឬ ហួសកំណត់)
  // ហើយទំព័រដែលបងចង់ទៅ មិនមែនជាទំព័រ Login ទេ នោះវានឹងរុញទៅទំព័រ Login វិញ
  if (!auth.isLoggedIn && to.path !== "/admin/auth/login") {
    return navigateTo("/admin/auth/login");
  }

  // ៣. បើមាន User ហើយ តែគាត់ព្យាយាមចូលទៅទំព័រ Login ទៀត
  // យើងរុញគាត់ទៅកាន់ Dashboard វិញ
  if (auth.isLoggedIn && to.path === "/admin/auth/login") {
    return navigateTo("/admin/dashboard");
  }
});
