<script setup lang="ts">
import { Form, router, useHttp } from '@inertiajs/vue3';
import BaseFilter from '@components/BaseComponents/BaseFilter/BaseFilter.vue';
import AppPeriodDate from '@components/UI/AppPeriodDate/AppPeriodDate.vue';
import { computed, onMounted, ref, watch} from 'vue';
import { ExamFilters, ExamType } from '@/interfaces/Exam';

const props = defineProps<{
    url: string,
    filters: ExamFilters,
    dateOptions:Array<{label: string, value: string}>
}>()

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

watch(() => props.filters.dateOption, (value) => {
    if(value !== 'any'){
        props.filters.dateFrom = undefined
        props.filters.dateTo = undefined
    }
})

const formRef = ref()
const isOpen = ref<boolean>(false)
const filtersApplied = computed(
    () => Object.values(props.filters).some(v => v !=null)
)
</script>

<template>
    <BaseFilter
        v-model:is-open="isOpen"
        v-model:filtered-applied="filtersApplied"
        @clear="router.visit(url)"
        @search="formRef.submit()"
    >
        <Form
            @start="loading = true"
            @finish="loading = false"
            ref="formRef"
            :options="{
                preserveScroll: true,
                preserveState: true
            }"
            #default="{ errors }"
            disable-while-processing
            cancel-on-unmount
            setDefaultsOnSuccess
            @success="isOpen = false"
        >
            <v-autocomplete
                label="Тип экзамена"
                :items="examTypes"
                item-title="name"
                item-value="id"
                name="examTypeId"
                v-model="filters.examTypeId"
                :error-messages="errors.examTypeId"
            />

            <div>
                <v-select
                    name="dateOption"
                    label="Дата"
                    :items="dateOptions"
                    item-title="label"
                    item-value="value"
                    v-model="filters.dateOption"
                    clearable
                />

                <AppPeriodDate 
                    :errors="errors"
                    v-model:date-from="filters.dateFrom"
                    v-model:date-to="filters.dateTo"
                    class="mb-8"
                    v-if="filters.dateOption === 'any'"
                />
            </div>

            <v-number-input 
                v-model="filters.id"
                label="ID"
                :min="1"
                :error-messages="errors.id"
            />
        </Form>
    </BaseFilter>
</template>