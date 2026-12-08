<script setup lang="ts">
import { useFileViewer } from '@/composables/useFileViewer';
import { ExamTypeCompact } from '@/interfaces/Exam';
import { Endpoint, RedirectUrl } from '@/interfaces/Interfaces';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import { Head, useHttp } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps<{
    securityPost: Endpoint,
    viceRectorForSecurity: Endpoint,
    examTypes: {
        data: Array<ExamTypeCompact>
    }
}>()

defineOptions({
  layout: [EmployeeLayout],
})

const securityPostApi = useHttp<
    {date: string | undefined, examTypeId: number | undefined}, 
    RedirectUrl
>({
    date: undefined,
    examTypeId: undefined
})

const viceRectorForSecurityApi = useHttp<
    {date: string | undefined, examTypeId: number | undefined}, 
    RedirectUrl
>({
    date: undefined,
    examTypeId: undefined
})

const fileViewer = useFileViewer()

const getSecurityPost = () => {
    securityPostApi.submit(props.securityPost.method, props.securityPost.url,{
        onSuccess(response, httpResponse) {
            fileViewer.open(response.redirectUrl)
        },
    })
}

const getViceRectorForSecurity = () => {
    viceRectorForSecurityApi.submit(props.viceRectorForSecurity.method, props.viceRectorForSecurity.url,{
        onSuccess(response, httpResponse) {
            fileViewer.open(response.redirectUrl)
        },
    })
}

const securityBtnDisabled = computed(
    () => securityPostApi.processing || viceRectorForSecurityApi.processing || ! securityPostApi.date
)

const viceRectorForSecurityBtnDisabled = computed(
    () => securityPostApi.processing || viceRectorForSecurityApi.processing || ! viceRectorForSecurityApi.date
)
</script>


<template>
    <Head title="Служебные записки" />

    <v-container>
        <div class="mx-auto" style="max-width: 36rem;">
            <div class="d-flex flex-column ga-6">
                <v-card
                    title="Служебка охране"
                    subtitle="Формирование служебной записки на пост охраны."
                >
                    <v-card-text class="px-6">
                        <div class="d-flex flex-column ga-4">
                            <v-date-input
                                v-model="securityPostApi.date"
                                label="Дата"
                                :error-messages="securityPostApi.errors.date"
                                :readonly="securityPostApi.processing"
                                clearable
                                hide-details="auto"
                            />

                            <v-select
                                v-model="securityPostApi.examTypeId"
                                label="Тип экзамена"
                                :items="examTypes.data"
                                item-title="name"
                                item-value="id"
                                :error-messages="securityPostApi.errors.examTypeId"
                                :readonly="securityPostApi.processing"
                                clearable
                                hide-details="auto"
                            />
                        </div>

                        <div class="d-flex justify-end mt-5">
                            <v-btn
                                color="primary"
                                :loading="securityPostApi.processing"
                                :disabled="securityBtnDisabled"
                                @click="getSecurityPost"
                            >
                                Скачать
                            </v-btn>
                        </div>
                    </v-card-text>
                </v-card>

                <v-card
                    title="Служебка проректору по безопасности"
                    subtitle="Формирование служебной записки проректору."
                >
                    <v-card-text class="px-6">
                        <div class="d-flex flex-column ga-4">
                            <v-date-input
                                v-model="viceRectorForSecurityApi.date"
                                label="Дата"
                                :error-messages="viceRectorForSecurityApi.errors.date"
                                :readonly="viceRectorForSecurityApi.processing"
                                clearable
                                hide-details="auto"
                            />

                            <v-select
                                v-model="viceRectorForSecurityApi.examTypeId"
                                label="Тип экзамена"
                                :items="examTypes.data"
                                item-title="name"
                                item-value="id"
                                :readonly="viceRectorForSecurityApi.processing"
                                clearable
                                hide-details="auto"
                            />
                        </div>

                        <div class="d-flex justify-end mt-5">
                            <v-btn
                                color="primary"
                                :loading="viceRectorForSecurityApi.processing"
                                :disabled="viceRectorForSecurityBtnDisabled"
                                @click="getViceRectorForSecurity"
                            >
                                Скачать
                            </v-btn>
                        </div>
                    </v-card-text>
                </v-card>
            </div>
        </div>
    </v-container>
</template>