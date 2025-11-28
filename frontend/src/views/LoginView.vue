<template>
    <div class="flex flex-col min-h-screen bg-linear-to-r from-purple-600 to-red-600 items-center justify-center py-10">
        <div class="bg-white flex flex-col w-fit items-center text-center p-12 rounded-md">
            <router-link :to="{ name: 'home' }" class="pb-6 font-bold text-3xl">
                NETFLUX 🎬
            </router-link>
            <h1 class="text-3xl mb-6">Connectez-vous</h1>
            <form @submit.prevent="validate">
                <div class="flex flex-col mb-6">
                    <label for="email">Email</label>
                    <input id="email" type="email" v-model="email"
                        class="border-3 border-gray-700 rounded-md p-2 text-center">
                </div>
                <div class="flex flex-col mb-12">
                    <label for="password">Mot de passe</label>
                    <input id="password" type="password" v-model="mdp"
                        class="border-3 border-gray-700 rounded-md p-2 text-center">
                </div>
                <button type="submit"
                    class="bg-red-600 p-3 rounded-md text-white font-bold hover:cursor-pointer">Connexion</button>
            </form>
            <p class="mt-6">Si vous n'avez pas de compte,</p>
            <router-link :to="{name: 'register'}" class="text-blue-600">
                Inscrivez-vous !
            </router-link>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useUserStore } from '@/stores/user';
import router from '@/router';

const email = ref("");
const mdp = ref("");

const store = useUserStore();

async function validate() {
    await store.login(email.value, mdp.value);
    router.push({ name: 'home' });
}
</script>
