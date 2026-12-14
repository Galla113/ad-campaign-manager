<script setup>
import { RouterLink, RouterView } from 'vue-router'
</script>

<template>
  <header class="topbar">
    <strong>Gestor de campañas</strong>
    <nav>
      <RouterLink to="/">Inventario</RouterLink>
      <RouterLink to="/campaigns">Campañas</RouterLink>
    </nav>
  </header>

  <main class="container">
    <RouterView />
  </main>
</template>