<template>
  <div v-if="!loading" class="flex flex-col items-center justify-center h-screen">
    <h1 v-if="!isLoggedIn" class="text-6xl">Bienvenue sur Netflux !</h1>
    <h1 v-else class="text-6xl">Bienvenue sur Netflux, {{ user.name }}</h1>
    <p class="m-6 text-xl">Ici, vous aurez des films et des séries à regarder pour le restant de vos jours 🎬</p>

    <div v-if="isLoggedIn" class="flex flex-col text-center">
      <router-link :to="{ name: 'catalogue' }" class="bg-red-600 p-3 rounded-md text-white font-bold">
        Découvrir notre catalogue
      </router-link>

      <div v-if="user.roles.includes('ROLE_ADMIN')" class="mt-10 flex flex-col">
        <router-link :to="{ name: 'addMovie' }" class="bg-blue-600 p-3 rounded-md text-white font-bold">
          Ajouter un film
        </router-link>
        <router-link :to="{ name: 'genres' }" class="bg-blue-600 p-3 rounded-md text-white font-bold mt-3">
          Gérer les genres
        </router-link>
        <router-link :to="{ name: 'users' }" class="bg-blue-600 p-3 rounded-md text-white font-bold mt-3">
          Gérer les utilisateurs
        </router-link>
      </div>

      <router-link :to="{ name: 'userSettings' }"
        class="bg-gray-600 mt-10 p-2 rounded-md text-white font-bold cursor-pointer">
        Paramètres de votre compte
      </router-link>
      <button @click="store.logout()" class="bg-gray-600 mt-3 p-2 rounded-md text-white font-bold cursor-pointer">
        Déconnexion
      </button>
    </div>
    <div v-else class="flex flex-col text-center">
      <router-link :to="{ name: 'login' }" class="bg-red-600 p-3 rounded-md text-white font-bold">
        Connexion
      </router-link>
      <router-link :to="{ name: 'register' }" class="bg-red-600 mt-3 p-3 rounded-md text-white font-bold">
        Créer un compte
      </router-link>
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
import { onMounted, ref } from 'vue';
import { useUserStore } from '@/stores/user';
import { useUser } from '@/composables/useUser';
const store = useUserStore();

const { user, fetchUser, loading } = useUser();

const isLoggedIn = ref(false);

onMounted(()=>{
  if (localStorage.getItem("token")) {
  isLoggedIn.value = true;

  fetchUser();
}
});


</script>
