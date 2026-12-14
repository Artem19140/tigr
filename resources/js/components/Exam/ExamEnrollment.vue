<script setup lang="ts">
import { onMounted, onUnmounted, ref, watch } from 'vue';
import {useHttp} from '@inertiajs/vue3';
import { ExamIndex, ExamType } from '@/interfaces/Exam';
import { mdiRefresh } from '@mdi/js';

const examId = defineModel<number | null>('examId', {default:null})
const hasPayment = defineModel<boolean>('hasPayment', {default:false})

const examTypes = ref<ExamType[] | []>([])
const examDates = ref<ExamIndex[]>([])

const props = defineProps<{
  foreignNationalId?:number,
  examValidationErrors?:string
}>()

const examDatesApi = useHttp<{
  examTypeId: number | null
  foreignNationalId?: number
}, ExamIndex[]>({
  examTypeId: null,
  foreignNationalId: props.foreignNationalId ?? undefined
})

const loadExamDates = () => {
    examId.value = null
    if(examDatesApi.examTypeId === null) return
    examDates.value = []
    
    examDatesApi.get('/exams/available',{
        onSuccess:(response) => {
        examDates.value = response
        }
    })
}

watch(() => examDatesApi.examTypeId, async () => {
  loadExamDates()
})

const examTypesApi = useHttp<{}, ExamType[]>()

const loadExamTypes = () => {
    examTypesApi.get('/exams/types', {
        onSuccess(response) {
        examTypes.value = response
        },
    })
}

onMounted(() => {
    loadExamTypes()
})
onUnmounted(() => {
  examDatesApi.examTypeId = null
  examId.value = null
  hasPayment.value = false
})
</script>


<template>
    <div class="d-flex flex-column ga-5">
        <div>
            <v-autocomplete
                v-model="examDatesApi.examTypeId"
                :items="examTypes"
                item-title="name"
                item-value="id"
                label="Тип экзамена"
                :error-messages="examDatesApi.errors.examTypeId"
                :loading="examTypesApi.processing"
                :disabled="examTypesApi.processing"
                hide-details="auto"
                clearable
            />

            <v-btn
                v-if="!examTypesApi.processing && !examTypesApi.wasSuccessful"
                variant="text"
                density="compact"
                :prepend-icon="mdiRefresh"
                color="error"
                class="mt-1"
                @click="loadExamTypes"
            >
                Не удалось загрузить типы экзаменов
            </v-btn>
        </div>

        <div>
            <v-autocomplete
                v-model="examId"
                :items="examDates"
                item-title="beginTime"
                item-value="id"
                label="Дата и время"
                :error-messages="examValidationErrors"
                :loading="examDatesApi.processing"
                :disabled="
                    examDatesApi.processing ||
                    examTypesApi.processing ||
                    !examDatesApi.examTypeId
                "
                hide-details="auto"
            />

            <v-btn
                v-if="
                    !examDatesApi.processing &&
                    !examDatesApi.wasSuccessful &&
                    examDatesApi.examTypeId
                "
                variant="text"
                density="compact"
                :prepend-icon="mdiRefresh"
                color="error"
                class="mt-1"
                @click="loadExamDates"
            >
                Не удалось загрузить список доступных экзаменов
            </v-btn>
        </div>

        <v-checkbox
            v-model="hasPayment"
            label="Есть оплата"
            density="comfortable"
            hide-details
        />

        <v-alert
            type="info"
            variant="tonal"
            density="comfortable"
        >
            Запись заканчивается за 10 минут до начала экзамена.
        </v-alert>
    </div>
</template>
