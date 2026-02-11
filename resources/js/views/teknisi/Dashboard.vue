<script setup>
import { ref, onMounted } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();
const user = ref(null);
const token = ref(null);

onMounted(() => {
  token.value = localStorage.getItem("token");
  const userData = localStorage.getItem("user");
  if (userData) {
    user.value = JSON.parse(userData);
  }

  // Redirect to login if no token or user
  if (!token.value || !user.value) {
    router.push("/login");
  }
});

const logout = () => {
  localStorage.removeItem("token");
  localStorage.removeItem("user");
  localStorage.removeItem("role");
  localStorage.removeItem("userId");
  router.push("/login");
};
</script>

<template>
  <div class="dashboard-container" v-if="user">
    <div class="dashboard-header">
      <h1>Dashboard Teknisi</h1>
      <button @click="logout" class="logout-btn">Logout</button>
    </div>
    <div class="dashboard-content">
      <div class="user-info">
        <h2>Selamat datang, {{ user.username }}</h2>
        <p><strong>ID:</strong> {{ user.id }}</p>
        <p><strong>Role:</strong> {{ user.role }}</p>
        <p><strong>NIP:</strong> {{ user.nip || "N/A" }}</p>
      </div>
      <div class="dashboard-body">
        <p>Ini adalah dashboard teknisi. Anda dapat mengelola laporan dan status di sini.</p>
      </div>
    </div>
  </div>
</template>

<style scoped>
.dashboard-container {
  padding: 2rem;
  max-width: 1200px;
  margin: 0 auto;
}

.dashboard-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
  border-bottom: 2px solid #e74c3c;
  padding-bottom: 1rem;
}

.dashboard-header h1 {
  color: #2c3e50;
  margin: 0;
}

.logout-btn {
  padding: 0.5rem 1rem;
  background-color: #e74c3c;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-weight: 500;
  transition: background-color 0.3s;
}

.logout-btn:hover {
  background-color: #c0392b;
}

.user-info {
  background-color: #ecf0f1;
  padding: 1.5rem;
  border-radius: 8px;
  margin-bottom: 2rem;
}

.user-info h2 {
  margin-top: 0;
  color: #2c3e50;
}

.user-info p {
  margin: 0.5rem 0;
  color: #34495e;
}

.dashboard-body {
  background-color: white;
  padding: 1.5rem;
  border-radius: 8px;
  border: 1px solid #bdc3c7;
}

.dashboard-body p {
  color: #34495e;
  line-height: 1.6;
}
</style>
