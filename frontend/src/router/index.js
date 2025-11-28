import { createRouter, createWebHistory } from "vue-router";
import HomeView from "@/views/HomeView.vue";
import MovieListView from "@/views/MovieListView.vue";
import LoginView from "@/views/LoginView.vue";
import MovieFormView from "@/views/MovieFormView.vue";
import GenresDashboardView from "@/views/GenresDashboardView.vue";
import GenreFormView from "@/views/GenreFormView.vue";
import UserSettingsView from "@/views/UserSettingsView.vue";
import PasswordFormView from "@/views/PasswordFormView.vue";
import RegisterFormView from "@/views/RegisterFormView.vue";
import UsersDashboardView from "@/views/UsersDashboardView.vue";
import MovieView from "@/views/MovieView.vue";
import { useUser } from "@/composables/useUser";
import { useUserStore } from "@/stores/user";

const { fetchUser, user } = useUser();

const routes = [
    { path: "/", name: "home", component: HomeView },
    { path: "/catalogue", name: "catalogue", component: MovieListView, meta: { requiresAuth: true } },
    { path: "/register", name: "register", component: RegisterFormView },
    { path: "/login", name: "login", component: LoginView },
    { path: "/addmovie", name: "addMovie", component: MovieFormView, meta: { requiresAuth: true, requiresAdmin: true } },
    { path: "/updatemovie/:id", name: "updateMovie", component: MovieFormView, meta: { requiresAuth: true, requiresAdmin: true } },
    { path: "/genres", name: "genres", component: GenresDashboardView, meta: { requiresAuth: true, requiresAdmin: true } },
    { path: "/addgenre", name: "addGenre", component: GenreFormView, meta: { requiresAuth: true, requiresAdmin: true } },
    { path: "/updategenre/:id", name: "updateGenre", component: GenreFormView, meta: { requiresAuth: true, requiresAdmin: true } },
    { path: "/usersettings", name: "userSettings", component: UserSettingsView, meta: { requiresAuth: true } },
    { path: "/changepassword", name: "changePassword", component: PasswordFormView, meta: { requiresAuth: true } },
    { path: "/users", name: "users", component: UsersDashboardView, meta: { requiresAuth: true, requiresAdmin: true } },
    { path: "/movie/:id", name: "movie", component: MovieView, meta: { requiresAuth: true } }
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

router.beforeEach(async (to, from, next) => {
    const auth = useUserStore();

    if (to.meta.requiresAuth && !auth.token) {
        return next("/login");
    }

    // Si la route nécessite un rôle admin
    if (to.meta.requiresAdmin) {
        await fetchUser();
        // Vérifie si l'utilisateur est admin
        const isAdmin = user?.value.roles?.includes('ROLE_ADMIN');
        if (!isAdmin) {
            // Redirige vers home ou page d'erreur
            return next("/")
        }
    }

    next();
});

export default router;