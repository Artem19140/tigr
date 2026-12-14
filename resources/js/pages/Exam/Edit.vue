<script setup lang="ts">
import { DateFormatter } from '@/helpers/DateFormatter';
import { Address } from '@/interfaces/Address';
import { Employee } from '@/interfaces/Employee';
import { ExamEdit, ExamForm, ExamType } from '@/interfaces/Exam';
import { router, useForm } from '@inertiajs/vue3';
import ExamCreateForm from './Components/ExamCreateForm.vue';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import { useConfirm } from '@/composables/useConfirm.js';
import { Endpoint } from '@/interfaces/Interfaces.js';

const props = defineProps<{
    exam:{
        data:ExamEdit
    },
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
        back: Endpoint,
        update: Endpoint
    }
}>()

defineOptions({
  layout: [EmployeeLayout],
})

const form = useForm<ExamForm>({
    examTypeId: props.exam.data.examTypeId,
    addressId:props.exam.data.addressId,
    comment:props.exam.data.comment ?? '',
    examiners: props.exam.data.examiners.map(e => e.id),
    time: new DateFormatter(props.exam.data.beginTime ?? '').format('H:i'),
    date: new DateFormatter(props.exam.data.beginTime ?? '').format('Y-m-d'),
    capacity:props.exam.data.capacity
})

const cancel = async () => {
    if(form.isDirty){
        const {confirmOpen} = useConfirm()
        const ok = await confirmOpen('Отменить редактирование?')
        if(!ok) return
    }   
    form.resetAndClearErrors()

    router.visit(props.actions.back.url, {
        method:props.actions.back.method,
        replace:true
    })
}

const update = () => {
    form.submit(
        props.actions.update.method, 
        props.actions.update.url
    )
}
</script>

<template>
    <v-container>
        <div class="mx-auto max-w-2xl">
            <h1 class="text-headline-medium mb-8">Редактирование экзамена</h1>
            <v-card>
                <v-card-text>
                    <div
                        v-if="exam.data.hasEnrollment"
                        class="mb-5 rounded-lg bg-gray-50 px-4 py-3 text-sm leading-relaxed text-medium-emphasis"
                    >
                        Некоторые поля нельзя изменить, поскольку эти данные
                        уже используются в заявлениях иностранных граждан.
                    </div>

                    <ExamCreateForm
                        :addresses="addresses.data"
                        :exam-types="examTypes.data"
                        :examiners="examiners.data"
                        :form="form"
                        :has-enrollment="exam.data.hasEnrollment"
                    />
                </v-card-text>

                <v-card-actions class="pa-4">
                    <v-spacer />
                    <div class="flex justify-end gap-2">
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
                            :disabled="!form.isDirty || form.processing"
                            :loading="form.processing"
                            @click="update"
                        >Сохранить</v-btn>
                    </div>
                </v-card-actions>
            </v-card>
        </div>
    </v-container>
</template>