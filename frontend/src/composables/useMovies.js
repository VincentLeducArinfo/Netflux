import api from "@/api/axios";
import { ref } from "vue";

export function useMovies() {
    const movies = ref([]);

    const movie = ref({});

    const loading = ref(false);

    const error = ref(null);

    const status = ref(null);

    async function fetchMovies() {
        loading.value = true;

        try {
            const response = await api.get("/movies");
            movies.value = response.data.member;
            status.value = response.status;
        } catch (e) {
            error.value = e.response.data;
        } finally {
            loading.value = false;
        }
    }

    async function fetchMovie(id) {
        loading.value = true;

        try {
            const response = await api.get("/movies/" + id);
            movie.value = response.data;
            status.value = response.status;
        } catch (e) {
            error.value = e.response.data;
        } finally {
            loading.value = false;
        }
    }

    async function createMovie(data) {
        try {
            const response = await api.post("/movies", data);
            status.value = response.status;
        } catch (e) {
            error.value = e.response.data;
            console.log(error.value)
        }
    }

    async function updateMovie(id, data) {
        try {
            const response = await api.patch("/movies/" + id, data, {
                headers: {
                    "Content-Type": "application/merge-patch+json"
                }
            });
            status.value = response.status;
        } catch (e) {
            error.value = e.response.data;
        }
    }

    async function deleteMovie(id) {
        try {
            const response = await api.delete("/movies/" + id);
            status.value = response.status;
        } catch (e) {
            error.value = e.response.data;
        }
    }

    return {
        movies,
        movie,
        loading,
        error,
        status,
        fetchMovies,
        fetchMovie,
        createMovie,
        updateMovie,
        deleteMovie
    }
}