<template>
    <div v-if="!loading">
        <div class="flex flex-row items-center mt-3 mb-3">
            <router-link :to="{ name: 'home' }" class="hover:underline">
                🏠 Retour à l'accueil
            </router-link>
            <h1 class="text-3xl text-center ml-130">Gérer les utilisateurs</h1>
        </div>
        <div class="mt-3 mb-10">
            <User v-for="user in users" :key="user.id" :user="user" :connected-user="connectedUser"
                @delete-user="deleteUserAndFetch" @add-role="addRole" @remove-role="removeRole" />
        </div>
        <p v-if="rolesError" class="text-center text-red-600">{{ rolesError }}</p>
    </div>
</template>

<script setup>
import User from '@/components/User.vue';
import { useUser } from '@/composables/useUser';
import { onMounted, ref } from 'vue';

const { fetchUsers, fetchUser, user: connectedUser, users, loading, deleteUser, updateUserRoles } = useUser();

const rolesError = ref("");

onMounted(() => {
    fetchUsers();
    fetchUser();
});

function deleteUserAndFetch(id) {
    deleteUser(id);
    fetchUsers();
}

async function addRole(id, roles, role) {
    if (!roles.includes(role)) {
        roles.push(role);

        const data = {
            roles: roles
        }

        await updateUserRoles(id, data);

        rolesError.value = "";
    } else {
        rolesError.value = "L'utilisateur à déjà ce rôle";
    }
}

async function removeRole(id, roles, role) {

    const data = {
        roles: roles.filter(r => r != role)
    }

    await updateUserRoles(id, data);
    fetchUsers();
}


</script>
