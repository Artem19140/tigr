<script setup lang="ts">
import { ref } from 'vue';
import EnrollmentDropDown from '@/components/Enrollment/EnrollmentDropDown.vue';
import ExamResultStatus from '@/components/Exam/ExamResultStatus.vue';
import { Exam } from '@/interfaces/Exam';
import { mdiCheckCircle, mdiMagnify, mdiMinus } from '@mdi/js'
import RegNumberChangePopup from './RegNumberChangePopup.vue'

const props = defineProps<{
    exam: Exam
}>()

const headers = [
    {title : "ФИО",sortable: false, key: 'foreignNational.fullName', align: 'start' },
    {title : "Дата рождения",sortable: false, key: 'foreignNational.dateBirth', align: 'start' },
    {title : "Рег номер",sortable: false, key: 'regNumber', align: 'center' },
    {title : "Оплата",sortable: false, key: 'hasPayment', align: 'center' },
    {title : "Результаты",sortable: false, key: 'results', align: 'center' },
    {title : "",sortable: false, key: 'actions', align: 'end' },
]

const search = ref('')
</script>


<template>
    <div class="d-flex align-center justify-space-between ga-4 pa-4">
        <span
            class="text-body-medium"
            :class="(exam.enrollments?.length ?? 0) >= exam?.capacity
                ? 'text-error font-weight-medium'
                : 'text-medium-emphasis'"
        >
            {{ `${exam.enrollments?.length} / ${exam?.capacity}` }}
        </span>

        <v-text-field
            v-model="search"
            density="compact"
            label="Поиск участника"
            :prepend-inner-icon="mdiMagnify"
            variant="outlined"
            hide-details
            single-line
            max-width="320"
            clearable
        />
    </div>

    <v-divider />

    <v-data-table
        :items="exam.enrollments"
        :headers="headers"
        :items-per-page="-1"
        :search="search"
        hide-default-footer
    >
        <template #item.hasPayment="{ item }">
            <v-icon
                v-if="item.hasPayment"
                :icon="mdiCheckCircle"
                size="18"
                color="success"
            />

            <v-icon
                v-else
                :icon="mdiMinus"
                size="18"
                color="grey-lighten-1"
            />
        </template>

        <template #item.regNumber="{ item }">
            <RegNumberChangePopup
                :enrollment="item"
            />
        </template>

        <template #item.results="{ item }">
            <ExamResultStatus
                :status="item.examResult"
            />
        </template>

        <template #item.actions="{ item }">
            <EnrollmentDropDown
                :enrollment="item"
            />
        </template>
    </v-data-table>
</template>