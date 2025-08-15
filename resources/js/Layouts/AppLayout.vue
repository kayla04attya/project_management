<template>
  <div class="wrapper">
    <!-- Sidebar -->
    <Sidebar />

    <div class="main">
      <!-- Top navbar -->
      <Navbar />

      <main class="content">
        <div class="container-fluid p-0">
          <slot />
        </div>
      </main>

      <!-- Footer -->
      <footer class="footer">
        <div class="container-fluid">
          <div class="row text-muted">
            <div class="col-6 text-start">
              <p class="mb-0">© 2025 - Pelindo New</p>
            </div>
            <div class="col-6 text-end">
              <ul class="list-inline">
                <li class="list-inline-item"><a href="#" class="text-muted">Support</a></li>
              </ul>
            </div>
          </div>
        </div>
      </footer>
    </div>
  </div>
</template>

<script setup>
import Sidebar from '@/Components/Sidebar.vue'
import Navbar from '@/Components/Navbar.vue'
</script>

<style scoped>

</style>