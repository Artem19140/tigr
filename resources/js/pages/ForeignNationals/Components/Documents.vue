<script setup lang="ts">
import BaseThreeDotDropdown from '@/components/BaseComponents/BaseThreeDotDropdown/BaseThreeDotDropdown.vue';
import { useFileViewer } from '@/composables/useFileViewer';
import { ForeignNationalDocument } from '@/interfaces/ForeignNational';
import { useForm } from '@inertiajs/vue3';
import { mdiFileDocumentOutline } from '@mdi/js';
import { ref } from 'vue';

const props = defineProps<{
    documents: Array<ForeignNationalDocument>,
    allowedMimes?: Array<string>,
    maxSizeMb?: number
}>()

const getLabel = (type: string) => {
  switch(type){
    case 'passport_translate':
        return 'Перевод паспорта'
    case 'passport':
        return 'Паспорт'
  }
}

const updatedId = ref<number | null>(null)

const fileViewer = useFileViewer()

const open = (url: string) => {
    //window.open(url)
    fileViewer.open(url)
}

const form = useForm<{document : File | undefined}>({
  	document:  undefined
})

const update = (url: string) => {
  	form.put(url, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: (page)=> {
            if(page.flash.success){
                form.document = undefined
                form.resetAndClearErrors()
            }
        }
    })
}

const clear = () => {
	updatedId.value = null
	form.document = undefined
}
</script>

<template>
    <v-list class="bg-transparent pa-0">
        <div
            v-for="doc in documents"
            :key="doc.id"
        >
            <v-list-item class="px-0 py-3">
                <template #prepend>
                    <v-avatar
                        color="surface-variant"
                        rounded="lg"
                        size="40"
                        class="mr-3"
                    >
                        <v-icon
                            :icon="mdiFileDocumentOutline"
                            size="20"
                            color="medium-emphasis"
                        />
                    </v-avatar>
                </template>

                <v-list-item-title class="text-body-medium font-weight-medium text-high-emphasis">
                    {{ getLabel(doc.type) }}
                </v-list-item-title>

                <v-list-item-subtitle class="text-body-small mt-1">
                    {{ doc.updatedAt }}
                </v-list-item-subtitle>

                <template #append>
                    <BaseThreeDotDropdown nav>
                        <v-list-item
                            @click="() => open(doc.actions.downloadUrl)"
                            title="Открыть"
                        />

                        <v-list-item
                            @click="updatedId = doc.id"
                            title="Заменить"
                        />
                    </BaseThreeDotDropdown>
                </template>
            </v-list-item>

            <v-card
                v-if="updatedId === doc.id"
                class="mb-3"
                color="surface-variant"
                variant="tonal"
            >
                <v-card-text>
                    <div class="text-title-small mb-3">
                        Заменить документ
                    </div>

                    <div class="text-body-small text-medium-emphasis mb-3">
                        Допустимые форматы:
                        <span class="font-weight-medium text-high-emphasis">
                            {{ allowedMimes?.join().toUpperCase() }}
                        </span>.
                        Максимальный размер —
                        <span class="font-weight-medium text-high-emphasis">
                            {{ maxSizeMb }} MB
                        </span>.
                    </div>

                    <v-file-upload
                        v-model="form.document"
                        density="compact"
                        :error-messages="form.errors.document"
                        :readonly="form.processing"
                        clearable
                        accept=".pdf,application/pdf"
                        class="mb-4"
                    />

                    <div class="d-flex justify-end flex-wrap ga-2">
                        <v-btn
                            variant="text"
                            :disabled="form.processing"
                            @click="clear"
                        >
                            Отмена
                        </v-btn>

                        <v-btn
                            color="primary"
                            :loading="form.processing"
                            :disabled="form.processing || !form.document"
                            @click="update(doc.actions.updateUrl)"
                        >
                            Загрузить
                        </v-btn>
                    </div>
                </v-card-text>
            </v-card>

            <v-divider />
        </div>
    </v-list>
</template>