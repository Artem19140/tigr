
<script setup lang="ts">
import {
    mdiFilterVariant,
    mdiClose,
    mdiMagnify,
} from '@mdi/js'

defineEmits<{
    clear: []
    search: []
}>()

const isOpen = defineModel('isOpen', { default: false })
const filteredApplied = defineModel('filteredApplied', { default: false })
</script>

<template>
    <v-menu
        v-model="isOpen"
        width="400"
        :close-on-content-click="false"
        location="bottom start"
        offset="8"
    >
        <template #activator="{ props }">    
            <v-btn
                v-bind="props"
                icon
                variant="text"
                size="small"
            >
                <v-badge
                    :model-value="filteredApplied"
                    color="primary"
                    dot
                >
                    <v-icon :icon="mdiFilterVariant" />
                </v-badge>
            </v-btn>
        </template>

        <v-card>
            <div class="d-flex align-center justify-space-between px-5 py-4">
                <div class="text-title-medium">
                    Фильтры
                </div>

                <v-btn
                    :icon="mdiClose"
                    variant="text"
                    size="small"
                    density="comfortable"
                    color="medium-emphasis"
                    @click="isOpen = false"
                />
            </div>

            <v-divider />

            <div
                class="overflow-y-auto px-5 py-4"
                style="max-height: 65vh;"
            >
                <div class="d-flex flex-column ga-4">
                    <slot />
                </div>
            </div>

            <v-divider />

            <div class="d-flex align-center justify-end ga-2 px-5 py-3">
                <v-btn
                    variant="text"
                    @click="$emit('clear')"
                >
                    Очистить
                </v-btn>

                <v-btn
                    :prepend-icon="mdiMagnify"
                    color="primary"
                    variant="flat"
                    @click="$emit('search')"
                >
                    Найти
                </v-btn>
            </div>
        </v-card>
    </v-menu>
</template>
