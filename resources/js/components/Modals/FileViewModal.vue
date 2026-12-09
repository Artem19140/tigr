<script setup lang="ts">
import { useFileViewer } from '@/composables/useFileViewer';
import { onUnmounted, ref, watch } from 'vue';

const {isOpen, getUrl, close} = useFileViewer()

const isLoading = ref(true)

watch(
    () => getUrl(),
    () => {
        isLoading.value = true
    }
)
onUnmounted(() => {
    close()
})
</script>


<template>
    <v-dialog
        v-model="isOpen"
        max-width="1100"
        width="calc(100% - 32px)"
    >
        <div class="position-relative">
            <v-overlay
                :model-value="isLoading"
                contained
                class="align-center justify-center"
            >
                <v-progress-circular
                    indeterminate
                    color="primary"
                />
            </v-overlay>

            <iframe
                v-if="getUrl()"
                :src="getUrl()"
                title="Предпросмотр документа"
                width="100%"
                height="650"
                frameborder="0"
                allowfullscreen
                @load="isLoading = false"
            />
        </div>
    </v-dialog>
</template>