<script setup lang="ts">
import ExamEnrollment from '@/components/Exam/ExamEnrollment.vue';
import { ForeignNationalCreate } from '@/interfaces/ForeignNational';
import { Head, router, useHttp } from '@inertiajs/vue3';
import ForeignNationalForm from './Components/ForeignNationalForm.vue';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import { useConfirm } from '@/composables/useConfirm.js';
import { RedirectUrl } from '@/interfaces/Interfaces.js';
import Matches from './Components/Matches.vue';

const props = defineProps<{
	backUrl: string,
	storeUrl: string,
    documentConstraints: {
        mimes: Array<string>,
        maxSizeMb: number
    },
    findMatchesUrl: string,
    addressesSuggestionsUrl: string | null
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
     form.post(props.storeUrl, {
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
    router.visit(props.backUrl)
}

</script>

<template>
    <Head title="Создание ИГ" />
    
    <v-container>
        <div class="mx-auto max-w-4xl space-y-5">
            
            <v-card>
                <v-card-text class="px-6 pt-6">
                    <div class="text-xl font-semibold text-high-emphasis">
                        Экзамен
                    </div>

                    <div class="mt-1 text-sm text-medium-emphasis">
                        Выберите экзамен, на который необходимо записать иностранного гражданина.
                    </div>
                </v-card-text>

                <v-card-text class="px-6 pb-6">
                    <ExamEnrollment
                        v-model:exam-id="form.examId"
                        v-model:has-payment="form.hasPayment"
                        :exam-validation-errors="form.errors.examId"
                    />
                </v-card-text>
            </v-card>
            
            <ForeignNationalForm
                v-model:form="form"
                :loading="form.processing"
                :errors="form.errors"
                :findMatchesUrl="findMatchesUrl"
                :addressesSuggestionsUrl="addressesSuggestionsUrl ?? ''"
            />

            <v-card>
                <v-card-text class="px-6 pt-6">
                    <div class="text-xl font-semibold text-high-emphasis">
                        Документы
                    </div>

                    <div class="mt-1 text-sm text-medium-emphasis">
                        Загрузите необходимые документы.
                    </div>
                </v-card-text>

                <v-card-text class="px-6">
                    <div class="rounded-lg bg-gray-50 px-4 py-3 text-sm text-medium-emphasis">
                        Допустимы файлы формата
                        <span class="font-medium text-medium-emphasis">{{ documentConstraints.mimes.join().toUpperCase() }}</span>.
                        Максимальный размер —
                        <span class="font-medium text-medium-emphasis">{{ documentConstraints.maxSizeMb }} MB</span>.
                    </div>
                </v-card-text>

                <v-card-text class="px-6 pb-6">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <v-file-upload
                            v-model="form.passport"
                            density="comfortable"
                            clearable
                            accept=".pdf,application/pdf"
                            :readonly="form.processing"
                            :error-messages="form.errors.passport"
                            title="Скан паспорта"
                        />

                        <v-file-upload
                            v-model="form.passportTranslate"
                            density="comfortable"
                            clearable
                            accept=".pdf,application/pdf"
                            :readonly="form.processing"
                            :error-messages="form.errors.passportTranslate"
                            title="Перевод паспорта"
                        />
                    </div>
                </v-card-text>
            </v-card>
        </div>
        
    </v-container>

    <div class="sticky bottom-[76px] z-20 flex justify-center pointer-events-none">
        <Matches
            v-if="findMatchesUrl"
            class="pointer-events-auto"
            :findMatchesUrl="findMatchesUrl"
            :form="form"
        />
    </div>

    <div class="sticky bottom-0 z-10 border-t border-gray-200 bg-background px-4 py-3 backdrop-blur-md">
        <div class="mx-auto max-w-4xl">
            <div class="flex items-center justify-between gap-4">
                <div v-if="form.hasErrors" class="text-sm text-red-600">
                    Есть ошибки. Проверьте заполненные поля.
                </div>

                <div v-else class="flex-1" />

                <div class="flex shrink-0 items-center gap-2">
                    <v-btn variant="text" :disabled="form.processing" @click="cancel">
                        Отмена
                    </v-btn>

                    <v-btn color="primary" :disabled="form.processing" :loading="form.processing" @click="create">
                        Добавить
                    </v-btn>
                </div>
            </div>
        </div>
    </div>
</template>