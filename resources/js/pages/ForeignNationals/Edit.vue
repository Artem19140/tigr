<script setup lang="ts">
import { DateFormatter } from '@/helpers/DateFormatter';
import {  ForeignNationalEdit, ForeignNationalEditForm } from '@/interfaces/ForeignNational';
import { Head, router, useForm, useHttp } from '@inertiajs/vue3';
import ForeignNationalForm from './Components/ForeignNationalForm.vue';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import { ref } from 'vue';
import { useConfirm } from '@/composables/useConfirm.js';
import { Endpoint, RedirectUrl } from '@/interfaces/Interfaces.js';

const props = defineProps<{
    foreignNational:{
        data:ForeignNationalEdit
    },
    actions: {
        back: {
            endpoint: Endpoint
        }
        update: {
            endpoint: Endpoint
        }
        countries: {
            endpoint: Endpoint
        }
    }
}>()

const foreignNational = ref<ForeignNationalEdit>(props.foreignNational.data)

defineOptions({
  layout: [EmployeeLayout]
})

const form = useHttp<ForeignNationalEditForm, RedirectUrl>({
    surname: foreignNational.value.surname, 
    name: foreignNational.value.name,
    patronymic: foreignNational.value.patronymic ?? "",
    surnameLatin: foreignNational.value.surnameLatin,
    nameLatin: foreignNational.value.nameLatin,
    patronymicLatin: foreignNational.value.patronymicLatin ?? "",
    passportNumber: foreignNational.value.passportNumber,
    passportSeries: foreignNational.value.passportSeries,
    issuedBy: foreignNational.value.issuedBy,
    issuedDate: new DateFormatter(foreignNational.value.issuedDate ?? '').format('Y-m-d') ?? '',
    citizenship: foreignNational.value.citizenship ,
    phone: foreignNational.value.phone ?? null,
    dateBirth: new DateFormatter(foreignNational.value.dateBirth ?? '').format('Y-m-d') ?? '',
    gender: foreignNational.value.gender,
    comment: foreignNational.value.comment,
    addressReg: foreignNational.value.addressReg,
    noPatronymic: foreignNational.value.patronymic ? false  : true,
    noPassportNumber:foreignNational.value.passportNumber ? false : true,
    noPassportSeries:foreignNational.value.passportSeries ? false : true,
    noPatronymicLatin:foreignNational.value.patronymicLatin ? false  : true,
    noPhone: foreignNational.value.phone ? false  : true,
})

const cancel = async () => {
    if(form.isDirty){
        const {confirmOpen} = useConfirm()
        const ok = await confirmOpen('Отменить редактирование?')
        if(!ok) return
    }   
    form.resetAndClearErrors()
    router.visit(props.actions.back.endpoint.url, {
        method: props.actions.back.endpoint.method,
        replace:true
    })
}

const update = () => {
    form.submit(
        props.actions.update.endpoint.method, 
        props.actions.update.endpoint.url,
        { 
            onSuccess(response, httpResponse) {
                router.visit(response.redirectUrl)
            },    
        }
    )
}
</script>


<template>
    <Head title="Редактирование ИГ" />

    <v-container>
        <div class="mx-auto w-100 d-flex flex-column ga-5" style="max-width: 56rem;">
            <div>
                <h1 class="text-headline-medium text-high-emphasis">
                    Редактирование ИГ
                </h1>

                <div class="d-flex align-center flex-wrap ga-2 mt-1 text-body-small text-medium-emphasis">
                    <span>{{ foreignNational.fullName }}</span>
                    <span>•</span>
                    <span>ID {{ foreignNational.id }}</span>
                    <span>•</span>
                    <span>{{ foreignNational.citizenship }}</span>
                </div>
            </div>

            <ForeignNationalForm
                v-model:form="form"
                :errors="form.errors"
                :loading="form.processing"
                :countries="actions.countries"
            />

            <div class="d-flex flex-column-reverse flex-sm-row align-sm-center justify-space-between ga-3 pb-6">
                <div
                    v-if="form.hasErrors"
                    class="text-body-small text-error"
                >
                    Есть ошибки. Проверьте заполненные поля.
                </div>

                <v-spacer v-else />

                <div class="d-flex justify-end flex-wrap ga-2">
                    <v-btn
                        variant="text"
                        :disabled="form.processing"
                        @click="cancel"
                    >
                        Отмена
                    </v-btn>

                    <v-btn
                        color="primary"
                        variant="flat"
                        :loading="form.processing"
                        :disabled="form.processing || !form.isDirty"
                        @click="update"
                    >
                        Сохранить
                    </v-btn>
                </div>
            </div>
        </div>
    </v-container>
</template>