<script setup lang="ts">
import { DateFormatter } from '@/helpers/DateFormatter';
import { ForeignNationalView } from '@/interfaces/ForeignNational';
import EnrollmentsList from './Components/EnrollmentsList.vue';
import Documents from './Components/Documents.vue';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import EnrollmentModal from './Components/EnrollmentModal.vue';
import { computed, onMounted, ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { useFileViewer } from '@/composables/useFileViewer.js';
import { mdiAlertCircleOutline, mdiArrowRight, mdiCircleSmall } from '@mdi/js';
import { Endpoint } from '@/interfaces/Interfaces.js';

const props = defineProps<{
	foreignNational:{
		data: ForeignNationalView
	},
    documentConstraints: {
        mimes: Array<string>,
        maxSizeMb: number
    },
    redirectUrl: string | undefined,
    actions: {
        enroll: {
            endpoint: Endpoint
        } | undefined,
        edit: {
            endpoint: Endpoint
        } | undefined,
        redirect: {
            endpoint: Endpoint
        } | undefined
    }
    // needFillData: {
    //     needFill: boolean,
    //     emptyFields: Array<string>
    // }
}>()

defineOptions({
  	layout: [EmployeeLayout]
})

function formatPhoneNumber(cleaned: string | null) {
	if (!cleaned || cleaned.length !== 10 || !/^\d+$/.test(cleaned)) {
		return "+7 (___) ___-__-__"; 
	}
	return (
		"+7 (" +
		cleaned.substring(0, 3) + ") " +
		cleaned.substring(3, 6) + "-" +
		cleaned.substring(6, 8) + "-" +
		cleaned.substring(8, 10)
	);
}
const isOpen = ref<boolean>(false)

const personalData = computed(() => [
    {
        label: 'ФИО (лат.)',
        value: props.foreignNational.data.fullNameLatin,
    },
    {
        label: 'Дата рождения',
        value: new DateFormatter(
            props.foreignNational.data.dateBirth ?? ''
        ).format('d.m.Y'),
    },
    {
        label: 'Паспорт',
        value: [
            props.foreignNational.data.fullPassport,
            props.foreignNational.data.issuedBy,
            props.foreignNational.data.issuedDate
                ? new DateFormatter(
                    props.foreignNational.data.issuedDate
                ).format('d.m.Y')
                : null,
        ]
            .filter(Boolean)
            .join(' / '),
    },
    {
        label: 'Телефон',
        value: formatPhoneNumber(props.foreignNational.data.phone),
    },
    {
        label: 'Ответственный',
        value: props.foreignNational.data.creatorFullName,
    },
])

onMounted(() => {
    if(props.redirectUrl){
        useFileViewer().open(props.redirectUrl)
    }
})
</script>


<template>
    <Head :title="foreignNational.data.fullName" />

    <v-container>
        <div class="mx-auto d-flex flex-column ga-5" style="max-width: 56rem;">
            <div>
                <v-row  align="center" justify="space-between">
                    <v-col cols="12" sm="auto" class="flex-grow-1">
                        <h1 class="text-headline-medium text-high-emphasis">
                            {{ foreignNational.data.fullName }}
                        </h1>

                        <div class="d-flex flex-wrap align-center ga-2 mt-2 text-body-small text-medium-emphasis">
                            <span>ID {{ foreignNational.data.id }}</span>

                            <v-icon
                                :icon="mdiCircleSmall"
                                size="16"
                            />

                            <span>{{ foreignNational.data.citizenship }}</span>
                        </div>
                    </v-col>

                    <v-col cols="12" sm="auto">
                        <div class="d-flex align-center justify-end ga-2">
                            <v-btn
                                v-if="actions.edit"
                                variant="text"
                                @click="router.visit(actions.edit.endpoint.url, { 
                                    method:actions.edit.endpoint.method,
                                    replace: true 
                                })"
                            >
                                Редактировать
                            </v-btn>

                            <v-btn
                                v-if="actions.enroll"
                                color="primary"
                                @click="isOpen = true"
                            >
                                Записать
                            </v-btn>
                        </div>
                    </v-col>
                </v-row>
            </div>

            <v-card>
                <v-card-text class="pa-0">
                    <template
                        v-for="(item, index) in personalData"
                        :key="item.label"
                    >
                        <v-row class="px-6 py-4">
                            <v-col cols="12" sm="4">
                                <div class="text-body-small font-weight-medium text-medium-emphasis">
                                    {{ item.label }}
                                </div>
                            </v-col>

                            <v-col cols="12" sm="8">
                                <div
                                    class="text-body-medium text-high-emphasis"
                                    style="overflow-wrap: anywhere;"
                                >
                                    {{ item.value || '—' }}
                                </div>
                            </v-col>
                        </v-row>

                        <v-divider v-if="index !== personalData.length - 1" />
                    </template>
                </v-card-text>
            </v-card>

            <v-card
                title="Документы"
                subtitle="Загруженные документы иностранного гражданина."
            >
                <v-card-text>
                    <Documents
                        :documents="foreignNational.data.documents"
                        :allowed-mimes="documentConstraints.mimes"
                        :max-size-mb="documentConstraints.maxSizeMb"
                    />
                </v-card-text>
            </v-card>

            <v-card
                :title="`Записи (${foreignNational.data.enrollments.length})`"
                subtitle="История записей на экзамены."
            >
                <v-card-text>
                    <EnrollmentsList
                        :enrollments="foreignNational.data.enrollments"
                    />
                </v-card-text>
            </v-card>
        </div>
    </v-container>

    <EnrollmentModal
        v-model="isOpen"
        :foreign-national-id="foreignNational.data.id"
        v-if="actions.enroll"
        :enroll="actions.enroll"
    />
</template>