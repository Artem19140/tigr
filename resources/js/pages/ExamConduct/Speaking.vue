<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { AttemptConduct } from '@/interfaces/Attempt';
import TasksList from '../ExamSession/Components/tasks/TasksList.vue';
import { useConfirm } from '@/composables/useConfirm';
import { mdiArrowLeft } from '@mdi/js'

const props = defineProps<{
    attempt:{
        data: AttemptConduct
    },
    finishUrl:string,
    backUrl: string
}>()

const form = useForm()
const back = useForm()

const finish = async () => {
    const {confirmOpen} = useConfirm()
    const ok = await confirmOpen('Завершить говорение? Задания больше не будут доступны')
    if(!ok) return
    form.post(props.finishUrl)
}
</script>



<template>
    <Head>
        <title>Говорение</title>
    </Head>

    <v-container class="py-6">
        <div class="mx-auto" style="max-width: 64rem;">
            <div class="mb-4">
                <v-btn
                    variant="text"
                    size="small"
                    :prepend-icon="mdiArrowLeft"
                    :disabled="back.processing || form.processing"
                    :loading="back.processing"
                    @click="back.get(backUrl)"
                >
                    Экзамен
                </v-btn>
            </div>

            <TasksList
                :tasks="attempt.data.tasks"
            />

            <v-divider class="mt-6 mb-5" />

            <div class="d-flex justify-end pb-2">
                <v-btn
                    color="primary"
                    size="large"
                    :loading="form.processing"
                    :disabled="form.processing"
                    @click="finish"
                >
                    Завершить
                </v-btn>
            </div>
        </div>
    </v-container>
</template>