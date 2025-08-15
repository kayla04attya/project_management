<template>
  <AppLayout>
    <h1 class="h3 mb-3">Dashboard</h1>

    <div class="row">
      <div class="col-12 col-lg-6 col-xxl-3 d-flex">
        <!-- Kartu dibuat clickable -->
        <div class="card flex-fill cursor-pointer" @click="showStats">
          <div class="card-body py-4">
            <div class="d-flex align-items-start">
              <div class="flex-grow-1">
                <h3 class="mb-2">{{ totalUser }}</h3>
                <p class="mb-0">Total Users</p>
              </div>
              <div class="d-inline-block ms-3">
                <div class="stat text-primary">
                  <i class="align-middle" data-feather="users"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ========= Modal Statistik ========= -->
    <div class="modal fade" id="statsModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Daftar User</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">
            <div class="table-responsive">
              <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Division</th>
                    <th>Role</th>
                    <th>Certificate</th>
                    <th>Status</th>
                  </tr>
                </thead>

                <tbody>
                  <tr v-for="u in userList" :key="u.id">
                    <td>{{ u.code }}</td>
                    <td>{{ u.name }}</td>
                    <td>{{ u.email }}</td>
                    <td>{{ u.phone }}</td>
                    <td>{{ u.division?.name ?? '-' }}</td>
                    <td>{{ u.role?.name ?? '-' }}</td>
                    <td>{{ u.certificate }}</td>
                    <td>{{ u.active }}</td>
                  </tr>

                  <tr v-if="!userList.length">
                    <td colspan="7" class="text-center py-4 text-muted">
                      No data
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- ========= /Modal ========= -->
  </AppLayout>
</template>

<style scoped>
.cursor-pointer { cursor: pointer; }
</style>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { ref, onMounted } from 'vue'
import { api } from '@/modules/api'
import { Modal } from 'bootstrap'   // pastikan bootstrap js sudah di-bundle

const totalUser = ref(0)
const userList  = ref([])           // isi tabel modal
let   statsModalInstance = null     // penampung instance Bootstrap Modal

onMounted(async () => {
  // jumlah user utk kartu
  const { data } = await api.get('/users/count')
  totalUser.value = data.total

  // siapkan instance modal sesudah DOM ter-render
  statsModalInstance = new Modal(document.getElementById('statsModal'))
})

/* buka modal + load data */
async function showStats () {
  const { data } = await api.get('/me')     // ganti ke /api/users kalau sudah ada
  userList.value = Array.isArray(data) ? data : [data]  // pastikan array
  statsModalInstance.show()
}
</script>