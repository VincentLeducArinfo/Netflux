<template>
    <div v-if="!loading"
        class="flex flex-col min-h-screen bg-linear-to-r from-purple-600 to-red-600 items-center justify-center py-10">
        <div class="flex flex-col text-center bg-white p-12 rounded-md">
            <h1 class="text-3xl mb-6">Paramètres de votre compte</h1>
            <form @submit.prevent="validate" class="flex flex-col">
                <div class="flex flex-col mb-3">
                    <label for="">Nom d'utilisateur</label>
                    <input type="text" v-model="username" class="border-3 border-gray-700 rounded-md p-2 text-center">
                </div>
                <div class="flex flex-col mb-3">
                    <label for="">Adresse Mail</label>
                    <input type="email" v-model="email" class="border-3 border-gray-700 rounded-md p-2 text-center">
                </div>
                <input type="submit" value="Modifier le compte"
                    class="mt-3 bg-red-600 p-3 rounded-md text-white font-bold hover:cursor-pointer">
            </form>
            <router-link :to="{ name: 'changePassword' }" class="mt-12 bg-gray-600 p-3 rounded-md text-white font-bold">
                Changer de mot de passe
            </router-link>
            <router-link :to="{ name: 'home' }" class="bg-blue-600 p-3 rounded-md text-white font-bold mt-12">
                Retour à l'accueil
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
import { useUser } from '@/composables/useUser';
import { onMounted, ref } from 'vue';
const { user, fetchUser, updateUser, loading } = useUser();

const username = ref("");
const email = ref("");


onMounted(async () => {
    await fetchUser();

    console.log(user.value);

    username.value = user.value.name;
    email.value = user.value.email;
});

function validate() {
    const data = {
        email: email.value,
        name: username.value
    };

    updateUser(data);
}

</script>
