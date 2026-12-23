<script setup lang="ts">
import { RouterView } from 'vue-router'
import { useUserStore } from '@stores/userStore'
import { onMounted } from 'vue'

const userStore = useUserStore()

onMounted(() => {
    userStore.getAuthUser()
})
</script>

<template>
    <RouterView />
</template>

<style scoped></style>