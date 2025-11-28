<template>
    <div class="bg-black min-h-screen flex flex-col items-center justify-center">
        <h1 class="text-3xl text-white">{{ movie.titre }}</h1>
        <iframe v-if="movie.urlBandeAnnonce" width="1300" height="700" :src="movie.urlBandeAnnonce"
            title="YouTube video player" frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>

        </iframe>
        <iframe v-else width="1300" height="700" src="https://www.youtube.com/embed/CQQ4f_oDZSI?si=_UeBwPtZtGAhyVZF"
            title="YouTube video player" frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>

        <router-link :to="{ name: 'catalogue' }" class="bg-blue-600 p-3 rounded-md text-white font-bold ml-3">
            Retour au catalogue
        </router-link>
    </div>
</template>

<script setup>
import { useMovies } from '@/composables/useMovies';
import router from '@/router';
import { onMounted } from 'vue';

const { fetchMovie, movie } = useMovies();

onMounted(() => {
    fetchMovie(router.currentRoute.value.params.id);
})
</script>
