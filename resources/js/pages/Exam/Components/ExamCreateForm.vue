<script setup lang="ts">
import { useValidationRules } from '@/composables/useValidationRules';
import { Address } from '@/interfaces/Address';
import { Employee } from '@/interfaces/Employee';
import { ExamType } from '@/interfaces/Exam';
import {
  mdiSchoolOutline,
  mdiAccountGroupOutline,
  mdiMapMarkerOutline,
  mdiAccountTieOutline,
  mdiTextBoxOutline,
} from '@mdi/js'

const props = defineProps<{
  form:any, 
  hasEnrollment?:boolean, 
  addresses:Address[],
  examiners: Employee[],
  examTypes:ExamType[]
}>()

const rules = useValidationRules()
</script>

<template>
    <div class="d-flex flex-column ga-6">
        <section>
            <div class="text-title-small mb-4">
                Основные параметры
            </div>

            <div class="d-flex flex-column ga-5">
                <v-autocomplete
                    v-model="form.examTypeId"
                    label="Тип экзамена"
                    :rules="[...rules.required]"
                    item-title="name"
                    item-value="id"
                    :items="examTypes"
                    :error-messages="form.errors.examTypeId"
                    :disabled="hasEnrollment"
                    clearable
                    :prepend-inner-icon="mdiSchoolOutline"
                />

                <v-row density="compact">
                    <v-col cols="12" sm="6">
                        <v-date-input
                            v-model="form.date"
                            label="Дата"
                            :rules="[...rules.required]"
                            :disabled="hasEnrollment"
                            :error-messages="form.errors.date"
                        />
                    </v-col>

                    <v-col cols="12" sm="6">
                        <v-text-field
                            v-model="form.time"
                            type="time"
                            label="Время"
                            :rules="[...rules.required]"
                            :disabled="hasEnrollment"
                            :error-messages="form.errors.time"
                        />
                    </v-col>
                </v-row>

                <v-number-input
                    v-model="form.capacity"
                    label="Вместимость"
                    :rules="[...rules.required]"
                    :min="0"
                    :error-messages="form.errors.capacity"
                    :prepend-inner-icon="mdiAccountGroupOutline"
                    control-variant="hidden"
                />
            </div>
        </section>

        <v-divider />

        <section>
            <div class="text-title-small mb-4">
                Место и экзаменаторы
            </div>

            <div class="d-flex flex-column ga-5">
                <v-autocomplete
                    v-model="form.addressId"
                    label="Адрес"
                    item-title="address"
                    item-value="id"
                    :items="addresses"
                    :rules="[...rules.required]"
                    :disabled="hasEnrollment"
                    :error-messages="form.errors.addressId"
                    clearable
                    :prepend-inner-icon="mdiMapMarkerOutline"
                />

                <v-autocomplete
                    v-model="form.examiners"
                    label="Экзаменаторы"
                    item-title="fullName"
                    item-value="id"
                    :items="examiners"
                    :rules="[...rules.required]"
                    :error-messages="form.errors.examiners"
                    multiple
                    chips
                    closable-chips
                    clearable
                    :prepend-inner-icon="mdiAccountTieOutline"
                />
            </div>
        </section>

        <v-divider />

        <section>
            <div class="text-title-small mb-4">
                Дополнительно
            </div>

            <v-textarea
                v-model="form.comment"
                label="Комментарий"
                :error-messages="form.errors.comment"
                hint="Максимум 256 символов"
                maxlength="256"
                counter
                rows="2"
                auto-grow
                :prepend-inner-icon="mdiTextBoxOutline"
            />

            <v-alert
                v-if="hasEnrollment"
                class="mt-4"
                type="info"
                variant="tonal"
                density="comfortable"
            >
                <span class="text-body-small">
                    Тип экзамена, дата, время и адрес нельзя изменить
                    после первой записи на экзамен.
                </span>
            </v-alert>
        </section>

    </div>
</template>