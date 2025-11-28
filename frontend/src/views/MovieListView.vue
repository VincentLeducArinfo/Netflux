<template>
  <div>
    <div class="flex flex-row items-center mt-3 mb-3">
      <router-link :to="{ name: 'home' }" class="hover:underline">
        🏠 Retour à l'accueil
      </router-link>
      <h1 class="text-3xl text-center ml-100">Voici notre catalogue de films et séries</h1>
    </div>

    <MovieList />
  </div>
</template>

<script setup>
import router from '@/router';
import MovieList from '@/components/MovieList.vue';

// if(!localStorage.getItem("token")){
//   router.push({name: 'login'});
// }


</script>
