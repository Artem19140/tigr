<script setup lang="ts">
import { Exam, ExamDocument } from '@/interfaces/Exam';
import ExamInfo from './Components/ExamInfo.vue';
import EnrollmentsTable from './Components/EnrollmentsTable.vue';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import ExamDocuments from './Components/ExamDocuments.vue';
import { DateFormatter } from '@/helpers/DateFormatter.js';
import ExamLayout from '@/layouts/ExamLayout.vue';
import CancellWindow from './Components/CancellWindow.vue';
import { ref } from 'vue';

const props = defineProps<{
  exam:{
    data:Exam
  },
  actions:{
	edit: {
		url:string,
		disabled:boolean
	},
	destroy: {
		url:string,
		disabled:boolean
	},
  },
  documents:{
    codes: ExamDocument,
    list: ExamDocument,
    results: ExamDocument,
    protocol: ExamDocument
  },
  reviewStatus: string,
  updateCountersUrl: string | null
}>()

defineOptions({
  layout: [EmployeeLayout ]
})

const isOpen = ref<boolean>(false)
</script>


<template>
    <Head>
        <title>
            {{ exam.data.shortName }}
            {{ new DateFormatter(exam.data.beginTime).format('d.m.Y') }}
        </title>
    </Head>

    <ExamLayout :exam="exam.data">
        <template #header-actions>
            <div class="d-flex align-center ga-1">
                <v-btn
                    v-if="actions.edit.url"
                    variant="text"
                    :disabled="actions.edit.disabled"
                    @click="router.visit(actions.edit.url)"
                >
                    Редактировать
                </v-btn>

                <v-btn
                    v-if="actions.destroy.url"
                    variant="text"
                    color="error"
                    :disabled="actions.destroy.disabled"
                    @click="isOpen = true"
                >
                    Отменить
                </v-btn>
            </div>
        </template>

        <v-container>
            <div class="mx-auto d-flex flex-column ga-5" style="max-width: 72rem;">
                <v-card>
                    <ExamInfo
                        :exam="exam.data"
                        :updateCountersUrl="updateCountersUrl"
                    />
                </v-card>

                <v-card
                    title="Документы"
                    subtitle="Документы, связанные с экзаменом."
                >
                    <v-card-text>
                        <ExamDocuments :documents="documents" />

                        <v-sheet
                            v-if="documents.results?.availability.code === reviewStatus"
                            class="text-center pa-4 mt-8 text-body-medium text-medium-emphasis"
                            color="surface-variant"
                            rounded
                        >
                            Экзамен находится на проверке, результаты будут доступны после ее окончания
                        </v-sheet>
                    </v-card-text>
                </v-card>

                <v-card
                    title="Запись"
                    subtitle="Список записанных на экзамен."
                >
                    <EnrollmentsTable :exam="exam.data" />
                </v-card>
            </div>
        </v-container>
    </ExamLayout>

    <CancellWindow
        v-model="isOpen"
        :url="actions.destroy.url"
        :name="exam.data.shortName"
        :date="exam.data.beginTime"
    />
</template>