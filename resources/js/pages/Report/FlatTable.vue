<script setup lang="ts">
import AppPeriodDate from '@/components/UI/AppPeriodDate/AppPeriodDate.vue';
import { ExamTypeCompact } from '@/interfaces/Exam';
import { RedirectUrl } from '@/interfaces/Interfaces';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import { Head, useHttp } from '@inertiajs/vue3';;

const props=defineProps<{
    availabilityUrl: string,
    examTypes: {
        data: Array<ExamTypeCompact>
    }
}>()

defineOptions({
  layout: [EmployeeLayout],
})

const http = useHttp<FlatTable, RedirectUrl>({
    dateFrom:null,
    dateTo:null,
    examTypeId: null
})

interface FlatTable{
    dateFrom:string | null,
    dateTo:string |  null,
    examTypeId: number | null
}

const download = () => {
    http.get(props.availabilityUrl, {
        onSuccess:(response) => {
            if(response.redirectUrl){
                window.open(response.redirectUrl)
            }     
        }
    })
}
</script>


<template>
    <Head title="Плоская таблица" />

    <v-container>
        <div class="mx-auto" style="max-width: 36rem;">
            <v-card
                title="Плоская таблица"
                subtitle="Выберите период и тип экзамена для формирования отчёта"
            >
                <v-card-text class="px-6">
                    <AppPeriodDate
                        :errors="http.errors"
                        v-model:date-from="http.dateFrom"
                        v-model:date-to="http.dateTo"
                        class="mb-4"
                    />

                    <v-select
                        v-model="http.examTypeId"
                        label="Тип экзамена"
                        :items="examTypes.data"
                        item-title="name"
                        item-value="id"
                        :error-messages="http.errors.examTypeId"
                        clearable
                        hide-details="auto"
                    />

                    <div class="d-flex justify-end mt-4">
                        <v-btn
                            color="primary"
                            :disabled="!http.dateFrom || !http.dateTo || !http.examTypeId"
                            :loading="http.processing"
                            @click="download"
                        >
                            Сформировать
                        </v-btn>
                    </div>
                </v-card-text>
            </v-card>
        </div>
    </v-container>
</template>