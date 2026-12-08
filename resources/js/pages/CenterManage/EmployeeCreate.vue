<script setup lang="ts">
import { EmployeeCreate, Role } from '@/interfaces/Employee'
import { Head, router, useForm } from '@inertiajs/vue3'
import EmployeeForm from './Components/EmployeeForm.vue'
import EmployeeLayout from '@/layouts/EmployeeLayout.vue'
import { useConfirm } from '@/composables/useConfirm.js'

const props = defineProps<{
  backUrl: string,
  storeUrl:string,
  roles: Array<Role>
}>()

defineOptions({
  layout:[EmployeeLayout]
})

const form = useForm<EmployeeCreate>({
    surname: null,
    name:null,
    patronymic:null,
    roles:[],
    email:null
})

const cancel = async () => {
    if(form.isDirty){
        const {confirmOpen} = useConfirm()
        const ok = await confirmOpen('Отменить добавление?')
        if( ! ok ) return 
    }
    router.visit(props.backUrl)
}

</script>


<template>
    <Head title="Добавление сотрудника" />

    <v-container>
        <div class="mx-auto w-100" style="max-width: 42rem;">
            <v-card>
                <v-card-text class="px-4 px-sm-6 pt-5 pt-sm-6">
                    <div class="text-title-large text-high-emphasis">
                        Добавление сотрудника
                    </div>

                    <div class="mt-1 text-body-small text-medium-emphasis">
                        Заполните обязательные поля и сохраните сотрудника.
                    </div>
                </v-card-text>

                <v-card-text class="px-4 px-sm-6">
                    <EmployeeForm
                        v-model:form="form"
                        :errors="form.errors"
                        :loading="form.processing"
                        :roles="roles"
                    />

                    <v-alert
                        type="info"
                        variant="tonal"
                        density="comfortable"
                        class="mt-5 text-center"
                    >
                        Для установки пароля сотруднику перейдите на странице
                        входа по ссылке «Забыли пароль?».
                    </v-alert>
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
                        variant="flat"
                        :loading="form.processing"
                        :disabled="form.processing || !form.isDirty"
                        @click="form.post(storeUrl)"
                    >
                        Добавить
                    </v-btn>
                </v-card-actions>
            </v-card>
        </div>
    </v-container>
</template>