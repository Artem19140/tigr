<script setup lang="ts">
import { ExamForm, ExamType } from '@/interfaces/Exam.js';
import ExamCreateForm from './Components/ExamCreateForm.vue';
import { Head, router, useHttp } from '@inertiajs/vue3';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import { ref } from 'vue';
import { Address } from '@/interfaces/Address.js';
import { Employee } from '@/interfaces/Employee.js';
import { Endpoint } from '@/interfaces/Interfaces.js';

const props = defineProps<{
    addresses:{
        data:Address[]
    },
    examiners: {
        data:Employee[]
    },
    examTypes:{
        data:ExamType[]
    },
    actions: {
        back:  Endpoint,
        store: Endpoint
    }
}>()

defineOptions({
  layout: [EmployeeLayout],
})

const http = useHttp<ExamForm>({
    examTypeId: null,
    addressId: null,
    comment:'',
    examiners: [],
    time: null,
    date: null,
    capacity: null
})
const form = ref()

const store = async () => {
    const {valid} = await  form.value.validate()
    if(!valid) return

    http.submit( 
        props.actions.store.method, 
        props.actions.store.url, {
            onSuccess: () => back(),
        }
    )   
}

const back = () => {
    router.visit(props.actions.back.url,{
        method:props.actions.back.method
    })
}
</script>

<template>
    <Head title="Создание экзамена" />

    <v-container>
        <div class="mx-auto max-w-2xl">
            <h1 class="text-headline-medium mb-8">Создание экзамена</h1>
            <v-card>
                <v-card-text>
                    <v-form ref="form">
                        <ExamCreateForm
                            :addresses="addresses.data"
                            :exam-types="examTypes.data"
                            :examiners="examiners.data"
                            :form="http"
                        />
                    </v-form>
                </v-card-text>

                <v-card-actions class="pa-4">
                    <v-spacer />

                    <v-btn
                        variant="text"
                        :disabled="http.processing"
                        @click="back"
                    >
                        Отмена
                    </v-btn>

                    <v-btn
                        color="primary"
                        variant="flat"
                        :disabled="http.processing"
                        :loading="http.processing"
                        @click="store"
                    >
                        Добавить
                    </v-btn>
                </v-card-actions>
            </v-card>
        </div>
    </v-container>
</template>