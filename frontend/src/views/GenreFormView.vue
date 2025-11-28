<template>
    <div class="flex flex-col min-h-screen bg-linear-to-r from-purple-600 to-red-600 items-center justify-center py-10">
        <div class="flex flex-col text-center bg-white p-12 rounded-md">
            <h1 class="text-3xl mb-6">{{ h1 }}</h1>
            <form @submit.prevent="validate">
                <div class="flex flex-col mb-3">
                    <label for="genre-name">Nom du genre</label>
                    <input id="genre-name" type="text" class="border-3 border-gray-700 rounded-md p-2 text-center"
                        v-model="nom">
                </div>
                <input class="bg-red-600 p-3 rounded-md text-white font-bold" type="submit" :value="submit">
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useGenres } from '@/composables/useGenres';
import { useRoute } from 'vue-router';
import router from '@/router';

const { createGenre, updateGenre, fetchGenre, genre } = useGenres();

const nom = ref("");

const id = useRoute().params.id;

const mode = ref("");

const submit = ref("");

const h1 = ref("");

onMounted(async () => {
    if (id) {
        mode.value = "edit";

        h1.value = "Modifier un Genre";
        submit.value = "Modifier le genre";

        await fetchGenre(id);

        nom.value = genre.value.nom;
    } else {
        mode.value = "add";

        h1.value = "Ajouter un genre";
        submit.value = "Ajouter le genre";
    }
})

function validate() {
    const data = {
        nom: nom.value,
    }
    switch (mode.value) {
        case "edit":
            updateGenre(id, data);
            break;

        case "add":
            createGenre(data);
            break;
    }
    router.push({ name: 'genres' });
}

</script>
