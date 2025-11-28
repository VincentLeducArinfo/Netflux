<template>
    <div class="not-last:border-b-2 p-2 flex flex-row items-center">
        <p class="mr-3 text-lg">{{ user.name }}</p>
        <p>{{ user.email }}</p>
        <p class="mx-3">Rôles :</p>
        <div v-for="role in user.roles" class="flex items-center mr-3">
            <p class="not-last:mr-3">{{ role }}</p>
            <button @click="$emit('removeRole', user.id, user.roles, role)" class="text-white bg-red-600 rounded-md px-2 hover: cursor-pointer">-</button>
        </div>
        <form @submit.prevent="$emit('addRole', user.id, user.roles, newRole)"
            class="border-2 border-gray-700 rounded-md p-1 text-center mr-3 has-focus:border-red-600 flex items-center">
            <input type="text" placeholder="Ajouter un rôle" class="focus:outline-none pl-2" v-model="newRole">
            <input type="submit" value="+" class="text-xl p-1 rounded-md text-black font-bold hover:cursor-pointer">
        </form>
        <button v-if="user.id != connectedUser.id" @click="$emit('deleteUser', user.id)"
            class="hover:cursor-pointer hover:underline">Supprimer le compte</button>
    </div>
</template>

<script setup>
import { ref } from 'vue';


const props = defineProps({
    user: Object,
    connectedUser: Object,
});

const newRole = ref("");

//console.log(props.user.id);
console.log(props.connectedUser);

</script>
