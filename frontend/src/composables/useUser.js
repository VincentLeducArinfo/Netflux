import api from "@/api/axios";
import { ref } from 'vue';

export function useUser() {
    const user = ref({});
    const users = ref([]);
    const error = ref(null);
    const loading = ref(false);
    const status = ref(null);

    async function fetchUsers() {
        loading.value = true;
        try {
            const response = await api.get("/users");
            users.value = response.data.member;
            status.value = response.data;
        } catch (e) {
            error.value = e.response.data;
        } finally {
            loading.value = false;
        }
    }

    async function fetchUser() {
        loading.value = true;
        try {
            const response = await api.get("/me");
            user.value = response.data;
            status.value = response.status;
        } catch (e) {
            error.value = e.response.data;
        } finally {
            loading.value = false;
        }
    }

    async function updateUser(data) {
        try {
            const response = await api.patch("/me", data, {
                headers: {
                    "Content-Type": "application/merge-patch+json"
                }
            });
            status.value = response.status;
        } catch (e) {
            error.value = e.response.data;
        }
    }

    async function changeUserPassword(data) {
        try {
            const response = await api.patch("/changepassword", data, {
                headers: {
                    "Content-Type": "application/merge-patch+json"
                }
            });
            status.value = response.status;
        } catch (e) {
            error.value = e.response.data;
        }
    }

    async function createUser(data) {
        try {
            const response = await api.post("/register", data);
            status.value = response.status;
        } catch (e) {
            error.value = e.response.data;
        }

    }

    async function addFavorite(movieIRI) {
        try {
            const response = await api.patch("/me", { newFavorite: movieIRI }, {
                headers: {
                    "Content-Type": "application/merge-patch+json"
                }
            });
            status.value = response.status;
        } catch (e) {
            error.value = e.response.data;
        }
    }

    async function removeFavorite(movieIRI) {
        try {
            const response = await api.patch("/me", { oldFavorite: movieIRI }, {
                headers: {
                    "Content-Type": "application/merge-patch+json"
                }
            });
            status.value = response.status;
        } catch (e) {
            error.value = e.response.data;
        }
    }

    async function deleteUser(id) {
        try {
            const response = await api.delete("/users/" + id);
            status.value = response.status;
        } catch (e) {
            error.value = e.response.data;
        }
    }

    async function updateUserRoles(id, data) {
        try {
            const response = await api.patch("/users/" + id, data, {
                headers: {
                    "Content-Type": "application/merge-patch+json"
                }
            });
            status.value = response.status;
        } catch (e) {
            error.value = e.response.data;
        }
    }

    return {
        user,
        users,
        error,
        loading,
        status,
        fetchUsers,
        fetchUser,
        updateUser,
        changeUserPassword,
        createUser,
        addFavorite,
        removeFavorite,
        deleteUser,
        updateUserRoles,
    }
}