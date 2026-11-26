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
            <div class="flex items-center gap-1">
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
            <div class="space-y-5 max-w-6xl m-auto">
                <v-card
                    title="Информация"
                    subtitle="Основные сведения об экзамене."
                >
                    <v-card-text>
                        <ExamInfo 
                            :exam="exam.data" 
                            :updateCountersUrl="updateCountersUrl"
                        />
                    </v-card-text>
                </v-card>

                <v-card
                    title="Документы"
                    subtitle="Документы, связанные с экзаменом."
                >
                    <v-card-text>
                        <ExamDocuments :documents="documents" />
                        <div
                            v-if="documents.results?.availability.code === reviewStatus"
                            class="text-center p-4 bg-gray-50 mt-8 rounded-xl"
                        >
                            Экзамен находится на проверке, результаты будут доступны после ее окончания
                        </div>
                    </v-card-text>
                </v-card>

                <v-card
                    title="Запись"
                    subtitle="Список записанных на экзамен."
                >
                    <v-card-text>
                        <EnrollmentsTable :exam="exam.data" />
                    </v-card-text>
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