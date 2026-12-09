<script setup lang="ts">
import BaseFilter from '@/components/BaseComponents/BaseFilter/BaseFilter.vue';
import { ForeignNationalFilters } from '@/interfaces/ForeignNational';
import { Form, router } from '@inertiajs/vue3';
import { mdiAccountOutline, mdiCardAccountDetailsOutline, mdiIdentifier } from '@mdi/js';
import { computed, ref } from 'vue';

const props = defineProps<{
    url: string,
    filters: ForeignNationalFilters
}>()

const formRef = ref()
const isOpen = ref<boolean>(false)
const filtersApplied = computed(
    () => Object.values(props.filters).some(v => v !=null)
)
const loading = defineModel<boolean>('loading', {default:false})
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
            <v-row>
                <v-col cols="12">
                    <div class="d-flex align-center ga-2 mb-2">
                        <v-icon :icon="mdiAccountOutline" size="20" color="medium-emphasis" />
                        <span class="text-title-small font-weight-medium">
                            Личные данные
                        </span>
                    </div>
                </v-col>

                <v-col cols="12">
                    <v-text-field
                        name="surname"
                        label="Фамилия"
                        :model-value="filters.surname ?? ''"
                        hide-details="auto"
                        :error-messages="errors.surname"
                    />
                </v-col>

                <v-col cols="12">
                    <v-text-field
                        name="name"
                        label="Имя"
                        :model-value="filters.name ?? ''"
                        hide-details="auto"
                        :error-messages="errors.name"
                    />
                </v-col>

                <v-col cols="12">
                    <v-text-field
                        name="patronymic"
                        label="Отчество"
                        :model-value="filters.patronymic ?? ''"
                        hide-details="auto"
                        :error-messages="errors.patronymic"
                    />
                </v-col>

                <v-col cols="12">
                    <v-divider class="my-2" />
                </v-col>

                <v-col cols="12">
                    <div class="d-flex align-center ga-2 mb-2">
                        <v-icon :icon="mdiCardAccountDetailsOutline" size="20" color="medium-emphasis" />
                        <span class="text-title-small font-weight-medium">
                            Паспортные данные
                        </span>
                    </div>
                </v-col>

                <v-col cols="12" sm="6">
                    <v-text-field
                        name="passportSeries"
                        label="Серия паспорта"
                        :model-value="filters.passportSeries ?? ''"
                        hide-details="auto"
                        :error-messages="errors.passportSeries"
                    />
                </v-col>

                <v-col cols="12" sm="6">
                    <v-text-field
                        name="passportNumber"
                        label="Номер паспорта"
                        :model-value="filters.passportNumber ?? ''"
                        hide-details="auto"
                        :error-messages="errors.passportNumber"
                    />
                </v-col>

                <v-col cols="12">
                    <v-divider class="my-2" />
                </v-col>

                <!-- Дополнительно -->
                <v-col cols="12">
                    <div class="d-flex align-center ga-2 mb-2">
                        <v-icon :icon="mdiIdentifier" size="20" color="medium-emphasis" />
                        <span class="text-title-small font-weight-medium">
                            Дополнительно
                        </span>
                    </div>
                </v-col>

                <v-col cols="12" sm="6">
                    <v-number-input
                        name="id"
                        label="ID записи"
                        :model-value="filters.id ?? null"
                        control-variant="hidden"
                        :min="0"
                        hide-details="auto"
                        :error-messages="errors.id"
                    />
                </v-col>
            </v-row>
        </Form>

    </BaseFilter>

</template>