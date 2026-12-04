<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue';
import AppOptionalInput from '@/components/UI/AppOptionalInput/AppOptionalInput.vue';
import { ForeignNationalCreate, ForeignNationalEditForm } from '@/interfaces/ForeignNational';
import { useHttp } from '@inertiajs/vue3';
import { useValidationRules } from '@/composables/useValidationRules.js';
import { mdiRefresh } from '@mdi/js';
import { debounce } from 'vuetify/lib/util/helpers.mjs';

const props = defineProps<{
    errors:any,
    loading:boolean,
    addressesSuggestionsUrl?:string | null
}>()

const form = defineModel<ForeignNationalEditForm| ForeignNationalCreate>('form',{
  required: true
})

const readonly = computed(() => props.loading)

watch(() => form.value.noPhone, () => {
    if(!form.value.noPhone) return
    form.value.phone = null
})

const countries = ref<Array<Country | undefined>>([])

const countriesApi = useHttp<{}, Array<Country>>()

onMounted(() => {
    loadCountries()
})

const loadCountries = () => {
    countriesApi.get('/storage/countries.json', {
        onSuccess(response, httpResponse) {
            countries.value = response
        },
    })
}

interface Country{
    text: string,
    value: string
}

const rules = useValidationRules()

const suggestions = ref<Array<string>>([])

const addressesSuggestionsApi = useHttp<{suggestion: string | null}, {suggestions:Array<string>}>({
    suggestion: null
})

watch(() => form.value.addressReg, () => {
    debouncedSearch()
})

const search = () => {
    if (!props.addressesSuggestionsUrl) return

    if (!form.value.addressReg) {
        suggestions.value = []
        addressesSuggestionsApi.cancel()
        return
    }

    if(suggestions.value.includes(form.value.addressReg)){
        return 
    }

    addressesSuggestionsApi.cancel()
    addressesSuggestionsApi.suggestion = form.value.addressReg

    addressesSuggestionsApi.get(props.addressesSuggestionsUrl, {
        onSuccess(response) {
            suggestions.value = response.suggestions
        },
    })
}

const debouncedSearch = debounce(search, 1000)
</script>

