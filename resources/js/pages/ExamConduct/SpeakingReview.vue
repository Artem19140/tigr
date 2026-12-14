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

    <v-container fluid class="py-6">
        <div class="mx-auto" style="max-width: 1800px;">
            <div class="mb-4">
                <v-btn
                    variant="text"
                    size="small"
                    :prepend-icon="mdiArrowLeft"
                    :disabled="back.processing"
                    :loading="back.processing"
                    @click="back.get(backUrl)"
                >
                    Экран экзамена
                </v-btn>
            </div>

            <v-row align="start">
                <v-col cols="12" lg="9">
                    <TasksList
                        :tasks="attempt.data.tasks"
                        :checking="true"
                        class="mb-5"
                    />

                    <v-divider class="mb-5" />

                    <div class="d-flex flex-column align-center ga-3">
                        <div class="text-body-small text-medium-emphasis text-center">
                            Выставить баллы возможно будет позднее.
                        </div>

                        <v-btn
                            color="primary"
                            :disabled="back.processing"
                            :loading="back.processing"
                            @click="back.get(backUrl)"
                        >
                            Экран экзамена
                        </v-btn>
                    </div>
                </v-col>

                <v-col cols="12" lg="3">
                    <div
                        class="d-none d-lg-block position-fixed"
                        style="
                            top: 100px;
                            right: 24px;
                            width: min(22vw, 420px);
                            max-height: calc(100dvh - 48px);
                            overflow-y: auto;
                        "
                    >
                        <AttemptCheckingSidePanel
                            :attempt="attempt.data"
                        />
                    </div>

                    <div class="d-lg-none">
                        <AttemptCheckingSidePanel
                            :attempt="attempt.data"
                        />
                    </div>
                </v-col>
            </v-row>
        </div>
    </v-container>
</template>

