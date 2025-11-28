<template>
  <div>
    <div class="flex flex-row items-center mt-3 mb-3">
      <router-link :to="{ name: 'home' }" class="hover:underline">
        🏠 Retour à l'accueil
      </router-link>
      <h1 class="text-3xl text-center ml-130">Gerer les genres</h1>
    </div>
    <div class="mt-3 mb-10">
      <Genre v-for="genre in genres" :key="genre.id" :genre="genre" />
    </div>
    <router-link :to="{name: 'addGenre'}" class="bg-blue-600 p-3 rounded-md text-white font-bold ml-3">
      Créer un nouveau genre
    </router-link>
  </div>
</template>

<script setup>
import Genre from '@/components/Genre.vue';
import { onMounted, ref } from 'vue';
import { useGenres } from '@/composables/useGenres';

const { genres, fetchGenres } = useGenres();

onMounted(async () => {
  await fetchGenres();
});
</script>
