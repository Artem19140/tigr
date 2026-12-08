<script setup lang="ts">
import { Center } from '@/interfaces/Center';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { useConfirm } from '@/composables/useConfirm.js';

const props = defineProps<{
  center : {
    data: Center
  }
  backUrl:string,
  updateUrl:string,
  timeZones: Array<string>
}>()

defineOptions({
  layout: [EmployeeLayout],
})

const form = useForm({
    name: props.center.data.name,
    shortName: props.center.data.shortName,
    ogrn: props.center.data.ogrn,
    inn: props.center.data.inn,
    registeredAddress: props.center.data.registeredAddress,
    certificatesIssueAddress: props.center.data.certificatesIssueAddress,
    directorFio: props.center.data.directorFio,
    commissionChairman: props.center.data.commissionChairman,
    nameGenitive: props.center.data.nameGenitive
})

const cancel = async () => {
    if(form.isDirty){
            const {confirmOpen} = useConfirm()
            const ok = await confirmOpen('Отменить редактирование данных центра?')
            if(!ok) return
        }   
    form.resetAndClearErrors()
    router.visit(props.backUrl)
}
</script>


<template>
    <Head title="Редактирование центра" />

    <v-container max-width="700">
        <v-card>
            <v-card-text class="px-4 px-sm-6 pt-5 pt-sm-6">
                <div class="text-title-large text-high-emphasis">
                    Редактирование данных центра
                </div>

                <div class="mt-1 text-body-small text-medium-emphasis">
                    Измените нужные поля и нажмите «Сохранить».
                </div>
            </v-card-text>

            <v-card-text class="px-4 px-sm-6">
                <div class="d-flex flex-column ga-5">
                    <v-textarea
                        v-model="form.name"
                        label="Название"
                        placeholder="Введите название центра"
                        auto-grow
                        rows="1"
                        :error-messages="form.errors.name"
                    />

                    <v-textarea
                        v-model="form.shortName"
                        label="Сокращённое название"
                        placeholder="Введите сокращённое название центра"
                        auto-grow
                        rows="1"
                        :error-messages="form.errors.shortName"
                    />

                    <v-textarea
                        v-model="form.ogrn"
                        label="ОГРН"
                        placeholder="Введите ОГРН"
                        auto-grow
                        rows="1"
                        :error-messages="form.errors.ogrn"
                    />

                    <v-textarea
                        v-model="form.inn"
                        label="ИНН"
                        placeholder="Введите ИНН"
                        auto-grow
                        rows="1"
                        :error-messages="form.errors.inn"
                    />

                    <v-textarea
                        v-model="form.registeredAddress"
                        label="Юридический адрес"
                        placeholder="Введите адрес центра"
                        auto-grow
                        rows="1"
                        :error-messages="form.errors.registeredAddress"
                    />

                    <v-textarea
                        v-model="form.certificatesIssueAddress"
                        label="Адрес выдачи сертификатов"
                        placeholder="Введите адрес"
                        auto-grow
                        rows="1"
                        :error-messages="form.errors.certificatesIssueAddress"
                    />

                    <v-textarea
                        v-model="form.directorFio"
                        label="Директор"
                        placeholder="Введите ФИО директора"
                        auto-grow
                        rows="1"
                        :error-messages="form.errors.directorFio"
                    />

                    <v-textarea
                        v-model="form.commissionChairman"
                        label="Председатель комиссии"
                        placeholder="Введите ФИО председателя комиссии"
                        auto-grow
                        rows="1"
                        :error-messages="form.errors.commissionChairman"
                    />

                    <v-textarea
                        v-model="form.nameGenitive"
                        label="Название в родительном падеже"
                        placeholder="Название для документов"
                        auto-grow
                        rows="1"
                        :error-messages="form.errors.nameGenitive"
                    />
                </div>
            </v-card-text>

            <v-divider />

            <v-card-actions class="justify-end flex-wrap ga-2 px-4 px-sm-6 py-4">
                <v-btn
                    variant="text"
                    :disabled="form.processing"
                    @click="cancel"
                >
                    Отмена
                </v-btn>

                <v-btn
                    color="primary"
                    :loading="form.processing"
                    :disabled="form.processing || !form.isDirty"
                    @click="form.put(updateUrl)"
                    variant="flat"
                >
                    Сохранить
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-container>
</template>
