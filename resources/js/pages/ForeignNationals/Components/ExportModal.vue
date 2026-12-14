<script setup lang="ts">
import AppPeriodDate from '@/components/UI/AppPeriodDate/AppPeriodDate.vue';
import { Country, Endpoint, RedirectUrl } from '@/interfaces/Interfaces';
import { useHttp } from '@inertiajs/vue3';
import { mdiRefresh } from '@mdi/js';
import { ref, watch } from 'vue';

const props = defineProps<{
	exportAction: {
        endpoint: Endpoint 
    } | undefined
}>()

const isOpen = defineModel<boolean>({default: false})
const countries = ref<Array<Country | undefined>>([])

const exportApi = useHttp<ExportForm, RedirectUrl>({
    dateFrom: undefined,
    dateTo: undefined,
    citizenship: undefined
})

interface ExportForm {
    dateFrom: string | undefined,
    dateTo: string | undefined,
    citizenship: string | undefined,
}

const executeExport = () => {
    if(! props.exportAction) return 

    exportApi.submit(
        props.exportAction.endpoint.method, 
        props.exportAction.endpoint.url, {
            onSuccess(response, httpResponse) {
                window.open(response.redirectUrl)
            },
        })
}

const countriesApi = useHttp<{}, Array<Country>>()
    
const loadCountries = () => {
    countriesApi.get('/storage/countries.json', {
        onSuccess(response, httpResponse) {
            countries.value = response
        },
    })
}

watch(() => isOpen.value, (isOpen) => {
    if(countries.value.length) return

    loadCountries()
})

const close = () => {
    isOpen.value = false
    exportApi.dateFrom = undefined
    exportApi.dateTo = undefined
    exportApi.citizenship = undefined
    exportApi.cancel()
}
</script>

<template>
    <v-dialog
        v-model="isOpen"
        max-width="500"
        persistent
    >
        <v-card
            title="Экспорт иностранных граждан"
        >
            <v-card-text>
                <div class="d-flex flex-column ga-4">
                        <app-period-date
                            v-model:date-from="exportApi.dateFrom"
                            v-model:date-to="exportApi.dateTo"
                            :errors="exportApi.errors"
                        />
                        <div>
                            <v-autocomplete
                                label="Гражданство"
                                name="citizenship"
                                v-model="exportApi.citizenship"
                                :error-messages="exportApi.errors.citizenship"
                                :items="countries"
                                item-title="text"
                                item-value="value"
                                :loading="countriesApi.processing"
                                :persistent-hint="countriesApi.processing"
                                :hint="countriesApi.processing ? 'Идет загрузка списка стран...' : ''"
                                clearable
                            />

                            <v-btn
                                v-if="!countriesApi.processing && !countriesApi.wasSuccessful"
                                variant="text"
                                density="compact"
                                :prepend-icon="mdiRefresh"
                                @click="loadCountries"
                                color="error"
                            >
                                Не удалось загрузить список стран
                            </v-btn>
                        </div>
                </div>
            </v-card-text>

            <v-card-actions>
                <v-spacer />

                <v-btn 
                    text="Отмена"
                    variant="text"
                    @click="close"
                />

                <v-btn 
                    text="Скачать"
                    color="primary"
                    variant="flat"
                    @click="executeExport"
                    :loading="exportApi.processing"
                />
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>