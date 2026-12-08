<script setup lang="ts">
import { RedirectUrl } from '@/interfaces/Interfaces';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import { Head, useHttp } from '@inertiajs/vue3';

const props=defineProps<{
    availabilityUrl: string
}>()

defineOptions({
  layout: [EmployeeLayout],
})

const http = useHttp<FrdoExport, RedirectUrl>({
    date:null,
    type:null
})

const  download = () => {
    http.get(props.availabilityUrl, {
        onSuccess:(response) => {
            if(response.redirectUrl){
                window.open(response.redirectUrl)
            }     
        }
    })
}

interface FrdoExport{
    date:string | null,
    type: string | null
}

const items = [
    { name: 'Сертификаты', type : 'certificates'},
    { name: 'Справки', type : 'references'}
]
</script>


<template>
    <Head title="ФИС ФРДО" />

    <v-container>
        <div class="mx-auto" style="max-width: 36rem;">
            <v-card
                title="ФИС ФРДО"
                subtitle="Выберите тип и дату для формирования данных."
            >
                <v-card-text class="px-6">
                    <div class="d-flex flex-column ga-4">
                        <v-autocomplete
                            v-model="http.type"
                            label="Тип"
                            :items="items"
                            item-value="type"
                            item-title="name"
                            :error-messages="http.errors.type"
                            clearable
                            variant="outlined"
                            density="comfortable"
                        />

                        <v-date-input
                            v-model="http.date"
                            label="Дата"
                            :error-messages="http.errors.date"
                            :disabled="http.type === null"
                            variant="outlined"
                            density="comfortable"
                        />
                    </div>

                    <v-alert
                        type="info"
                        variant="tonal"
                        density="comfortable"
                        class="mt-5"
                    >
                        Все попытки за выбранный день должны быть закончены и проверены.
                    </v-alert>

                    <div class="d-flex justify-end mt-5">
                        <v-btn
                            color="primary"
                            :disabled="
                                !http.date ||
                                http.type === null ||
                                http.processing
                            "
                            :loading="http.processing"
                            @click="download"
                        >
                            Выгрузить
                        </v-btn>
                    </div>
                </v-card-text>
            </v-card>
        </div>
    </v-container>
</template>