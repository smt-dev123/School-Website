<script setup>
const auth = useAuthStore();

onBeforeMount(async () => {
  await auth.fetchMe();
});
</script>

<template>
  <NuxtLayout>
    <NuxtPage />
  </NuxtLayout>
</template>
