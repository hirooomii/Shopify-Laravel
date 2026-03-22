<template>
  <div class="dashboard">
    <h1>Welcome to your Dashboard 🎉</h1>
    <p>You are connected to Shopify.</p>
    <button @click="logout">Logout</button>
  </div>
</template>

<script setup>
import axios from 'axios'
import { useRouter } from 'vue-router'

const router = useRouter()

async function logout() {
  const res = await axios.post('/auth/logout')
  window.location.href = res.data.redirect
}
</script>