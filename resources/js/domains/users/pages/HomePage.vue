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

    Testpagina om te testen of de gebruikers en hun data echt opgehaald kunnen worden.
    
    <br />

    <h1>{{ users }}</h1>
</template>