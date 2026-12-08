<script setup lang="ts">
import { Center } from '@/interfaces/Center';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import { Head, router } from '@inertiajs/vue3';

const props = defineProps<{
  center : {
    data: Center
  },
  editUrl: string
}>()

defineOptions({
  layout: [EmployeeLayout],
})

const centerData = [
  {label:'Название', value: props.center.data.name},
  {label:'Короткое название', value: props.center.data.shortName},
  {label:'ОГРН', value: props.center.data.ogrn},
  {label:'ИНН', value: props.center.data.inn},
  {label:'Юридический адрес', value: props.center.data.registeredAddress},
  {label:'Адрес выдачи сертификатов', value: props.center.data.certificatesIssueAddress},
  {label:'Директор', value:props.center.data.directorFio},
  {label:'Председатель комиссии', value:props.center.data.commissionChairman},
  {label:'Название (в родительном падеже)', value:props.center.data.nameGenitive},
  {label:'Временная зона', value:props.center.data.timeZone}
]
</script>


<template>
    <Head title="Данные центра" />

    <v-container max-width="700">
        <v-card>
            <v-card-text class="px-4 px-sm-6 pt-5 pt-sm-6">
                <div class="text-title-large text-high-emphasis">
                    Данные центра
                </div>

                <div class="mt-1 text-body-small text-medium-emphasis">
                    Основная информация об экзаменационном центре.
                </div>
            </v-card-text>

            <v-card-text class="px-4 px-sm-6">
                <v-list
                    class=""
                    bg-color="surface"
                    lines="two"
                >
                    <template
                        v-for="(data, index) in centerData"
                        :key="index"
                    >
                        <v-list-item class="px-4 py-3">
                            <div class="d-flex flex-column flex-sm-row ga-1 ga-sm-6">
                                <div
                                    class="text-body-small font-weight-medium text-medium-emphasis flex-shrink-0"
                                    style="width: 180px;"
                                >
                                    {{ data.label }}
                                </div>

                                <div
                                    class="text-body-medium font-weight-medium text-high-emphasis"
                                    style="white-space: pre-wrap; overflow-wrap: anywhere;"
                                >
                                    {{ data.value || '—' }}
                                </div>
                            </div>
                        </v-list-item>

                        <v-divider v-if="index !== centerData.length - 1" />
                    </template>
                </v-list>
            </v-card-text>

            <v-divider />

            <v-card-actions class="justify-end px-4 px-sm-6 py-4">
                <v-btn
                    color="primary"
                    variant="flat"
                    @click="router.visit(editUrl)"
                >
                    Редактировать
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-container>
</template>