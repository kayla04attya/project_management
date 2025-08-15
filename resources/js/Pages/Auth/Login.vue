<template>
  <AuthLayout>
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="h3 mb-3 fw-normal text-center">Please sign in</h1>

        <form @submit.prevent="submit">
          <div class="form-floating mb-3">
            <input v-model="form.email" type="email" class="form-control" id="email" placeholder="name@example.com" required />
            <label for="email">Email address</label>
          </div>

          <div class="form-floating mb-3">
            <input v-model="form.password" type="password" class="form-control" id="password" placeholder="Password" required />
            <label for="password">Password</label>
          </div>

          <button class="w-100 btn btn-lg btn-primary" type="submit" :disabled="loading">
            {{ loading ? '...' : 'Login' }}
          </button>

          <p v-if="error" class="text-danger mt-3">{{ error }}</p>
        </form>
      </div>
    </div>
  </AuthLayout>
</template>

<script setup>
import AuthLayout from '@/Layouts/AuthLayout.vue'
import { reactive, ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { api, setToken } from '@/modules/api'

const form = reactive({ email: '', password: '' })
const loading = ref(false)
const error = ref('')

async function submit () {
  loading.value = true
  error.value = ''
  try {
    const { data } = await api.post('/login', form)
    setToken(data.token)
    router.visit('/dashboard')
  } catch (e) {
    error.value = 'Invalid credentials'
  } finally {
    loading.value = false
  }
}
</script>