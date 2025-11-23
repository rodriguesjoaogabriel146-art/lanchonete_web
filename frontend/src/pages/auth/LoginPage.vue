<template>
    <div class="">
        <q-input
            type="email"
            label="Email"
            v-model="email"
            filled
            dense
        />
        <q-input
            type="password"
            label="senha"
            v-model="password"
            filled
            dense
        />

        <q-btn color="primary" icon="send" label="Save" @click="login" />
    </div>
</template>

<script setup>
import { useAuthStore } from 'src/stores/auth-store';
import { ref } from 'vue';
import { useRouter } from 'vue-router';


const email = ref("");
const password = ref("");
const error = ref("");
const loading = ref("");

const auth = useAuthStore();
const router = useRouter();

const login = async () => {
    loading.value = true;
    error.value = "";

    try {
        await auth.doLogin({
            email: email.value,
            password: password.value,
        });

        router.push("/")
    } catch (err) {
        error.value = "E-mail ou senha inválidos";
        console.log("erro no login", err);
    }
}

</script>