<script setup lang="ts">
import AttemptCheckHeader from '@/components/Attempt/AttemptCheckHeader.vue';
import AttemptCheckingSidePanel from '@/components/Attempt/AttemptCheckingSidePanel.vue';
import { AttemptConduct } from '@/interfaces/Attempt';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import TasksList from '../ExamSession/Components/tasks/TasksList.vue';
import { AttemptAnswer } from '@/interfaces/Task.js';
import { mdiArrowLeft } from '@mdi/js'

defineOptions({
  layout: [EmployeeLayout]
})

const props = defineProps<{
    attempt:{
        data:AttemptConduct
    },
    backUrl:string
}>()

const back = useForm()
</script>

<template>
    <Head>
        <title>Говорение — проверка</title>
    </Head>

    <AttemptCheckHeader :attempt="attempt.data" />

    <v-container class="py-6">
        <div class="mx-auto max-w-7xl">
            <div class="mb-4">
                <v-btn
                    variant="text"
                    size="small"
                    :prepend-icon="mdiArrowLeft"
                    :disabled="back.processing"
                    :loading="back.processing"
                    class="-ml-2 text-gray-600"
                    @click="back.get(backUrl)"
                >
                    Экран экзамена
                </v-btn>
            </div>

            <div class="flex items-start gap-5">
                <main class="min-w-0 flex-1">
                    <TasksList
                        :tasks="attempt.data.tasks"
                        :checking="true"
                        class="mb-5"
                    />

                    <div class="flex flex-col items-center gap-3 border-t border-gray-200 pt-5">
                        <div class="text-center text-sm text-medium-emphasis">
                            Выставить баллы возможно будет позднее.
                        </div>

                        <v-btn
                            color="primary"
                            :disabled="back.processing"
                            :loading="back.processing"
                            @click="back.get(backUrl)"
                        >Экран экзамена</v-btn>
                    </div>
                </main>

                <AttemptCheckingSidePanel
                    :attempt="attempt.data"
                />
            </div>
        </div>
    </v-container>
</template>