import api from "@/api/axios";
import { ref } from "vue";

export function useGenres() {
    const genres = ref([]);
    const genre = ref({});
    const genresError = ref(null);

    async function fetchGenres() {
        try {
            const response = await api.get("/genres");
            genres.value = response.data.member;
        } catch (e) {
            genresError.value = e.message;
        }
    }

    async function fetchGenre(id) {
        try{
            const response = await api.get("/genres/" + id);
            genre.value = response.data;
        } catch (e) {
            genresError.value = e.message;
        }
    }

    async function createGenre(data) {
        try{
            const response = await api.post("/genres", data);
        } catch (e) {
            genresError.value = e.message;
        }
    }

    async function updateGenre(id, data) {
        try{
            const response = await api.patch("/genres/" + id, data, {
                headers: {
                    "Content-Type": "application/merge-patch+json"
                }
            });
        } catch (e) {
            genresError.value = e.message;
        }
    }

    async function deleteGenre(id) {
        try {
            const response = await api.delete("/genres/" + id);
        } catch (e) {
            genresError.value = e.message;
        }
    }

    return {
        genres,
        genre,
        fetchGenres,
        fetchGenre,
        deleteGenre,
        createGenre,
        updateGenre
    }
}