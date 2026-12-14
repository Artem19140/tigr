<script setup lang="ts">
import { useFileViewer } from '@/composables/useFileViewer';
import { ExamDocument } from '@/interfaces/Exam';
import { RedirectUrl } from '@/interfaces/Interfaces';
import { useHttp } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
  documents: Record<DocumentKey, ExamDocument>
}>()

const documentDownloading = ref<string | null>(null)
const http = useHttp<{},RedirectUrl>()
const fileViewer = useFileViewer()

const download = (url :string) => {
    documentDownloading.value = url
    
    http.get(url,{
        onSuccess:(response) => {
            if(response.redirectUrl){
                fileViewer.open(response.redirectUrl)
            }
        },
        onFinish:() => documentDownloading.value = null
    })
}

const label = {
    codes : 'Коды',
    protocol: 'Протокол',
    results: 'Результаты',
    list: 'Список',
    statementPdf:'Ведомость ',
    scores:'Баллы',
    statementXlsx: 'Ведомость .xlsx'
}

type DocumentKey = keyof typeof label


</script>


<template>
    <v-row>
        <v-col
            v-for="(doc, key) in documents"
            :key="key"
            cols="12"
            sm="4"
            lg="2"
        >
            <v-btn
                block
                :disabled="doc.availability.disabled || http.processing"
                color="primary"
                rounded="xl"
                :loading="documentDownloading === doc.url"
                variant="outlined"
                @click="() => download(doc.url)"
            >
                {{ label[key] }}
            </v-btn>
        </v-col>
    </v-row>
</template>
