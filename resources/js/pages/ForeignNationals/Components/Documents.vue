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
    <v-list class="bg-transparent">
        <div
            v-for="doc in documents"
            :key="doc.id"
            class="border-b border-gray-100 last:border-0"
        >
            <v-list-item class="px-0 py-3">
                <template #prepend>
                    <div class="mr-3 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-medium-emphasis">
                        <v-icon
                            :icon="mdiFileDocumentOutline"
                            size="20"
                        />
                    </div>
                </template>

                <v-list-item-title class="text-sm font-medium text-high-emphasis">
                    {{ getLabel(doc.type) }}
                </v-list-item-title>

                <v-list-item-subtitle class="mt-0.5 text-xs text-medium-emphasis">
                    {{ doc.updatedAt }}
                </v-list-item-subtitle>

                <template #append>
                    <BaseThreeDotDropdown nav>
                        <v-list-item
                            @click="() => open(doc.actions.downloadUrl)"
                            title="Открыть"
                        />

                        <v-list-item
                            v-if="doc"
                            @click="updatedId = doc.id"
                            title="Заменить"
                        />
                    </BaseThreeDotDropdown>
                </template>
            </v-list-item>

            <div
                v-if="updatedId === doc.id"
                class="mb-3 rounded-xl border border-gray-200 bg-gray-50 p-4"
            >
                <div class="mb-3 text-sm font-medium text-medium-emphasis">
                    Заменить документ
                </div>

                <div class="rounded-lg bg-gray-50 px-4 py-3 text-sm text-medium-emphasis">
                    Допустимы файлы формата
                    <span class="font-medium text-medium-emphasis">{{ allowedMimes?.join().toUpperCase() }}</span>.
                    Максимальный размер —
                    <span class="font-medium text-medium-emphasis">{{ maxSizeMb }} MB</span>.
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

                <div class="flex justify-end gap-2">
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
                    >Загрузить</v-btn>
                </div>
            </div>
        </div>
    </v-list>
</template>