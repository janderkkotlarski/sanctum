<script setup lang="ts">
import { ref } from 'vue';
import axios from 'axios';
import { getRequest, postRequest } from '../../../services/http';

const user = ref();

const failed = ref();

const submitData = ref(
    { email: "", password: "" }
);

const handleSubmit = async () => {
    // the first relative address needs to match the first name in the corresponding route
    const { data } = await postRequest(`/signin`, submitData.value);
    if (!data) {
        failed.value = "Neen";
        return;
    }

    failed.value = "Ja";
    user.value = data;
}

const logger = ref();

const loggerTester = async() => {
    logger.value = await getRequest(`/user`);
}

</script>

<template>
    <form @submit.prevent="handleSubmit">
        <label>Email</label>
        <input v-model="submitData.email" type="text" />   
        
        <br />
    
        <label>Wachtwoord</label>
        <input v-model="submitData.password" type="password" />

        <br />

        <button type="submit">Opslaan</button>
    </form>

    <br />

    User type: {{ typeof user }} || login data: {{ user }}

    <br />

    Lukt het door sturen van inloggegevens? {{ failed }}

    <br />

    Tested axios: {{ tested }}

    <br />
    <br />

    <button @click="loggerTester">Ingelogd?</button>

    <br />

    Gebruiker: {{ logger }}
</template>