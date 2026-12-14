<script setup lang="ts">
import { EmployeeEdit, Role } from '@/interfaces/Employee'
import EmployeeForm from './Components/EmployeeForm.vue'
import { Head, router, useForm } from '@inertiajs/vue3'
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import { useConfirm } from '@/composables/useConfirm.js';

const props = defineProps<{
  backUrl: string,
  updateUrl: string,
  employee: {
    data: EmployeeEdit
  },
  roles: Array<Role>
}>()

defineOptions({
  layout:[EmployeeLayout]
})

const form = useForm<EmployeeEdit>({
    surname: props.employee.data.surname,
    name: props.employee.data.name,
    patronymic: props.employee.data.patronymic,
    roles:props.employee.data.roles,
    email: props.employee.data.email
})

const cancel = async () => {
    if(form.isDirty){
        const {confirmOpen} = useConfirm()
        const ok = await confirmOpen('Отменить редактирование?')
        if( ! ok ) return 
    }
    router.visit(props.backUrl)
}
</script>

<template>
    <Head title="Редактирование сотрудника" />

    <v-container>
        <div class="mx-auto w-100" style="max-width: 42rem;">
            <v-card>
                <v-card-text class="px-4 px-sm-6 pt-5 pt-sm-6">
                    <div class="text-title-large text-high-emphasis">
                        Редактирование сотрудника
                    </div>

                    <div class="mt-1 text-body-small text-medium-emphasis">
                        Измените нужные поля и сохраните изменения.
                    </div>
                </v-card-text>

                <v-card-text class="px-4 px-sm-6">
                    <EmployeeForm
                        v-model:form="form"
                        :errors="form.errors"
                        :loading="form.processing"
                        :roles="roles"
                    />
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
                        @click="form.put(updateUrl)"
                    >
                        Сохранить
                    </v-btn>
                </v-card-actions>
            </v-card>
        </div>
    </v-container>
</template>