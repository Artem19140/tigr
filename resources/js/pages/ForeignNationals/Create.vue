<script setup lang="ts">
import ExamEnrollment from '@/components/Exam/ExamEnrollment.vue';
import { ForeignNationalCreate } from '@/interfaces/ForeignNational';
import { Head, router, useHttp } from '@inertiajs/vue3';
import ForeignNationalForm from './Components/ForeignNationalForm.vue';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import { useConfirm } from '@/composables/useConfirm.js';
import { Endpoint, RedirectUrl } from '@/interfaces/Interfaces.js';
import Matches from './Components/Matches.vue';

const props = defineProps<{
	// backUrl: string,
	// storeUrl: string,
    documentConstraints: {
        mimes: Array<string>,
        maxSizeMb: number
    },
    // findMatchesUrl: string,
    // addressesSuggestionsUrl: string | null,
    actions: {
        back: {
            endpoint: Endpoint
        }
        store: {
            endpoint: Endpoint
        }
        findMatches: {
            endpoint: Endpoint
        }
        addressesSuggestions: {
            endpoint: Endpoint
        }
        countries: {
            endpoint: Endpoint
        }
    }
}>()

defineOptions({
  layout: [EmployeeLayout]
})

const form = useHttp<ForeignNationalCreate, RedirectUrl>({
  surname: '', 
  name:'',
  patronymic:"",
  noPatronymic:false,
  surnameLatin:'',
  nameLatin:'',
  patronymicLatin:"",
  noPatronymicLatin:false,
  passportNumber:"",
  passportSeries:"",
  noPassportNumber:false,
  noPassportSeries:false,
  issuedBy:null,
  issuedDate:null,
  citizenship: undefined,
  phone: null,
  dateBirth:null,
  passport:undefined,
  passportTranslate:undefined,
  examId: undefined,
  gender:"",
  hasPayment:false,
  comment:null,
  addressReg: undefined,
  noPhone:false
})

// const form = useHttp<ForeignNationalCreate, RedirectUrl>({
//   surname: 'Иванов',
//   name: 'Алексей',
//   patronymic: 'Петрович',
//   noPatronymic: false,
//   surnameLatin: 'Ivanov',
//   nameLatin: 'Alex',
//   patronymicLatin: 'Petrovich',
//   noPatronymicLatin: false,
//   passportNumber: String(Math.floor(Math.random() * 999999)),
//   passportSeries: 'AB',
//   noPassportNumber: false,
//   noPassportSeries: false,
//   issuedBy: 'Department of Internal Affairs',
//   issuedDate: '2020-05-15',
//   citizenship: "AZ",
//   phone: '9991234567',
//   dateBirth: '1995-08-21',
//   passport: undefined,
//   passportTranslate: undefined,
//   examId: undefined,
//   gender: 'M',
//   hasPayment: false,
//   comment: 'Test foreign national',
//   addressReg: 'Moscow, Lenina Street, 10, Apt. 25',
//   noPhone: false
// })

const create = async () => {
    form.submit(
        props.actions.store.endpoint.method, 
        props.actions.store.endpoint.url, {
            onSuccess:(response) => {
            router.visit(response.redirectUrl)
        }
    })
}

const cancel = async () => {
    const {confirmOpen} = useConfirm()
    if (form.isDirty) {
        const ok = await confirmOpen('Отменить добавление ИГ?')
        if(!ok) return

    }
    form.cancel()
    router.visit(props.actions.back.endpoint.url, {
        method:props.actions.back.endpoint.method
    })
}

</script>


<template>
    <Head title="Создание ИГ" />

    <v-container>
        <div class="mx-auto" style="max-width: 56rem;">
            <div class="mb-4">
                <h1 class="text-headline-medium">Экзамен</h1>
                <div class="mt-1 text-body-small text-medium-emphasis">
                    Выберите экзамен, на который необходимо записать иностранного гражданина.
                </div>
            </div>

            <v-card class="mb-5">
                <v-card-text>
                    <ExamEnrollment
                        v-model:exam-id="form.examId"
                        v-model:has-payment="form.hasPayment"
                        :exam-validation-errors="form.errors.examId"
                    />
                </v-card-text>
            </v-card>

            <div class="mb-4">
                <div class="text-headline-medium">
                    Данные иностранного гражданина
                </div>

                <div class="text-body-small text-medium-emphasis mt-1">
                    Укажите данные в соответствии с нотариальным переводом и паспортом.
                </div>
            </div>

            <ForeignNationalForm
                v-model:form="form"
                :loading="form.processing"
                :errors="form.errors"
                :addressesSuggestions="actions.addressesSuggestions"
                :countries="actions.countries"
            />

            <v-card class="mt-6">
                <v-card-text class="px-6 pt-6">
                    <div class="text-title-large text-high-emphasis">
                        Документы
                    </div>

                    <div class="mt-1 text-body-small text-medium-emphasis">
                        Загрузите необходимые документы.
                    </div>
                </v-card-text>

                <v-card-text class="px-6">
                    <v-sheet class="rounded-lg px-4 py-3 text-body-small text-medium-emphasis" color="surface-variant">
                        Допустимы файлы формата
                        <span class="font-weight-medium">{{ documentConstraints.mimes.join().toUpperCase() }}</span>.
                        Максимальный размер —
                        <span class="font-weight-medium">{{ documentConstraints.maxSizeMb }} MB</span>.
                    </v-sheet>
                </v-card-text>

                <v-card-text class="px-6 pb-6">
                    <v-row>
                        <v-col cols="12" md="6">
                            <v-file-upload
                                v-model="form.passport"
                                density="comfortable"
                                clearable
                                accept=".pdf,application/pdf"
                                :readonly="form.processing"
                                :error-messages="form.errors.passport"
                                title="Скан паспорта"
                            />
                        </v-col>

                        <v-col cols="12" md="6">
                            <v-file-upload
                                v-model="form.passportTranslate"
                                density="comfortable"
                                clearable
                                accept=".pdf,application/pdf"
                                :readonly="form.processing"
                                :error-messages="form.errors.passportTranslate"
                                title="Перевод паспорта"
                            />
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </div>
    </v-container>

    <div class="position-sticky d-flex justify-center" style="bottom: 76px; z-index: 20; pointer-events: none;">
        <Matches
            v-if="actions.findMatches"
            style="pointer-events: auto;"
            :findMatches="actions.findMatches"
            :form="form"
        />
    </div>

    <v-sheet
        class="position-sticky"
        style="bottom: 0; z-index: 10;"
        border="t"
        color="background"
    >
        <v-container class="py-3">
            <div class="mx-auto d-flex align-center justify-space-between ga-4" style="max-width: 56rem;">
                <div v-if="form.hasErrors" class="text-body-small text-error">
                    Есть ошибки. Проверьте заполненные поля.
                </div>

                <div v-else class="flex-grow-1" />

                <div class="d-flex align-center flex-shrink-0 ga-2">
                    <v-btn variant="text" :disabled="form.processing" @click="cancel">
                        Отмена
                    </v-btn>

                    <v-btn color="primary" :disabled="form.processing" :loading="form.processing" @click="create">
                        Добавить
                    </v-btn>
                </div>
            </div>
        </v-container>
    </v-sheet>
</template>