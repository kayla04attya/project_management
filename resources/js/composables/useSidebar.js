import { ref, watch } from 'vue'

const collapsed = ref(localStorage.getItem('sidebar_collapsed') === '1')

function apply(value) {
  document.body.classList.toggle('sidebar-collapsed', value)
  document.querySelector('#sidebar')
          ?.classList.toggle('collapsed', value)
}

apply(collapsed.value)

watch(collapsed, v => {
  apply(v)
  localStorage.setItem('sidebar_collapsed', v ? '1' : '0')
})

export default function useSidebar () {
  return {
    collapsed,
    toggle: () => (collapsed.value = !collapsed.value)
  }
}
