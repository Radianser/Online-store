import { ref, computed } from 'vue'
import { defineStore } from 'pinia'

export const useCartStore = defineStore('cartStore', {
    state: () => ({
        items: [],
        quantity: 0,
        total: 0,
    }),
    getters: {},
    actions: {
        
    }
})