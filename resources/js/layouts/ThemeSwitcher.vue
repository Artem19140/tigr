<script setup lang="ts">
import { onMounted, watch } from 'vue'
import { useTheme } from 'vuetify'
import { mdiWeatherSunny, mdiWeatherNight } from '@mdi/js'

const theme = useTheme()

const toggleTheme = () => {
    const newTheme =  theme.global.current.value.dark ? 'light' : 'dark'
    theme.change(newTheme)       
}

onMounted(() => {
    const savedTheme = localStorage.getItem('app-theme')

    if (savedTheme === 'light' || savedTheme === 'dark') {
        theme.change(savedTheme)
    }
})

watch(
    () => theme.global.name.value,
    (value) => {
        localStorage.setItem('app-theme', value)
    }
)
</script>

<template>
    <v-tooltip
        :text="theme.global.current.value.dark ? 'Переключить на светлую тему' : 'Переключить на тёмную тему'"
        location="bottom"
    >
        <template #activator="{ props }">
            <v-btn
                v-bind="props"
                icon
                color="primary"
                size="small"
                class="mr-2"
                :aria-label="theme.global.current.value.dark ? 'Включить светлую тему' : 'Включить тёмную тему'"
                @click="toggleTheme"
            >
                <v-icon
                    :icon="theme.global.current.value.dark ? mdiWeatherSunny : mdiWeatherNight"
                    size="20"
                />
            </v-btn>
        </template>
    </v-tooltip>
</template>