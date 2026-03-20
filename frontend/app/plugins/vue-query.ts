import {
  VueQueryPlugin,
  QueryClient,
  hydrate,
  dehydrate,
} from "@tanstack/vue-query";

export default defineNuxtPlugin((nuxtApp) => {
  const queryClient = new QueryClient();

  // SSR → save dehydrated state
  if (process.server) {
    nuxtApp.ssrContext!.payload.vueQueryState = dehydrate(queryClient);
  }

  // Client → rehydrate
  if (process.client) {
    const state = nuxtApp.payload?.vueQueryState;
    if (state) hydrate(queryClient, state);
  }

  // Install plugin
  nuxtApp.vueApp.use(VueQueryPlugin, { queryClient });
});
