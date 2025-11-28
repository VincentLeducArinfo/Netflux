<template>
    <div>
        <div v-if="loading"
            class="absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2 h-8 w-8 animate-spin rounded-full border-4 border-solid border-current border-e-transparent align-[-0.125em] text-surface motion-reduce:animate-[spin_1.5s_linear_infinite]"
            role="status">
            <span
                class="absolute! -m-px! h-px! w-px! overflow-hidden! whitespace-nowrap! border-0! p-0! [clip:rect(0,0,0,0)]!">Loading...
            </span>
        </div>
        <p v-else-if="error">{{ error }}</p>
        <div v-else class="flex flex-col">
            <div class="ml-3 flex flex-row items-center">
                <div class=" mr-3">
                    <label for="selectType" class="mr-1">Format :</label>
                    <select name="" id="selectType" v-model="selectedType" class="border-2 border-gray-700 rounded-md p-1 hover:cursor-pointer">
                        <option value="all">Tous</option>
                        <option value="Film">Film</option>
                        <option value="Série">Série</option>
                    </select>
                </div>
                <div class="mr-3">
                    <label for="selectGenre" class="mr-1">Genre :</label>
                    <select name="" id="selectGenre" v-model="selectedGenre" class="border-2 border-gray-700 rounded-md p-1 hover:cursor-pointer">
                        <option value="all">Tous</option>
                        <option v-for="genre in genres" :value="genre.nom">{{ genre.nom }}</option>
                    </select>
                </div>
                <div>
                    <input type="search" name="" id="searchbar" placeholder="Rechercher" v-model="search"
                        class="border-2 border-gray-700 rounded-md p-1 text-center">
                </div>
            </div>
            <div class="flex flex-row flex-wrap">
                <div v-for="movie in filteredMovies" :key="movie.id">
                    <Movie :movie="movie" :user="user" @refresh-user="fetchUser"/>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';

import { useMovies } from '@/composables/useMovies';
import Movie from './Movie.vue';
import { useGenres } from '@/composables/useGenres';
import { useUser } from '@/composables/useUser';

const { movies, error, loading, status, fetchMovies } = useMovies();

const { user, fetchUser} = useUser();

const { genres, fetchGenres } = useGenres();

const selectedType = ref("all");
const selectedGenre = ref("all");
const search = ref("");

const filteredMovies = computed(filterMovies);

function filterMovies() {
    let moviesByType = [];
    let moviesByGenre = [];
    let moviesBySearch = [];

    // Filtrage par type
    if (selectedType.value == "all") {
        moviesByType = movies.value;
    } else {
        moviesByType = movies.value.filter((movie) => {
            return movie.type.nom == selectedType.value;
        });
    }

    // Filtrage par genre
    if (selectedGenre.value == "all") {
        moviesByGenre = moviesByType;
    } else {
        moviesByGenre = moviesByType.filter((movie) => {
            const movieGenres = movie.genres.map(genre => genre.nom);

            return movieGenres.includes(selectedGenre.value);
        });
    }

    // Filtrage par recherche (titre)
    if (!search.value) {
        moviesBySearch = moviesByGenre;
    } else {
        moviesBySearch = moviesByGenre.filter((movie) => {
            return movie.titre.toUpperCase().includes(search.value.toUpperCase());
        })
    }

    return moviesBySearch;
}

onMounted(async () => {
    fetchMovies();
    fetchGenres();
    await fetchUser();
    console.log(user.value);

});
</script>
