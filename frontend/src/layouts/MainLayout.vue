<template>
  <q-layout view="lHh Lpr lFf">
    <q-header elevated>
      <q-toolbar>
        <q-btn flat dense round icon="menu" aria-label="Menu" @click="toggleLeftDrawer" />
        <q-toolbar-title>Quasar App</q-toolbar-title>

        <q-btn
          class="ml-4"
          color="white"
          dense
          flat
          round
          icon="logout"
          @click="handleLogout"
        >
          <q-tooltip class="text-sm">Sair</q-tooltip>
        </q-btn>
      </q-toolbar>
    </q-header>

    <q-drawer v-model="leftDrawerOpen" show-if-above bordered>
      <q-list>
        <q-item-label header> Navegação </q-item-label>

        <!-- usa v-bind para passar as props corretas -->
        <EssentialLink
          v-for="link in filteredLinks"
          :key="link.title"
          v-bind="link"
        />
      </q-list>
    </q-drawer>

    <q-page-container>
      <router-view />
    </q-page-container>
  </q-layout>
</template>

<script setup>
import { computed, ref } from 'vue'
import EssentialLink from 'components/EssentialLink.vue'
import { useAuthStore } from 'src/stores/auth-store'
import { useRouter } from 'vue-router';

const leftDrawerOpen = ref(false)

const filteredLinks = computed(() =>
  linksList.filter(link => link.roles.includes(authStore.user.role))
)

// auth
const authStore = useAuthStore();
const { doLogout } = useAuthStore()
const router = useRouter()

function handleLogout() {
  doLogout()
  router.push('/login')
}

function toggleLeftDrawer() {
  leftDrawerOpen.value = !leftDrawerOpen.value
}


const linksList = [
  {
    title: 'Home',
    caption: 'Página inicial',
    icon: 'home',
    to: '/',
    roles: ['admin', 'user']
  },
  {
    title: 'Pedidos',
    caption: 'Gerenciar pedidos',
    icon: 'shopping_cart',
    to: '/pedidos',
    roles: ['admin', 'user']
  },
]
</script>
