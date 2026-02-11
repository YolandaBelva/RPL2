<template>
  <div>
    🔔 {{ notifikasi.length }}
    <ul>
      <li v-for="n in notifikasi" :key="n.id">
        {{ n.pesan }}
      </li>
    </ul>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { getNotifikasi } from '../services/notifikasiService'

const notifikasi = ref([])

onMounted(async () => {
  const res = await getNotifikasi()
  notifikasi.value = res.data.data
})
</script>
