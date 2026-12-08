<script setup lang="ts">
import { ref } from 'vue';

import { getRequest } from '../../../services/http';

const users = ref();

const getUsers = async () => {
    const {data} = await getRequest(`/users`);
    if (!data) return;
    users.value = data;
}

getUsers();

</script>

<template>
    <br />

    <h3>Testpagina om te testen of de gebruikers en hun data echt opgehaald kunnen worden.</h3>
    
    <br />

    <div v-for="user in users" :key="user.id">{{ user }}</div>

    
</template>