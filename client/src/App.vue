<script setup lang="ts">
import { RouterView } from 'vue-router'
import HeaderView from '@views/templates/HeaderView.vue'
import FooterView from '@views/templates/FooterView.vue'
import { useUserStore } from '@stores/userStore'
import { ref, onMounted, onUnmounted } from 'vue'

const userStore = useUserStore()
const collide = ref(false);

const onScroll = () => {
    const scrollTop = document.scrollingElement?.scrollTop ?? 0

    if (scrollTop > 0) {
        collide.value = true;
    } else {
        collide.value = false;
    }
}

onMounted(() => {
    userStore.getAuthUser()
    document.addEventListener('scroll', onScroll);
});

onUnmounted(() => {
    document.removeEventListener('scroll', onScroll);
});
</script>

<template>
    <HeaderView :collide='collide' />
    <main :style="{
            marginTop: collide ? '70px' : '85px',
            minHeight: collide ? 'calc(100svh - 70px - 121px)' : 'calc(100svh - 85px - 121px)'
        }"
    >
        <RouterView />
    </main>
    <FooterView />
</template>

<style scoped>
    main {
        margin-top: 85px;
        min-height: calc(100svh - 85px - 121px);
        transition: all 0.4s var(--transition);
    }
</style>