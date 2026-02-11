<template>
    <div id="app">
        <header v-if="showHeader" class="app-header">
            <div class="header-container">
                <h1>YOYOL</h1>
                <nav class="nav-links">
                    <span v-if="user" class="user-display">{{ user.username }}</span>
                </nav>
            </div>
        </header>
        <main class="main-content">
            <router-view />
        </main>
        <footer class="app-footer">
            <p>&copy; 2026 Tubes YOYOL</p>
        </footer>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { useRoute } from "vue-router";

const route = useRoute();
const user = ref(null);

const showHeader = computed(() => {
    return route.name !== "Login";
});

onMounted(() => {
    const userData = localStorage.getItem("user");
    if (userData) {
        user.value = JSON.parse(userData);
    }
});
</script>

<style scoped>
#app {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    font-family: Avenir, Helvetica, Arial, sans-serif;
    color: #2c3e50;
}

.app-header {
    background-color: #2c3e50;
    color: white;
    padding: 1rem 0;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.header-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.app-header h1 {
    margin: 0;
    font-size: 1.5rem;
}

.nav-links {
    display: flex;
    gap: 2rem;
    align-items: center;
}

.user-display {
    font-weight: 500;
    font-size: 0.9rem;
}

.main-content {
    flex: 1;
}

.app-footer {
    background-color: #ecf0f1;
    padding: 1.5rem;
    text-align: center;
    border-top: 1px solid #bdc3c7;
    margin-top: auto;
}

.app-footer p {
    margin: 0;
    color: #7f8c8d;
    font-size: 0.9rem;
}
</style>
