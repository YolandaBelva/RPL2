<script setup>
import { ref, onMounted } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();
const user = ref(null);
const token = ref(null);

const stats = ref({
  active: 3,
  pending: 1,
  solved: 12
});

const recentReports = ref([
  {
    id: 1,
    title: "Broken AC Unit",
    location: "Room 304, West Wing",
    status: "In Progress",
    time: "Updated 2h ago",
    image: "ac"
  },
  {
    id: 2,
    title: "Water Leakage",
    location: "Restroom 2, Ground Floor",
    status: "Pending",
    time: "Reported yesterday",
    image: "water"
  },
  {
    id: 3,
    title: "Broken Desk Chair",
    location: "Library, Study Area B",
    status: "Solved",
    time: "Resolved 2 days ago",
    image: "chair"
  }
]);

onMounted(() => {
  token.value = localStorage.getItem("token");
  const userData = localStorage.getItem("user");
  if (userData) {
    user.value = JSON.parse(userData);
  }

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

const navigateToReports = () => {
  // Navigate to reports page
  console.log("Navigate to My Reports");
};

const navigateToAlerts = () => {
  // Navigate to alerts page
  console.log("Navigate to Alerts");
};

const navigateToProfile = () => {
  // Navigate to profile page
  console.log("Navigate to Profile");
};

const getStatusClass = (status) => {
  const classes = {
    'In Progress': 'status-progress',
    'Pending': 'status-pending',
    'Solved': 'status-solved'
  };
  return classes[status] || '';
};
</script>

<template>
  <div class="dashboard-page" v-if="user">
    <!-- Main Content -->
    <div class="dashboard-container">
      <!-- Welcome Card -->
      <div class="welcome-card">
        <div class="welcome-content">
          <p class="building-tag">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 2L2 7V17H4V9.69L12 5.19L22 10.69V17H24V7L12 2Z" fill="#2563eb"/>
            </svg>
            Engineering Building B
          </p>
          <h1 class="welcome-title">Hello, {{ user.username }}!</h1>
        </div>
        <div class="avatar-wrapper">
          <div class="avatar">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12ZM12 14C9.33 14 4 15.34 4 18V20H20V18C20 15.34 14.67 14 12 14Z" fill="#6b7280"/>
            </svg>
          </div>
          <span class="status-dot"></span>
        </div>
      </div>

      <!-- Action Card -->
      <div class="action-card">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M21 6H3C2.45 6 2 6.45 2 7V17C2 17.55 2.45 18 3 18H21C21.55 18 22 17.55 22 17V7C22 6.45 21.55 6 21 6ZM21 17H3V7H21V17ZM9 13.5C9 12.67 9.67 12 10.5 12H13.5C14.33 12 15 12.67 15 13.5C15 14.33 14.33 15 13.5 15H10.5C9.67 15 9 14.33 9 13.5Z" fill="white"/>
        </svg>
        <div class="action-content">
          <h3>Lapor Kerusakan</h3>
          <p>Found a broken facility? Snap a photo and report it instantly.</p>
        </div>
      </div>

      <!-- Report Summary -->
      <div class="summary-section">
        <div class="summary-header">
          <h2>Report Summary</h2>
          <a href="#" class="view-analytics">View Analytics</a>
        </div>
        <div class="stats-grid">
          <div class="stat-card">
            <div class="stat-number active">{{ stats.active }}</div>
            <div class="stat-label">ACTIVE</div>
          </div>
          <div class="stat-card">
            <div class="stat-number pending">{{ stats.pending }}</div>
            <div class="stat-label">PENDING</div>
          </div>
          <div class="stat-card">
            <div class="stat-number solved">{{ stats.solved }}</div>
            <div class="stat-label">SOLVED</div>
          </div>
        </div>
      </div>

      <!-- Recent Updates -->
      <div class="recent-section">
        <div class="recent-header">
          <h2>Recent Updates</h2>
          <a href="#" class="see-all">See All</a>
        </div>
        <div class="reports-list">
          <div v-for="report in recentReports" :key="report.id" class="report-item">
            <div class="report-image">
              <div class="image-placeholder" :class="`image-${report.image}`">
                <svg v-if="report.image === 'ac'" width="32" height="32" viewBox="0 0 24 24" fill="none">
                  <path d="M22 11H20V4C20 2.9 19.1 2 18 2H6C4.9 2 4 2.9 4 4V11H2V13H4V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V13H22V11ZM18 20H6V4H18V20Z" fill="#374151"/>
                </svg>
                <svg v-else-if="report.image === 'water'" width="32" height="32" viewBox="0 0 24 24" fill="none">
                  <path d="M12 2C9.38 5.03 7 7.79 7 11C7 14.31 9.69 17 13 17C16.31 17 19 14.31 19 11C19 7.79 16.62 5.03 14 2H12Z" fill="#374151"/>
                </svg>
                <svg v-else width="32" height="32" viewBox="0 0 24 24" fill="none">
                  <path d="M7 11H9V13H7V11ZM21 5V19C21 20.1 20.1 21 19 21H5C3.9 21 3 20.1 3 19V5C3 3.9 3.9 3 5 3H19C20.1 3 21 3.9 21 5ZM19 19V5H5V19H19ZM11 13H13V11H11V13ZM15 13H17V11H15V13Z" fill="#374151"/>
                </svg>
              </div>
            </div>
            <div class="report-content">
              <div class="report-title-row">
                <h3>{{ report.title }}</h3>
                <span class="status-badge" :class="getStatusClass(report.status)">{{ report.status }}</span>
              </div>
              <p class="report-location">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                  <path d="M12 2C8.13 2 5 5.13 5 9C5 14.25 12 22 12 22C12 22 19 14.25 19 9C19 5.13 15.87 2 12 2ZM12 11.5C10.62 11.5 9.5 10.38 9.5 9C9.5 7.62 10.62 6.5 12 6.5C13.38 6.5 14.5 7.62 14.5 9C14.5 10.38 13.38 11.5 12 11.5Z" fill="#6b7280"/>
                </svg>
                {{ report.location }}
              </p>
              <p class="report-time">{{ report.time }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom Navigation -->
    <nav class="bottom-nav">
      <button class="nav-item active" @click="navigateToReports">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
          <path d="M10 20V14H14V20H19V12H22L12 3L2 12H5V20H10Z" fill="currentColor"/>
        </svg>
        <span>Home</span>
      </button>
      <button class="nav-item" @click="navigateToReports">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
          <path d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM19 19H5V5H19V19ZM17 12H7V10H17V12ZM13 16H7V14H13V16ZM17 8H7V6H17V8Z" fill="currentColor"/>
        </svg>
        <span>My Reports</span>
      </button>
      <button class="nav-item" @click="navigateToAlerts">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
          <path d="M12 22C13.1 22 14 21.1 14 20H10C10 21.1 10.9 22 12 22ZM18 16V11C18 7.93 16.37 5.36 13.5 4.68V4C13.5 3.17 12.83 2.5 12 2.5C11.17 2.5 10.5 3.17 10.5 4V4.68C7.64 5.36 6 7.92 6 11V16L4 18V19H20V18L18 16Z" fill="currentColor"/>
        </svg>
        <span>Alerts</span>
      </button>
      <button class="nav-item" @click="navigateToProfile">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
          <path d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12ZM12 14C9.33 14 4 15.34 4 18V20H20V18C20 15.34 14.67 14 12 14Z" fill="currentColor"/>
        </svg>
        <span>Profile</span>
      </button>
    </nav>
  </div>
</template>

<style scoped>
.dashboard-page {
  min-height: 100vh;
  background: #f3f4f6;
  padding-bottom: 80px;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
}

.dashboard-container {
  max-width: 420px;
  margin: 0 auto;
  padding: 20px;
}

/* Welcome Card */
.welcome-card {
  background: white;
  border-radius: 16px;
  padding: 24px;
  margin-bottom: 16px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
}

.welcome-content {
  flex: 1;
}

.building-tag {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 11px;
  color: #2563eb;
  font-weight: 500;
  margin: 0 0 8px 0;
  padding: 4px 8px;
  background: #eff6ff;
  border-radius: 12px;
}

.welcome-title {
  font-size: 24px;
  font-weight: 700;
  color: #111827;
  margin: 0;
}

.avatar-wrapper {
  position: relative;
}

.avatar {
  width: 48px;
  height: 48px;
  background: #f3f4f6;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.status-dot {
  position: absolute;
  bottom: 2px;
  right: 2px;
  width: 12px;
  height: 12px;
  background: #10b981;
  border: 2px solid white;
  border-radius: 50%;
}

/* Action Card */
.action-card {
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
  border-radius: 16px;
  padding: 20px;
  margin-bottom: 24px;
  display: flex;
  align-items: center;
  gap: 16px;
  cursor: pointer;
  transition: transform 0.2s;
}

.action-card:hover {
  transform: translateY(-2px);
}

.action-content h3 {
  color: white;
  font-size: 18px;
  font-weight: 600;
  margin: 0 0 4px 0;
}

.action-content p {
  color: rgba(255, 255, 255, 0.9);
  font-size: 13px;
  margin: 0;
  line-height: 1.4;
}

/* Summary Section */
.summary-section {
  margin-bottom: 24px;
}

.summary-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
}

.summary-header h2 {
  font-size: 18px;
  font-weight: 600;
  color: #111827;
  margin: 0;
}

.view-analytics {
  font-size: 13px;
  color: #2563eb;
  text-decoration: none;
  font-weight: 500;
}

.view-analytics:hover {
  text-decoration: underline;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 12px;
}

.stat-card {
  background: white;
  border-radius: 12px;
  padding: 20px 16px;
  text-align: center;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.stat-number {
  font-size: 32px;
  font-weight: 700;
  margin-bottom: 4px;
}

.stat-number.active {
  color: #2563eb;
}

.stat-number.pending {
  color: #f59e0b;
}

.stat-number.solved {
  color: #10b981;
}

.stat-label {
  font-size: 11px;
  font-weight: 600;
  color: #6b7280;
  letter-spacing: 0.5px;
}

/* Recent Section */
.recent-section {
  margin-bottom: 24px;
}

.recent-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
}

.recent-header h2 {
  font-size: 18px;
  font-weight: 600;
  color: #111827;
  margin: 0;
}

.see-all {
  font-size: 13px;
  color: #2563eb;
  text-decoration: none;
  font-weight: 500;
}

.see-all:hover {
  text-decoration: underline;
}

.reports-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.report-item {
  background: white;
  border-radius: 12px;
  padding: 16px;
  display: flex;
  gap: 12px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.report-image {
  flex-shrink: 0;
}

.image-placeholder {
  width: 64px;
  height: 64px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.image-ac {
  background: #f3f4f6;
}

.image-water {
  background: #dbeafe;
}

.image-chair {
  background: #f3f4f6;
}

.report-content {
  flex: 1;
  min-width: 0;
}

.report-title-row {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 8px;
  margin-bottom: 6px;
}

.report-title-row h3 {
  font-size: 15px;
  font-weight: 600;
  color: #111827;
  margin: 0;
}

.status-badge {
  font-size: 11px;
  font-weight: 600;
  padding: 4px 10px;
  border-radius: 12px;
  white-space: nowrap;
}

.status-progress {
  background: #dbeafe;
  color: #1e40af;
}

.status-pending {
  background: #fef3c7;
  color: #92400e;
}

.status-solved {
  background: #d1fae5;
  color: #065f46;
}

.report-location {
  display: flex;
  align-items: center;
  gap: 4px;
  font-size: 13px;
  color: #6b7280;
  margin: 0 0 4px 0;
}

.report-time {
  font-size: 12px;
  color: #9ca3af;
  margin: 0;
}

/* Bottom Navigation */
.bottom-nav {
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  background: white;
  border-top: 1px solid #e5e7eb;
  display: flex;
  justify-content: space-around;
  padding: 8px 0 12px;
  box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
}

.nav-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 4px;
  background: none;
  border: none;
  color: #9ca3af;
  cursor: pointer;
  padding: 8px 12px;
  transition: color 0.2s;
  min-width: 70px;
}

.nav-item.active {
  color: #2563eb;
}

.nav-item:hover {
  color: #2563eb;
}

.nav-item span {
  font-size: 11px;
  font-weight: 500;
}

@media (min-width: 768px) {
  .dashboard-container {
    max-width: 480px;
  }
}
</style>