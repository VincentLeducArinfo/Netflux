<template>
    <div v-if="!movieLoading && !typesLoading">
        <div
            class="flex flex-col min-h-screen bg-linear-to-r from-purple-600 to-red-600 items-center justify-center py-10">
            <div class="bg-white flex flex-col w-fit items-center text-center p-12 rounded-md">
                <router-link :to="{ name: 'home' }" class="pb-6 font-bold text-3xl">
                    NETFLUX 🎬
                </router-link>
                <h1 class="text-3xl mb-6">{{ h1 }}</h1>
                <form @submit.prevent="validate">
                    <div class="flex flex-col mb-6">
                        <label for="">Titre</label>
                        <input id="" type="text" v-model="titre"
                            class="border-3 border-gray-700 rounded-md p-2 text-center">
                    </div>
                    <div class="flex flex-col mb-6">
                        <label for="">Description</label>
                        <textarea id="" v-model="description"
                            class="border-3 border-gray-700 rounded-md p-2 text-center"></textarea>
                    </div>
                    <div class="flex flex-col mb-12">
                        <label for="">Durée en minutes</label>
                        <input id="" type="number" v-model="duree"
                            class="border-3 border-gray-700 rounded-md p-2 text-center">
                    </div>
                    <div class="flex flex-col mb-12">
                        <label for="">Date de sortie</label>
                        <input id="" type="date" v-model="date"
                            class="border-3 border-gray-700 rounded-md p-2 text-center">
                    </div>
                    <div class="flex flex-col mb-12">
                        <label for="">Type</label>
                        <select name="" id="" v-model="type"
                            class="border-3 border-gray-700 rounded-md p-2 text-center">
                            <option v-for="type in types" :value="'api/types/' + type.id">{{ type.nom }}</option>
                        </select>
                    </div>
                    <div class="flex flex-col mb-12">
                        <label for="">Lien de la bande annonce</label>
                        <input id="" type="url" v-model="url"
                            class="border-3 border-gray-700 rounded-md p-2 text-center">
                    </div>

                    <input type="submit" :value="submit" class="bg-red-600 p-3 rounded-md text-white font-bold hover:cursor-pointer">

                    <p v-for="violation in movieError?.violations" class="text-red-600">{{ violation.message }}</p>
                </form>
            </div>
        </div>
    </div>
    <div v-else
        class="absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2 h-8 w-8 animate-spin rounded-full border-4 border-solid border-current border-e-transparent align-[-0.125em] text-surface motion-reduce:animate-[spin_1.5s_linear_infinite]"
        role="status">
        <span
            class="absolute! -m-px! h-px! w-px! overflow-hidden! whitespace-nowrap! border-0! p-0! [clip:rect(0,0,0,0)]!">Loading...
        </span>
    </div>
</template>

<script setup>
import { useMovies } from '@/composables/useMovies';
import { useTypes } from '@/composables/useTypes';
import { onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';

const titre = ref("");
const duree = ref();
const description = ref("");
const date = ref();
const type = ref();
const url = ref("");

const h1 = ref("");
const submit = ref("");

const h1Ajout = "Ajout d'un film";
const h1Modif = "Modification d'un film";

const id = useRoute().params.id;

const mode = ref("");

const {
    movie,
    error: movieError,
    loading: movieLoading,
    fetchMovie,
    updateMovie,
    createMovie
} = useMovies();

const {
    types,
    loading: typesLoading,
    fetchTypes,
    error: typeError
} = useTypes();

let data = {
    titre: "",
    duree: 0,
    description: "",
    dateSortie: "",
    type: ""
}

onMounted(async () => {
    await fetchTypes();
    console.log(types);

    if (id) {
        mode.value = "edit";

        h1.value = h1Modif;
        submit.value = "Modifier la fiche";

        await fetchMovie(id);

        titre.value = movie.value.titre;
        description.value = movie.value.description;
        duree.value = movie.value.duree;
        date.value = movie.value.dateSortie.slice(0, 10);
        console.log(movie.value.type)
        type.value = 'api/types/' + movie.value.type.id
    } else {
        mode.value = "add";

        h1.value = h1Ajout;
        submit.value = "Ajouter le film";
    }
})

function validate() {
    data = {
        titre: titre.value,
        duree: duree.value,
        description: description.value,
        dateSortie: date.value,
        type: type.value,
        urlBandeAnnonce: url.value
    }
    switch (mode.value) {
        case "edit":
            updateMovie(id, data);
            break;

        case "add":
            createMovie(data);
            break;
    }
}

</script>
