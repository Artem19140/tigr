<script setup lang="ts">
import { ref } from 'vue'
import { mdiMagnifyPlus } from '@mdi/js'

const props = defineProps<{
    value : string,
    zoom?:boolean
}>()

const dialog = ref(false)

const zoomIfCan = () => {
    if(! props.zoom) return
    dialog.value = true
}
</script>



<template>
    <div class="mb-5">
        <div class="position-relative overflow-hidden">
            <v-img
                :src="`/storage/${value}`"
                min-width="250"
                class="border"
                color="surface-variant"
                :class="zoom ? 'cursor-zoom-in' : ''"
                cover
                @click="zoomIfCan"
            />

            <v-btn
                v-if="zoom"
                variant="flat"
                color="surface"
                size="small"
                class="position-absolute bottom-0 right-0 ma-3"
                @click.stop="zoomIfCan"
            >
                <v-icon
                    :icon="mdiMagnifyPlus"
                    size="18"
                    start
                />
                Увеличить
            </v-btn>
        </div>
    </div>

    <v-dialog
        v-model="dialog"
        max-width="1200"
        width="90vw"
    >
        <v-card class="overflow-hidden">
            <v-img
                :src="`/storage/${value}`"
                max-height="85vh"
                contain
                color="surface-variant"
            />

            <v-card-actions class="justify-end">
                <v-btn
                    variant="text"
                    @click="dialog = false"
                >
                    Закрыть
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>