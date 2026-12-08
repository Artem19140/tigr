<script setup lang="ts">
import EmployeeLayout from '@layouts/EmployeeLayout.vue';
import { EmployeeIndex } from '@/interfaces/Employee';
import { Head, router } from '@inertiajs/vue3';
import EmployeeActions from './Components/EmployeeActions.vue';
import { Endpoint } from '@/interfaces/Interfaces.js';

const props = defineProps<{
  employees : {
    data: EmployeeIndex[]
  }
  createUrl:string,
  actions: {
    create: Endpoint
  }
}>()

defineOptions({
  layout:[EmployeeLayout]
})

const headers = [
    {title : "",sortable: false, key: '', align: 'start' },
    {title : "ФИО",sortable: false, key: 'fullName', align: 'start' },
    {title : "email",sortable: false, key: 'email', align: 'start' },
    {title : "",sortable: false, key: 'actions', align: 'center' }
]

const create = () => {
    router.visit(props.actions.create.url, {
        method: props.actions.create?.method,
        replace:true
    })
}
</script>


<template>
    <Head title="Сотрудники" />

    <v-container>
        <div class="mx-auto" style="max-width: 56rem;">
            <div class="d-flex align-center ga-2 mb-4">
                <h1 class="text-title-large">
                    Сотрудники
                </h1>

                <v-spacer />

                <v-btn
                    v-if="actions.create"
                    color="create"
                    variant="flat"
                    @click="create"
                >
                    Добавить
                </v-btn>
            </div>

            <v-card>
                <v-data-table
                    :items="employees.data"
                    :headers="headers"
                    hide-default-footer
                >
                    <template #item.actions="{ item }">
                        <EmployeeActions :employee="item" />
                    </template>
                </v-data-table>
            </v-card>
        </div>
    </v-container>
</template>