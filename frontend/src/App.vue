<template>
  <router-view />
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { useAuthStore } from './stores/auth-store';


const authStore = useAuthStore();
// const router = useRouter();

console.log(window.location.hostname);

const loading = ref(false);

onMounted(async () => {
  loading.value = true;
  await authStore.init();
  loading.value = false;
});
</script>
