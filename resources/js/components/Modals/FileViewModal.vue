<script setup lang="ts">
import { useFileViewer } from '@/composables/useFileViewer';
import { mdiClose, mdiDownload, mdiFileDocumentOutline, mdiOpenInNew } from '@mdi/js';

const {isOpen, getUrl, close} = useFileViewer()
</script>


<template>
    <v-dialog
        v-model="isOpen"
        max-width="1100"
        width="calc(100% - 32px)"
    >
        <v-card>
            <!-- <v-toolbar
                density="compact"
                class="px-2"
            >
                <v-avatar
                    color="surface-variant"
                    rounded="lg"
                    size="40"
                    class="mr-3"
                >
                    <v-icon
                        :icon="mdiFileDocumentOutline"
                        size="22"
                        color="medium-emphasis"
                    />
                </v-avatar>

                <v-toolbar-title class="min-width-0">
                    <div class="text-title-medium text-high-emphasis">
                        Просмотр документа
                    </div>

                    <div class="text-body-small text-medium-emphasis">
                        Предпросмотр файла
                    </div>
                </v-toolbar-title>

                <v-spacer />

                <v-tooltip text="Открыть в новой вкладке">
                    <template #activator="{ props: tooltipProps }">
                        <v-btn
                            v-bind="tooltipProps"
                            :icon="mdiOpenInNew"
                            variant="text"
                            density="comfortable"
                            :href="getUrl()"
                            target="_blank"
                            rel="noopener noreferrer"
                            :disabled="!getUrl()"
                            aria-label="Открыть файл в новой вкладке"
                        />
                    </template>
                </v-tooltip>

                <v-tooltip text="Скачать файл">
                    <template #activator="{ props: tooltipProps }">
                        <v-btn
                            v-bind="tooltipProps"
                            :icon="mdiDownload"
                            variant="text"
                            density="comfortable"
                            :href="getUrl()"
                            :download="true"
                            :disabled="!getUrl()"
                            aria-label="Скачать файл"
                        />
                    </template>
                </v-tooltip>

                <v-divider
                    vertical
                    class="mx-2"
                />

                <v-tooltip text="Закрыть">
                    <template #activator="{ props: tooltipProps }">
                        <v-btn
                            v-bind="tooltipProps"
                            :icon="mdiClose"
                            variant="text"
                            density="comfortable"
                            aria-label="Закрыть"
                            @click="close"
                        />
                    </template>
                </v-tooltip>
            </v-toolbar> -->

            <!-- <v-divider /> -->


                    <iframe
                        v-if="getUrl()"
                        :src="getUrl()"
                        title="Предпросмотр документа"
                        class="d-block w-100"
                        height="650"
                        frameborder="0"
                        allowfullscreen
                    />

        </v-card>
    </v-dialog>
</template>