<template>
    <div class="space-y-5">
        <v-card>
            <v-card-text class="px-6 pt-6">
                <div class="text-xl font-semibold text-high-emphasis">
                    Данные иностранного гражданина
                </div>

                <div class="mt-1 text-sm text-medium-emphasis">
                    Укажите данные в соответствии с нотариальным переводом и паспортом.
                </div>
            </v-card-text>

            <v-card-text class="px-6">
                <div class="mb-4 text-sm font-semibold text-medium-emphasis">
                    Нотариальный перевод
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <v-text-field
                        v-model="form.surname"
                        label="Фамилия на кириллице"
                        :rules="[...rules.required]"
                        :readonly="readonly"
                        :error-messages="errors.surname"
                    />

                    <v-text-field
                        v-model="form.name"
                        label="Имя на кириллице"
                        :rules="[...rules.required]"
                        :readonly="readonly"
                        :error-messages="errors.name"
                    />

                    <AppOptionalInput
                        :form="form"
                        v-model:input="form.patronymic"
                        v-model:checkbox="form.noPatronymic"
                        :input-attr="{
                            label: 'Отчество на кириллице',
                            'error-messages': errors.patronymic
                        }"
                        :checkbox-attr="{
                            label: 'Нет отчества на кириллице',
                            'error-messages': errors.noPatronymic
                        }"
                    />
                </div>
            </v-card-text>

            <v-card-text class="px-6">
                <div class="mb-4 text-sm font-semibold text-medium-emphasis">
                    Паспортные данные
                </div>

                <div class="grid grid-cols-1 items-start gap-5 md:grid-cols-2">
                    <v-text-field
                        v-model="form.surnameLatin"
                        label="Фамилия на латинице"
                        :rules="[...rules.required]"
                        :readonly="readonly"
                        :error-messages="errors.surnameLatin"
                    />

                    <v-text-field
                        v-model="form.nameLatin"
                        label="Имя на латинице"
                        :rules="[...rules.required]"
                        :readonly="readonly"
                        :error-messages="errors.nameLatin"
                    />

                    <AppOptionalInput
                        :form="form"
                        v-model:input="form.patronymicLatin"
                        v-model:checkbox="form.noPatronymicLatin"
                        :input-attr="{
                            label: 'Отчество на латинице',
                            'error-messages': errors.patronymicLatin
                        }"
                        :checkbox-attr="{
                            label: 'Нет отчества на латинице',
                            'error-messages': errors.noPatronymicLatin
                        }"
                    />

                    <v-date-input
                        v-model="form.dateBirth"
                        label="Дата рождения"
                        :rules="[...rules.required]"
                        :readonly="readonly"
                        :error-messages="errors.dateBirth"
                    />
                    <div>
                        <v-autocomplete
                            v-model="form.citizenship"
                            :items="countries"
                            item-title="text"
                            item-value="value"
                            label="Гражданство"
                            :rules="[...rules.required]"
                            :readonly="readonly"
                            :error-messages="errors.citizenship"
                            :loading="countriesApi.processing"
                            :persistent-hint="countriesApi.processing"
                            :hint="countriesApi.processing ? 'Идет загрузка списка стран...' : ''"
                            clearable
                        />

                        <v-btn
                            v-if="! countriesApi.processing && ! countriesApi.wasSuccessful"
                            variant="text"
                            density="compact"
                            :prepend-icon="mdiRefresh"
                            @click="loadCountries"
                            color="error"
                        >Не удалось загрузить список стран</v-btn>
                    </div>

                    <v-radio-group
                        v-model="form.gender"
                        :rules="[...rules.required]"
                        :readonly="readonly"
                        label="Пол"
                        inline
                        :error-messages="errors.gender"
                    >
                        <v-radio label="М" value="M" />
                        <v-radio label="Ж" value="F" />
                    </v-radio-group>

                    <AppOptionalInput
                        :form="form"
                        v-model:input="form.passportSeries"
                        v-model:checkbox="form.noPassportSeries"
                        :input-attr="{
                            label: 'Серия паспорта',
                            'error-messages': errors.passportSeries
                        }"
                        :checkbox-attr="{
                            label: 'Нет серии',
                            'error-messages': errors.noPassportSeries
                        }"
                    />

                    
                    <AppOptionalInput
                        :form="form"
                        :rules="[...rules.required]"
                        v-model:input="form.passportNumber"
                        v-model:checkbox="form.noPassportNumber"
                        :input-attr="{
                            label: 'Номер паспорта',
                            'error-messages': errors.passportNumber
                        }"
                        :checkbox-attr="{
                            label: 'Нет номера',
                            'error-messages': errors.noPassportNumber
                        }"
                    />

                    <v-text-field
                        v-model="form.issuedBy"
                        label="Кем выдан"
                        :rules="[...rules.required]"
                        :readonly="readonly"
                        :error-messages="errors.issuedBy"
                        clearable
                    />

                    <v-date-input
                        v-model="form.issuedDate"
                        label="Дата выдачи"
                        :rules="[...rules.required]"
                        :readonly="readonly"
                        :error-messages="errors.issuedDate"
                    />
                </div>
            </v-card-text>

            <v-card-text class="px-6">
                <div class="mb-4 text-sm font-semibold text-medium-emphasis">
                    Адрес регистрации
                </div>
                
                <v-combobox
                    v-model="form.addressReg"
                    label="Адрес"
                    :rules="[...rules.required]"
                    :readonly="readonly"
                    :error-messages="errors.addressReg"
                    :items="suggestions"
                    :loading="addressesSuggestionsApi.processing"
                    :no-filter="true"
                    :hide-no-data="true"
                />
            </v-card-text>

            <v-card-text class="px-6 pb-6">
                <div class="mb-4 text-sm font-semibold text-medium-emphasis">
                    Контакты
                </div>

                <div class="max-w-md">
                    <v-number-input
                        v-model="form.phone"
                        label="Номер телефона"
                        placeholder="0123456789"
                        prefix="+7"
                        maxlength="10"
                        :readonly="readonly"
                        control-variant="hidden"
                        :disabled="form.noPhone"
                        :error-messages="errors.phone"
                        :rules="[...rules.required, ...rules.phone]"
                    />

                    <v-checkbox
                        v-model="form.noPhone"
                        label="Нет номера"
                        :error-messages="errors.noPhone"
                        hide-details="auto"
                    />
                </div>
            </v-card-text>
        </v-card>

        <v-card class="overflow-hidden rounded-xl">
            <v-card-text class="px-6 pt-6">
                <div class="text-lg font-semibold text-high-emphasis">
                    Дополнительная информация
                </div>

                <div class="mt-1 text-sm text-medium-emphasis">
                    Необязательный комментарий.
                </div>
            </v-card-text>

            <v-card-text class="px-6 pb-6">
                <v-textarea
                    v-model="form.comment"
                    label="Комментарий"
                    placeholder="Введите комментарий..."
                    auto-grow
                    rows="3"
                    :error-messages="errors.comment"
                />
            </v-card-text>

            
        </v-card>
        
    </div>
</template>