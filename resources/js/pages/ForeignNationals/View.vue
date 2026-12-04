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
import { mdiAlertCircleOutline, mdiArrowRight } from '@mdi/js';

const props = defineProps<{
	foreignNational:{
		data: ForeignNationalView
	},
    editUrl: string,
    enrollUrl: string,
    documentConstraints: {
        mimes: Array<string>,
        maxSizeMb: number
    },
    redirectUrl: string | undefined,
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
        <div class="mx-auto max-w-4xl space-y-5">

            <div class="flex items-start justify-between gap-6 max-sm:flex-col">
                <div class="min-w-0">
                    <h1 class="text-2xl font-semibold tracking-tight text-high-emphasis">
                        {{ foreignNational.data.fullName }}
                    </h1>

                    <div class="mt-1 flex flex-wrap items-center gap-2 text-sm text-medium-emphasis">
                        <span>ID {{ foreignNational.data.id }}</span>
                        <span class="text-gray-300">•</span>
                        <span>
                            {{ foreignNational.data.citizenship }}
                        </span>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2  max-sm:justify-center">
                    <v-btn
                        v-if="editUrl"
                        variant="text"
                        @click="router.visit(editUrl, { replace: true })"
                    >
                        Редактировать
                    </v-btn>

                    <v-btn
                        color="primary"
                        v-if="enrollUrl"
                        @click="isOpen = true"
                    >Записать</v-btn>
                </div>
            </div>

            
            <!-- <v-card
                v-if="needFillData.needFill"
                color="error"
                variant="tonal"
            >
                <v-card-text class="pa-4">
                    <div class="d-flex align-center ga-3">
                        <v-avatar
                            color="error"
                            variant="flat"
                            size="44"
                        >
                            <v-icon
                                :icon="mdiAlertCircleOutline"
                                color="white"
                                size="26"
                            />
                        </v-avatar>

                        <div class="flex-grow-1">
                            <div class="text-subtitle-1 font-weight-bold">
                                Не все обязательные поля заполнены
                            </div>

                            <div class="text-body-2 mt-1">
                                <div class="mb-2">
                                    Для продолжения необходимо заполнить:
                                </div>

                                <div class="d-flex flex-wrap ga-2">
                                    <v-chip
                                        v-for="(field, index) in needFillData.emptyFields"
                                        :key="index"
                                        color="error"

                                        size="small"
                                    >
                                        {{ field }}
                                    </v-chip>
                                </div>
                            </div>
                        </div>

                        <v-btn
                            color="error"
                            variant="flat"
                            :append-icon="mdiArrowRight"
                            class="text-none"
                            @click="router.visit(editUrl, {
                                replace: true
                            })"
                        >
                            Заполнить
                        </v-btn>
                    </div>
                </v-card-text>
            </v-card> -->


            <v-card>
                <v-card-text>
                    <div
                        v-for="(item, index) in personalData"
                        :key="item.label"
                        class="grid grid-cols-1 gap-1 py-4 sm:grid-cols-[180px_1fr] sm:gap-6"
                        :class="{
                            'border-b border-gray-100': index !== personalData.length - 1
                        }"
                    >
                        <div class="text-sm font-medium text-medium-emphasis">
                            {{ item.label }}
                        </div>

                        <div class="break-words text-sm font-medium text-high-emphasis">
                            {{ item.value || '—' }}
                        </div>
                    </div>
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
                :title="`Записи (${ foreignNational.data.enrollments.length })`"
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
        :enrollUrl="enrollUrl"
    />
</template>