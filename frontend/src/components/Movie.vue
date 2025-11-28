<template>
    <div class="w-md bg-gray-300 rounded-xl m-2 p-5">
        <router-link class="font-bold text-xl" :to="{name: 'movie', params: {id: movie.id}}">{{ movie.titre }}</router-link>
        <span v-if="!user.favorites?.includes('/api/movies/' + movie.id)" class="text-gray-700 hover:cursor-pointer"
            @click="addFavoriteAndEmit('/api/movies/' + movie.id)"> ♥</span>
        <span v-else class="text-red-600 hover:cursor-pointer" @click="removeFavoriteAndEmit('/api/movies/' + movie.id)"> ♥</span>
        <p class="mb-2">{{ movie.description }}</p>
        <p>Format : {{ movie.type.nom }}</p>
        <p>Durée : {{ movie.duree }} minutes</p>
        <p>Sorti le {{ date }}</p>
        <router-link v-if="user.roles?.includes('ROLE_ADMIN')" :to="{ name: 'updateMovie', params: { id: props.movie.id } }"
            class="mt-2 hover:underline font-bold">
            Modifier la fiche
        </router-link>
        <button v-if="user.roles?.includes('ROLE_ADMIN')" @click="deleteRefresh(props.movie.id)"
            class="ml-2 hover:underline font-bold hover:cursor-pointer">
            Supprimer la fiche
        </button>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { useUserStore } from '@/stores/user';
import { useMovies } from '@/composables/useMovies';
import { useUser } from '@/composables/useUser';

const emit = defineEmits(['refreshUser']);

const { deleteMovie } = useMovies();

const { addFavorite, removeFavorite } = useUser();

const store = useUserStore();

const props = defineProps({
    movie: Object,
    user: Object
});

// console.log(props.user);

const date = ref("");
date.value = new Date(props.movie.dateSortie);

const options = {
    weekday: "long",
    year: "numeric",
    month: "long",
    day: "numeric",
};

date.value = date.value.toLocaleDateString("fr-FR", options);

async function deleteRefresh(id) {
    await deleteMovie(id);
    location.reload();
}

function removeFavoriteAndEmit(movieIRI){
    removeFavorite(movieIRI);
    emit('refreshUser');
}
function addFavoriteAndEmit(movieIRI){
    addFavorite(movieIRI);
    emit('refreshUser');
}
</script>
