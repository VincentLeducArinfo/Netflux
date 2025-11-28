<template>
  <div class="flex flex-col min-h-screen bg-linear-to-r from-purple-600 to-red-600 items-center justify-center py-10">
    <div class="bg-white flex flex-col w-fit items-center text-center p-12 rounded-md">
      <h1 class="text-3xl mb-6">Changement de mot de passe</h1>
      <form action="" @submit.prevent="validate">
        <div class="flex flex-col">
          <label for="password">Mot de passe actuel</label>
          <input type="password" name="" id="password" v-model="password"
            class="border-3 border-gray-700 rounded-md p-2 text-center">
        </div>
        <div class="flex flex-col my-6">
          <label for="new-password">Nouveau mot de passe</label>
          <input type="password" name="" id="new-password" v-model="newPassword"
            class="border-3 border-gray-700 rounded-md p-2 text-center">
        </div>
        <p v-if="error" class="
        mb-3 text-red-600">{{ error.message }}</p>
        <input type="submit" value="Changer de mot de passe"
          class="bg-red-600 p-3 rounded-md text-white font-bold hover:cursor-pointer">
      </form>
      <router-link :to="{ name: 'home' }" class="mt-12 hover:underline">
        🏠 Retour à l'accueil
      </router-link>
    </div>
  </div>
</template>

<script setup>
import { useUser } from '@/composables/useUser';
import { ref } from 'vue';

const { changeUserPassword, error} = useUser();

const password = ref("");
const newPassword = ref("");

async function validate() {

  const data = {
    oldPassword: password.value,
    password: newPassword.value
  };

  changeUserPassword(data);
}
</script>
