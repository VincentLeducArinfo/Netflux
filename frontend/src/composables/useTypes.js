import api from "@/api/axios";
import { ref } from "vue";

export function useTypes() {
    const types = ref([]);
    const typesError = ref(null);
    const loading = ref(false);
    const status = ref(null);

    async function fetchTypes() {
        loading.value = true;
        try {
            const response = await api.get("/types");
            types.value =  response.data.member;
        } catch (e) {
            typesError.value = e.message;
        } finally{
            loading.value = false;
        }
    } 

    return {
        types,
        typesError,
        status,
        loading,
        fetchTypes
    }
}