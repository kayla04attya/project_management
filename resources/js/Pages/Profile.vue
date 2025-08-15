<template>
  <AppLayout>
    <h1 class="h3 mb-4">Edit My Profile</h1>

    <div class="card">
      <div class="card-body">
        <form @submit.prevent="submit">
          <div class="row mb-3">
            <label class="col-sm-2 col-form-label">Code Client</label>
            <div class="col-sm-10">
              <input v-model="form.code" type="text" class="form-control" required />
            </div>
          </div>
          <div class="row mb-3">
            <label class="col-sm-2 col-form-label">Name</label>
            <div class="col-sm-10">
              <input v-model="form.name" type="text" class="form-control" required />
            </div>
          </div>
          <div class="row mb-3">
            <label class="col-sm-2 col-form-label">Email</label>
            <div class="col-sm-10">
              <input v-model="form.email" type="email" class="form-control" required />
            </div>
          </div>
          <div class="row mb-3">
            <label class="col-sm-2 col-form-label">Address</label>
            <div class="col-sm-10">
              <input v-model="form.address" type="text" class="form-control" required />
            </div>
          </div>
          <div class="row mb-3">
            <label class="col-sm-2 col-form-label">Number Phone</label>
            <div class="col-sm-10">
              <input v-model="form.phone" type="text" class="form-control" required />
            </div>
          </div>
          <div class="row mb-3">
            <label class="col-sm-2 col-form-label">Avatar</label>
            <div class="col-sm-10">
              <input type="file" class="form-control"
                     accept="image/*"
                     @change="onFileChange" />
            </div>
          </div>
          <div class="row mb-3">
            <label class="col-sm-2 col-form-label">Password (new)</label>
            <div class="col-sm-10">
              <input v-model="form.password" type="password" class="form-control" placeholder="Leave blank if not changing" />
            </div>
          </div>
          
          <button type="submit" class="btn btn-primary">Update</button>
        </form>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { reactive, ref, onMounted } from 'vue'
import { api } from '@/modules/api'
import { router } from '@inertiajs/vue3'
import axios from 'axios'

const form    = reactive({
  code: '',
  name: '',
  email: '',
  address: '',
  phone: '',
  password: ''   // ← boleh kosong (tidak dikirim)
})
const picture = ref(null)
function onFileChange (e) {
  picture.value = e.target.files[0] ?? null
}

onMounted(async () => {
  const { data } = await api.get('/me')
  Object.assign(form, {
    code   : data.code ?? '',
    name   : data.name ?? '',
    email  : data.email ?? '',
    address: data.address ?? '',
    phone  : data.phone ?? ''
  })
})

async function submit () {
  const fd = new FormData()

  // hanya append field yang punya nilai bukan kosong
  Object.entries(form).forEach(([k, v]) => fd.append(k, v ?? ''))
  if (picture.value) fd.append('picture', picture.value)

  // spoof PUT karena FormData selalu POST
  fd.append('_method', 'PUT')

  try {
    const { data } = await api.post('/user/profile', fd)
    // perbarui form dg data baru
    Object.assign(form, {
      code   : data.user.code   ?? '',
      name   : data.user.name   ?? '',
      email  : data.user.email  ?? '',
      address: data.user.address?? '',
      phone  : data.user.phone  ?? ''
    })
    form.password = ''
    picture.value = null
    alert('Profile updated!')
  } catch (e) {
    alert('Update failed!')
  }
}
</script>