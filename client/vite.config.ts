import { fileURLToPath, URL } from 'node:url'
import path from 'node:path'
import { defineConfig, loadEnv } from 'vite'
import vue from '@vitejs/plugin-vue'
import vueDevTools from 'vite-plugin-vue-devtools'

const envDir = path.resolve(fileURLToPath(new URL('.', import.meta.url)), '..')

// https://vite.dev/config/
export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, envDir, 'VITE_')
    // console.log('env: ', env)
    // console.log('mode: ', mode) // 'production' or 'development'

    return {
        plugins: [
            vue(),
            vueDevTools(),
        ],
        envDir: '../',
        server: {
            host: true,
            port: mode === 'production'
                ? Number(env.VITE_WEB_CLIENT_PROD_PORT)
                : Number(env.VITE_WEB_CLIENT_DEV_PORT),
            proxy: {
                '/api': {
                    target: env.VITE_SERVER_URL,
                    changeOrigin: true,
                    rewrite: (p) => p.replace(/^\/api/, ''),
                }
            },
        },
        resolve: {
            alias: {
                '@': fileURLToPath(new URL('./src', import.meta.url)),
                '@api': fileURLToPath(new URL('./src/api', import.meta.url)),
                '@assets': fileURLToPath(new URL('./src/assets', import.meta.url)),
                '@components': fileURLToPath(new URL('./src/components', import.meta.url)),
                '@composables': fileURLToPath(new URL('./src/composables', import.meta.url)),
                '@router': fileURLToPath(new URL('./src/router', import.meta.url)),
                '@stores': fileURLToPath(new URL('./src/stores', import.meta.url)),
                '@views': fileURLToPath(new URL('./src/views', import.meta.url)),
            },
        },
    }
})
