<script setup lang="ts">
import { debounce } from '@/helpers/debounce';
import { Endpoint } from '@/interfaces/Interfaces';
import { router, useHttp } from '@inertiajs/vue3';
import { mdiAccountOutline, mdiAccountSearchOutline, mdiChevronDown, mdiChevronRight } from '@mdi/js';
import { computed, ref, watch } from 'vue';

const props = defineProps<{
    form: {
        name:string,
        surname:string,
        patronymic:string | undefined,
        passportNumber:string | undefined
        passportSeries:string | undefined
    },
    findMatches: {
        endpoint: Endpoint
    }
}>()

interface Match{
    id: number,
    fullName: string,
    passport: string,
    showUrl: string
}

const matchesCount = computed(() => matches.value.length)

const matches = ref<Match[]>([])

const matchApi = useHttp<{
    surname: string | undefined
    name: string | undefined
    patronymic: string | undefined
    passportSeries: string | undefined
    passportNumber: string | undefined
}, {matches: Array<Match>}>({
    surname: undefined,
    name: undefined,
    patronymic:  undefined,
    passportSeries:  undefined,
    passportNumber:  undefined
})

watch([
    () => props.form.surname,
    () => props.form.name,
    () => props.form.patronymic,
    () => props.form.passportSeries,
    () => props.form.passportNumber
], () => {
    if(
        ! props.form.surname && ! props.form.name &&
        ! props.form.patronymic && ! props.form.passportSeries &&
        ! props.form.passportNumber 
    ){
        matches.value = []
        return 
    }
    
    matchApi.cancel()
    debounceMatchRequest ()
})

const debounceMatchRequest = debounce(
    () => matchRequest()
, 1000)

const matchRequest = () => {
    matchApi.surname = props.form.surname
    matchApi.name = props.form.name
    matchApi.patronymic = props.form.patronymic
    matchApi.passportSeries = props.form.passportSeries
    matchApi.passportNumber = props.form.passportNumber
    
    matchApi.submit(
        props.findMatches.endpoint.method,
        props.findMatches.endpoint.url, {
            onSuccess(response, httpResponse) {
                matches.value = response.matches
            },
    })
}
</script>



<template>
    <div
        v-if="matches.length"
        class="d-inline-flex flex-wrap align-center ga-2 rounded-lg border px-3 py-2"
        style="
            background-color: rgb(var(--v-theme-surface));
            color: rgb(var(--v-theme-on-surface));
            border-color: rgba(var(--v-border-color), var(--v-border-opacity));
        "
    >
        <v-icon
            :icon="mdiAccountSearchOutline"
            size="18"
            color="medium-emphasis"
        />

        <span class="text-body-small text-medium-emphasis">
            Похожие записи
        </span>

        <template v-if="matchApi.processing">
            <v-progress-circular
                indeterminate
                size="14"
                width="2"
                color="primary"
            />

            <span class="text-body-small text-medium-emphasis">
                Поиск...
            </span>
        </template>

        <template v-else>
            <v-chip
                size="small"
                density="comfortable"
                color="error"
                variant="tonal"
            >
                {{ matchesCount }}
            </v-chip>

            <v-menu
                v-if="matchesCount"
                location="top"
                :close-on-content-click="true"
            >
                <template #activator="{ props }">
                    <v-btn
                        v-bind="props"
                        variant="text"
                        size="small"
                        color="primary"
                        :append-icon="mdiChevronDown"
                        density="comfortable"
                    >
                        Показать
                    </v-btn>
                </template>

                <v-card min-width="300" max-width="360">
                    <v-card-text class="pb-3">
                        <div class="text-title-small">
                            Возможные совпадения
                        </div>

                        <div class="text-body-small text-medium-emphasis mt-1">
                            Найдено записей: {{ matchesCount }}
                        </div>
                    </v-card-text>

                    <v-divider />

                    <v-list density="compact" class="py-1">
                        <v-list-item
                            v-for="match in matches"
                            :key="match.id"
                            :title="match.fullName"
                            :subtitle="match.passport"
                            :prepend-icon="mdiAccountOutline"
                            :append-icon="mdiChevronRight"
                            @click="router.visit(match.showUrl)"
                        />
                    </v-list>
                </v-card>
            </v-menu>

            <span
                v-else
                class="text-body-small text-medium-emphasis"
            >
                Не найдено
            </span>
        </template>
    </div>
</template>