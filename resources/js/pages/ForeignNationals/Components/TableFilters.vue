<script setup lang="ts">
import { ForeignNationalFilters } from '@/interfaces/ForeignNational';
import BaseFilter from '@components/BaseComponents/BaseFilter/BaseFilter.vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps<{
    url: string
}>()
const page = usePage<{
    flash:{
        filters:ForeignNationalFilters
    }
}>()

const filters = computed<ForeignNationalFilters>(() =>
    page.flash.filters ?? {
        surname: null,
        name: null,
        patronymic: null,
        passportNumber: null,
        passportSeries: null,
        id: null,
    }
)

const form = useForm<ForeignNationalFilters>({
    surname: filters.value.surname,
    name: filters.value.name,
    patronymic: filters.value.patronymic,
    passportSeries: filters.value.passportSeries,
    passportNumber: filters.value.passportNumber,
    id: filters.value.id ?  Number(filters.value.id) : filters.value.id,
})

const loading = defineModel<boolean>({default:false})
</script>

<template>
    <BaseFilter
        :url="url"
        :form="form"
        v-model="loading"
        :filters="page.flash.filters"
    >
        <v-text-field
            v-model="form.surname"
            label="Фамилия"
            hide-details="auto"
            :error-messages="form.errors.surname"
        />
        <v-text-field
            v-model="form.name"
            :error-messages="form.errors.name"
            label="Имя"
            hide-details="auto"
        />
        <v-text-field
            v-model="form.patronymic"
            label="Отчество"
            hide-details="auto"
        />
        <v-text-field
            v-model="form.passportSeries"
            :error-messages="form.errors.passportSeries"
            label="Серия"
            hide-details="auto"
        />
        <v-text-field
            v-model="form.passportNumber"
            :error-messages="form.errors.passportNumber"
            label="Номер"
            hide-details="auto"
        />
        <v-number-input  
            label="ID" 
            control-variant="hidden" 
            :error-messages="form.errors.id"
            v-model="form.id"  
            :min="0"  
            hide-details="auto"
        />
    </BaseFilter>
</template>