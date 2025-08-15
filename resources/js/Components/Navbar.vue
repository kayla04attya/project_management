<script setup>
import { ref, onMounted, computed } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import { api, setToken } from '@/modules/api'
import useSidebar from '@/composables/useSidebar'
const { toggle } = useSidebar()
const { collapsed } = useSidebar()
const open = ref(false)
const toggleOpen = () => (open.value = !open.value)

const user   = ref(null)
const avatarUrl = computed(() => {
  if (!user.value || !user.value.picture) {
    return new URL('@/assets/img/avatars/avatar.jpg', import.meta.url).href
  }
  // file disimpan di storage/app/public/… ⇒ diakses via /storage/…
  return `/storage/${user.value.picture}`
})

onMounted(async () => {
  const { data } = await api.get('/me')
  user.value = data
})


async function logout () {
  try {
    await api.post('/logout')   // POST /api/logout
  } finally {
    setToken(null)              // hapus token dari axios & localStorage
    router.visit('/login')      // kembali ke form login
  }
}
</script>

<template>
  <nav id="sidebar"
       class="sidebar js-sidebar"
       :class="{ 'is-collapsed': collapsed }">   <!-- kelas tambahan -->
    <!-- content -->
  </nav>
  <nav class="navbar navbar-expand navbar-light navbar-bg">
    <!-- HAMBURGER -->
    <a class="sidebar-toggle js-sidebar-toggle" @click.prevent="toggle">
      <i class="hamburger align-self-center" />
    </a>

    <div class="navbar-collapse collapse">
      <ul class="navbar-nav navbar-align">
        <!-- … badge notifikasi … -->

        <li class="nav-item dropdown" @keyup.esc="open=false">
          <a
            href="#"
            class="nav-link dropdown-toggle d-none d-sm-inline-block"
            @click.prevent="toggleOpen"
            :aria-expanded="open"
          >
            <img :src="avatarUrl" class="avatar img-fluid rounded me-1" alt="Avatar">
            <span class="text-dark">{{ user?.name ?? '...' }}</span>
          </a>

          <div class="dropdown-menu dropdown-menu-end" :class="{ show: open }">
            <Link class="dropdown-item" href="/profile">
              <i class="align-middle me-1" data-feather="user" /> My Profile
            </Link>
            <div class="dropdown-divider" />
            <a class="dropdown-item" href="#" @click.prevent="logout">
              <i class="align-middle me-1" data-feather="log-out" /> Log out
            </a>
          </div>
        </li>
      </ul>
    </div>
  </nav>
</template>

