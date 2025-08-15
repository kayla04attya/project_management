<template>
  <nav id="sidebar" class="sidebar js-sidebar">
    <div class="sidebar-content js-simplebar">
      <a class="sidebar-brand" href="#">
        <span class="align-middle">PT Edi Indonesia</span>
      </a>

      <ul class="sidebar-nav">
        <li class="sidebar-header">Main</li>

        <li class="sidebar-item">
          <Link class="sidebar-link" href="/dashboard">
            <i class="align-middle" data-feather="sliders"></i>
            <span class="align-middle">Dashboard</span>
          </Link>
        </li>

        <li class="sidebar-item">
          <Link class="sidebar-link" href="/skills">
            <i class="align-middle" data-feather="layers"></i>
            <span class="align-middle">Skills</span>
          </Link>
        </li>

        <li class="sidebar-header">Projects</li>
        <li class="sidebar-item">
          <Link class="sidebar-link" href="/projects">
            <i class="align-middle" data-feather="folder"></i>
            <span class="align-middle">Project</span>
          </Link>
        </li>

        <li class="sidebar-item">
          <Link class="sidebar-link" href="/resources">
            <i class="align-middle" data-feather="bar-chart-2"></i>
            <span class="align-middle">Resource Grafik</span>
          </Link>
        </li>

        <li class="sidebar-item">
          <Link class="sidebar-link" href="/management">
            <i class="align-middle" data-feather="settings"></i>
            <span class="align-middle">Management</span>
          </Link>
        </li>
      </ul>
    </div>
  </nav>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
</script>

<style scoped>
</style>
