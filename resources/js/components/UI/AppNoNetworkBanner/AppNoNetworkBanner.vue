<script setup lang="ts">
import { mdiWifiOff } from '@mdi/js'
import { ref } from 'vue'
const isOnline = ref(navigator.onLine)
const showOfflineBanner = ref(true)

window.addEventListener('online', () => {
  isOnline.value = true
})

window.addEventListener('offline', () => {
  isOnline.value = false
})
</script>


<template>
    <v-slide-y-transition>
        <v-sheet
            v-if="!isOnline && showOfflineBanner"
            color="error"
            class="position-fixed top-0 left-0 right-0 d-flex align-center justify-center px-3"
            height="40"
            style="z-index: 9999;"
        >
            <div class="d-flex align-center justify-center ga-2 w-100">
                <v-icon
                    :icon="mdiWifiOff"
                    size="18"
                />

                <span class="text-body-small font-weight-medium">
                    Нет соединения с интернетом
                </span>

                <v-btn
                    size="x-small"
                    variant="text"
                    color="white"
                    class="ml-1"
                    @click="showOfflineBanner = false"
                >
                    Скрыть
                </v-btn>
            </div>
        </v-sheet>
    </v-slide-y-transition>
</template>