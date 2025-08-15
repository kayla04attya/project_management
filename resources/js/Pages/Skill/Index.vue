<script setup>
import { ref, computed, onMounted } from 'vue'
import Multiselect   from '@vueform/multiselect'
import AppLayout     from '@/Layouts/AppLayout.vue'
import { api }       from '@/modules/api'

/* ---------- State umum ---------- */
const tab      = ref('list')   // 'list' | 'assign' | 'edit'
const users    = ref([])       // list user + relasi
const skills   = ref([])       // list semua skill
const keyword  = ref('')       // pencarian pada list

/* ---------- Form assign ---------- */
const form = ref({ employee_id: '', skill_ids: [] })
const editingFor = ref(null)        // user object yg sedang di-edit

/* ---------- Ambil data ---------- */
onMounted(async () => {
  // user-skills sudah disiapkan di controller (lihat jawaban sebelumnya)
  const [uRes, sRes] = await Promise.all([
    api.get('/user-skills'),
    api.get('/skills?per_page=9999')      // ambil semua
  ])
  users.value  = uRes.data
  skills.value = sRes.data.data          // paginated -> data.data
})

/* ---------- Options utk multiselect ---------- */
const userOptions  = computed(() =>
  users.value.map(u => ({ value: u.id, label: `${u.name} (${u.email})` }))
)
const skillOptions = computed(() =>
  skills.value.map(s => ({ value: s.id, label: s.name }))
)

/* ---------- Filter pencarian ---------- */
const filteredUsers = computed(() => {
  if (!keyword.value) return users.value
  const k = keyword.value.toLowerCase()
  return users.value.filter(u =>
    [u.name, u.email, u.code, ...(u.skills.map(s => s.name))].some(
      v => v && v.toString().toLowerCase().includes(k)
    )
  )
})

/* ---------- Submit ---------- */


function createSkillTag (input) {
  // value & label sama-sama pakai teks yg diketik
  const opt = { value: input, label: input }
  // masukkan ke daftar agar muncul di dropdown selanjutnya
  skillOptions.value.push(opt)
  return opt
}

/* ---------- helpers ---------- */
function startAssign () {
  form.value       = { employee_id:'', skill_ids:[] }
  editingFor.value = null
  tab.value        = 'assign'
}

function startEdit (u) {
  form.value       = { employee_id:u.id,
                       skill_ids: u.skills.map(s => s.id) }
  editingFor.value = u
  tab.value        = 'edit'
}

async function save () {
  await api.post('/user-skills', form.value)
  alert('Saved!')

  /* refresh list & reset form */
  users.value = (await api.get('/user-skills')).data
  form.value  = { employee_id:'', skill_ids:[] }
  tab.value   = 'list'
}
</script> 

<template>
  <AppLayout>
    <h1 class="h3 mb-4">User Skill</h1>

    <!-- ======= TAB PILIH ======= -->
    <ul class="nav nav-tabs mb-3">
      <li class="nav-item">
        <button class="nav-link" :class="{ active: tab === 'list' }"
                @click="tab = 'list'">User Skill</button>
      </li>
      <li class="nav-item">
        <button class="nav-link" :class="{ active: tab === 'assign' }"
                @click="tab = 'assign'">Assign Skill</button>
      </li>
      <li class="nav-item" v-if="tab==='edit'">
        <button class="nav-link active">Edit {{ editingFor?.name }}</button>
      </li>
    </ul>

    <!-- ======= TAB 1 – LIST ======= -->
    <div v-if="tab === 'list'">
      <!-- kotak cari -->
      <div class="input-group mb-2 w-50">
        <span class="input-group-text"><i data-feather="search" /></span>
        <input v-model="keyword" type="text" class="form-control" placeholder="Search user / skill">
      </div>

      <table class="table table-striped table-hover">
        <thead>
          <tr>
            <th>Code</th><th>Name</th><th>Email</th><th>Phone</th>
            <th>Division</th><th>Role</th><th>Active</th><th>Skills</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="u in filteredUsers" :key="u.id">
            <td>{{ u.code }}</td>
            <td>{{ u.name }}</td>
            <td>{{ u.email }}</td>
            <td>{{ u.phone }}</td>
            <td>{{ u.division?.name ?? '-' }}</td>
            <td>{{ u.role?.name ?? '-' }}</td>
            <td>{{ u.active }}</td>
            <td>
              <span v-for="s in u.skills" :key="s.id"
                    class="badge bg-secondary me-1">{{ s.name }}</span>
            </td>
            <td>
              <button class="btn btn-sm btn-outline-primary"
                      @click="startEdit(u)">✏️ Edit</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- ======= TAB 2 – ASSIGN ======= -->
    <div v-if="tab==='assign' || tab==='edit'" class="card">
      <div class="card-body">
        <h5 class="mb-3"
        v-text="tab==='assign' ? 'Assign Skill' : 'Edit Skill'" />
        <form @submit.prevent="save">
          <div class="mb-3">
            <label class="form-label fw-bold">Select User</label>
            <!-- single select -->
            <Multiselect v-model="form.employee_id"
                         :options="userOptions"
                         :searchable="true"
                         label="label" valueProp="value"
                         placeholder="Search user…" />
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Select / Type Skills</label>
            <!-- multiple + taggable -->
            <Multiselect v-model="form.skill_ids"
                         :options     ="skillOptions"
                          :searchable  ="true"
                          :taggable    ="true"
                          :createTag   ="createSkillTag"   
                          label        ="label"
                          valueProp    ="value"
                          mode         ="tags"
                          placeholder  ="Select or type skills"/>
          </div>
          <button class="btn btn-primary">Save</button>
          <button class="btn btn-secondary ms-2"
              type="button" @click="tab='list'">Cancel</button>
        </form>
      </div>
    </div>
  </AppLayout>
</template>
