export default defineNuxtRouteMiddleware((to, from) => {
  if (to.path.startsWith("/admin")) {
    to.meta.layout = "admin";
  }
  if (to.path.startsWith("/admin/auth")) {
    to.meta.layout = "auth";
  }
});
