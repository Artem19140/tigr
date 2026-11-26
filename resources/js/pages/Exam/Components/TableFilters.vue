<script setup lang="ts">
import { useForm, useHttp, usePage } from '@inertiajs/vue3';
import BaseFilter from '@components/BaseComponents/BaseFilter/BaseFilter.vue';
import AppPeriodDate from '@components/UI/AppPeriodDate/AppPeriodDate.vue';
import { computed, onMounted, ref, watch} from 'vue';
import { ExamFilters, ExamType } from '@/interfaces/Exam';

const props = defineProps<{
    url: string
}>()

const page = usePage<{
    flash:{
        filters: ExamFilters,
        dateOptions: Array<{
            label: string,
            value: string
        }>
    }
}>()

const filters = computed(() =>
    page.flash.filters as ExamFilters
)

const form = useForm<ExamFilters>({
    dateFrom: filters.value?.dateFrom,
    cancelled: Boolean(filters.value?.cancelled) ?? undefined,
    examTypeId: filters.value?.examTypeId ? Number(filters.value?.examTypeId) : filters.value?.examTypeId,
    dateTo: filters.value?.dateTo,
    id: filters.value?.id ?  Number(filters.value.id) : undefined,
    dateOption :  filters.value?.dateOption
})

const loading = defineModel<boolean>({default:false})

const http = useHttp<{}, ExamType[]>()

const examTypes = ref<ExamType[] | []>([])

onMounted(() => {
    http.get('/exams/types', {
        onSuccess(response) {
        examTypes.value = response
        },
    })
})

watch(() => form.dateOption, (value) => {
    if(value !== 'any'){
        form.dateFrom = undefined
        form.dateTo = undefined
    }
})

</script>

<template>
    <BaseFilter
        :url="url"
        :form="form"
        v-model="loading"
        :filters="filters"
    >
        <v-autocomplete
            label="Тип экзамена"
            :items="examTypes"
            item-title="name"
            item-value="id"
            v-model="form.examTypeId"
            :error-messages="form.errors.examTypeId"
        />

        <div>
            <v-select
                v-model="form.dateOption"
                label="Дата"
                :items="page.flash.dateOptions"
                item-title="label"
                item-value="value"
                clearable
            />

            <AppPeriodDate 
                :errors="form.errors"
                v-model:date-from="form.dateFrom"
                v-model:date-to="form.dateTo"
                v-if="form.dateOption === 'any'"
            />
        </div>

        <v-number-input 
            v-model="form.id"
            label="ID"
            :min="1"
            :error-messages="form.errors.id"
        />
        
        <v-checkbox
            v-model="form.cancelled"
            label="Отмененные"
            :error-messages="form.errors.cancelled"
        />
    </BaseFilter>
</template>