<script setup lang="ts">
import {  ref } from 'vue';
import ExamEnrollment from '@components/Exam/ExamEnrollment.vue';
import {  Endpoint, RedirectUrl } from '@interfaces/Interfaces';
import { router, useHttp } from '@inertiajs/vue3';
import { useConfirm } from '@composables/useConfirm';
import { useFileViewer } from '@/composables/useFileViewer';

const props = defineProps<{
    foreignNationalId: number,
    enroll: {
        endpoint: Endpoint 
    } | undefined
}>()

const isOpen = defineModel<boolean>()

const fileViewer = useFileViewer()

const enroll = async () => {
    if(! props.enroll) return 

    http.submit(
        props.enroll.endpoint.method, 
        props.enroll.endpoint.url,{
        onSuccess: (response) => {
            if(response.redirectUrl){
                isOpen.value = false
                fileViewer.open(response.redirectUrl)
                http.resetAndClearErrors()
                router.reload()
            }
        }
    })
}

interface EnrollmentData {
    foreignNationalId: number | null,
    hasPayment: boolean,
    examId: number | null
}

const http = useHttp<EnrollmentData, RedirectUrl>({
    foreignNationalId:props.foreignNationalId,
    hasPayment:false,
    examId:null
})

const {confirmOpen} = useConfirm()

const examId = ref<number | null>(null)

const close  = async () => {
    if(examId.value){
        const ok = await confirmOpen('Отменить создание записи на экзамен?')
        if(!ok) return
    }
    examId.value=null
    isOpen.value = false
}
</script>


<template>
    <v-dialog
        v-model="isOpen"
        max-width="500"
        persistent
    >
        <v-card>
            <v-card-text class="pa-4 pa-sm-6 pb-3">
                <div class="text-title-large">
                    Запись на экзамен
                </div>

                <p class="text-body-small text-medium-emphasis mt-1">
                    Выберите экзамен и укажите информацию об оплате.
                </p>
            </v-card-text>

            <v-card-text class="px-4 px-sm-6 py-3">
                <ExamEnrollment
                    v-model:exam-id="http.examId"
                    v-model:has-payment="http.hasPayment"
                    :foreignNational-id="foreignNationalId"
                />
            </v-card-text>

            <v-divider />

            <v-card-actions class="justify-end flex-wrap ga-2 pa-4 pa-sm-6">
                <v-btn
                    variant="text"
                    :disabled="http.processing"
                    @click="close"
                >
                    Отмена
                </v-btn>

                <v-btn
                    color="primary"
                    variant="flat"
                    :loading="http.processing"
                    :disabled="http.processing || !http.examId"
                    @click="enroll"
                >
                    Записать
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>