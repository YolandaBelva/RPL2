import { createRouter, createWebHistory } from "vue-router";

import Login from "../views/Login.vue";
import MahasiswaDashboard from "../views/mahasiswa/Dashboard.vue";
import TeknisiDashboard from "../views/teknisi/Dashboard.vue";    

const routes = [
  {
    path: "/login",
    name: "Login",
    component: Login,
    meta: { requiresAuth: false }
  },
  {
    path: "/",
    redirect: () => {
      const token = localStorage.getItem("token");
      const role = localStorage.getItem("role");
      if (token && role === "mahasiswa") {
        return "/mahasiswa/dashboard";
      } else if (token && role === "teknisi") {
        return "/teknisi/dashboard";
      }
      return "/login";
    }
  },
  {
    path: "/mahasiswa/dashboard",
    name: "MahasiswaDashboard",
    component: MahasiswaDashboard,
    meta: { requiresAuth: true, role: "mahasiswa" }
  },
  {
    path: "/teknisi/dashboard",
    name: "TeknisiDashboard",
    component: TeknisiDashboard,
    meta: { requiresAuth: true, role: "teknisi" }
  },
  {
    path: "/:pathMatch(.*)*",
    redirect: "/"
  }
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to, _, next) => {
  const token = localStorage.getItem("token");
  const role = localStorage.getItem("role");
  const requiresAuth = to.meta.requiresAuth;
  const requiredRole = to.meta.role;

  if (to.path === "/login" && token) {
    next({
      name: role === "mahasiswa" ? "MahasiswaDashboard" : "TekniziDashboard",
      replace: true
    });
  } else if (requiresAuth && !token) {
    next({ path: "/login", replace: true });
  } else if (requiresAuth && requiredRole && role !== requiredRole) {
    next({ path: "/login", replace: true });
  } else {
    next();
  }
});

export default router;
