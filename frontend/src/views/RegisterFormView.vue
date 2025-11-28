<template>
    <div>
        <div
            class="flex flex-col min-h-screen bg-linear-to-r from-purple-600 to-red-600 items-center justify-center py-10">
            <div class="bg-white flex flex-col w-fit items-center text-center p-12 rounded-md">
                <router-link :to="{ name: 'home' }" class="pb-6 font-bold text-3xl">
                    NETFLUX 🎬
                </router-link>
                <h1 class="text-3xl mb-6">Créez votre compte</h1>
                <form @submit.prevent="validate">
                    <div class="flex flex-col mb-6">
                        <label for="email">Email</label>
                        <input id="email" type="email" v-model="email"
                            class="border-3 border-gray-700 rounded-md p-2 text-center">
                    </div>
                    <div class="flex flex-col mb-12">
                        <label for="username">Nom d'utilisateur</label>
                        <input id="username" type="text" v-model="username"
                            class="border-3 border-gray-700 rounded-md p-2 text-center">
                    </div>
                    <div class="flex flex-col mb-6">
                        <label for="password">Mot de passe</label>
                        <input id="password" type="password" v-model="mdp"
                            class="border-3 border-gray-700 rounded-md p-2 text-center">
                    </div>
                    <div class="flex flex-col mb-12">
                        <label for="confirm-password">Confirmer le mot de passe</label>
                        <input id="confirm-password" type="password" v-model="confirmMdp"
                            class="border-3 border-gray-700 rounded-md p-2 text-center">
                    </div>
                    <button type="submit"
                        class="bg-red-600 p-3 rounded-md text-white font-bold hover:cursor-pointer">S'inscrire</button>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useUser } from '@/composables/useUser';
import router from '@/router';
import { useUserStore } from '@/stores/user';

const auth = useUserStore();

const { createUser, error } = useUser();

const email = ref("");
const username = ref("");
const mdp = ref("");
const confirmMdp = ref("");

async function validate() {
    if (mdp.value == confirmMdp.value) {
        const data = {
            email: email.value,
            name: username.value,
            password: mdp.value
        }
        await createUser(data);

        if (!error.value) {
            await auth.login(email.value, mdp.value);

            router.push({ name: 'home' });
        }
    }
}
</script>
