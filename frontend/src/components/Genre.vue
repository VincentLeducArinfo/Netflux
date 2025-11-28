<template>
  <div class="not-last:border-b-2 p-2 flex flex-row items-center">
    <p class="mr-3 text-lg">{{ genre.nom }}</p>
    <router-link :to="{name: 'updateGenre', params: {id: genre.id}}" class="mr-3 hover:cursor-pointer hover:underline">
      Renommer
    </router-link>
    <button class="hover:cursor-pointer hover:underline" @click="deleteRefresh(genre.id)">Supprimer</button>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useGenres } from '@/composables/useGenres';

const { deleteGenre } = useGenres();

const feature = ref();

const props = defineProps({
    genre: Object
});

async function deleteRefresh(id){
    await deleteGenre(id);
    location.reload();
}
</script>