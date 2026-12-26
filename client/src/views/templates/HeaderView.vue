<script setup lang="ts">
import { RouterLink } from 'vue-router'
import { useUserStore } from '@stores/userStore'

const { collide } = defineProps<{
    collide: boolean
}>()

const userStore = useUserStore()
</script>

<template>
    <header :style="{ height: collide ? '70px' : '85px' }">
        <div class="header_wrapper">
            <RouterLink to="/">
                <img
                    alt="Coffee house logo"
                    class="logo"
                    src="@assets/images/logo.webp"
                />
            </RouterLink>

            <nav class="nav_wrapper">
                <RouterLink to="/">Menu</RouterLink>
                <RouterLink to="/about">About</RouterLink>
                <RouterLink to="/gallery">Gallery</RouterLink>
                <RouterLink to="/delivery">Delivery</RouterLink>
                <RouterLink to="/bonuses">Bonuses</RouterLink>
                <RouterLink to="/contacts">Contacts</RouterLink>
            </nav>

            <div class="header_buttons">
                <RouterLink to="" @click.prevent>Cart</RouterLink>
                
                <div class="profile_buttons">
                    <RouterLink to="/profile" v-if="userStore.id">Profile</RouterLink>
                    <div v-else class="login_wrapper">
                        <RouterLink to="/signup">Sign Up</RouterLink>
                        <RouterLink to="/login">Login</RouterLink>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>

<style scoped>
    header {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 85px;
        transition: all 0.4s var(--transition);
        z-index: 1;

        background-color: var(--vt-c-black);
        box-shadow: 0 2px 4px var(--vt-c-black);
        padding: 10px 20px;

        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .logo {
        width: 100px;
        height: auto;
        padding: 10px;
    }
    .header_wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        height: 100%;
    }
    .nav_wrapper, 
    .nav_wrapper > a, 
    .header_buttons, 
    .header_buttons > a,
    .profile_buttons,
    .profile_buttons > a,
    .login_wrapper,
    .login_wrapper > a {
        display: flex;
        height: stretch;
        gap: 10px;
        align-items: center;
    }
    .nav_wrapper > a:hover,
    .header_buttons > a:hover,
    .profile_buttons > a:hover,
    .login_wrapper > a:hover {
        border-bottom: 2px solid var(--vt-c-accent);
    }
    .header_buttons {
        display: flex;
        align-items: center;
    }
</style>