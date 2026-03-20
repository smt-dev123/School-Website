<template>
  <div class="min-h-screen flex">
    <!-- Sidebar -->
    <Sidebar />

    <!-- Main Layout -->
    <div class="flex-1 flex flex-col">
      <!-- Navbar -->
      <Navbar />

      <!-- Content Area -->
      <div class="h-full p-4 bg-gray-50" style="width: 100%">
        <!-- <main class="bg-white p-6 min-h-[360px] rounded-lg shadow"> -->
        <slot />
        <!-- </main> -->
      </div>

      <!-- Footer -->
      <footer class="text-center py-4 text-sm text-gray-500">
        <p>© រក្សាសិទ្ធគ្រប់យ៉ាងដោយ៖ លុយ សុមាត្រា</p>
      </footer>
    </div>
  </div>
</template>
