// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
  compatibilityDate: "2025-07-15",
  devtools: { enabled: true },
  modules: ["@nuxtjs/tailwindcss", "@element-plus/nuxt", "@pinia/nuxt"],
  nitro: {
    preset: "static",
  },
  routeRules: {
    "/": {
      prerender: true,
    },
    "/admin/**": {
      ssr: false,
    },
  },
  app: {
    head: {
      title: "អនុវិទ្យាល័យហ៊ុនសែនរលួស",
      htmlAttrs: {
        lang: "km",
      },
      link: [
        {
          rel: "icon",
          type: "image/x-icon",
          href: "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSJk-iAXBT4QkYD8BeT5P_UoL5MWKKkHoCjDA&s",
        },
      ],
    },
  },
  runtimeConfig: {
    public: {
      apiBase: process.env.NUXT_PUBLIC_API_BASE_URL,
    },
  },
});