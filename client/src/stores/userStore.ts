import { ref, computed } from 'vue'
import { defineStore } from 'pinia'
import * as api from '@api/rest/auth'
import axios from 'axios';

// export const useUserStore = defineStore('user', () => {
//     const count = ref(0)
//     const doubleCount = computed(() => count.value * 2)
//     function increment() {
//         count.value++
//     }

//     return { count, doubleCount, increment }
// })

export const useUserStore = defineStore('userStore', {
    state: () => ({
        id: null,
        login: null,
        nickname: null,
        age: null
    }),
    getters: {},
    actions: {
        getAuthUser: async () => {
            try {
                // const response = await api.getAuthUser();

                const response = await axios.put('/api/csrf-token/1234?num=2', {
                    data: { test: 'test' }
                });

                console.log('response:', response.data);

                // set((store) => ({
                //     state: { ...store.state, ...response.data }
                // }))
            } catch (error) {
                console.error('Ошибка запроса:', error);
            }
        },

        // authorizeUser: async (formData: FormData) => {
        //     try {
        //         const response: any = await api.authorizeUser({
        //             method: 'POST',
        //             data: formData
        //         });

        //         if (response.data.validated) {
        //             set((store) => ({
        //                 state: { 
        //                     ...store.state, 
        //                     ...response.data.user,
        //                     errors: {
        //                         ...store.state.errors
        //                     }
        //                 }
        //             }));
        //         } else {
        //             set((store) => ({
        //                 state: { 
        //                     ...store.state,
        //                     errors: {
        //                         ...store.state.errors,
        //                         ...response.data.errors
        //                     }
        //                 }
        //             }));
        //         }
        //     } catch (error) {
        //         console.error('Ошибка запроса:', error);
        //     }
        // },
    }
})