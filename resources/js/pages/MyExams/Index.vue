<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import EmployeeLayout from '@layouts/EmployeeLayout.vue';
import { ref, watch } from 'vue';
import { Endpoint, Paginated } from '@/interfaces/Interfaces';
import { ExamDocument, ExamIndex } from '@/interfaces/Exam';

import { 
    mdiAccountGroupOutline, 
    mdiArrowRight, 
    mdiChevronLeft,
    mdiChevronRight, 
    mdiClipboardTextOutline, 
    mdiClockOutline,  
} from '@mdi/js';
import ExamDocuments, { DocumentKey } from '../Exam/Components/ExamDocuments.vue';

defineOptions({
  layout: [EmployeeLayout]
})

const props = defineProps<{
    exams:Paginated<MyExamIndex>,
    links:{
        prev:string,
        next:string
    },
    current:string
}>()

const loading=ref<boolean>(false)

const currentDate = ref<string>(props.current)

const visit = (url :string) => {
    loading.value = true
    router.visit(url, {
        onFinish:() => {
            loading.value = false
        },
        preserveScroll:true,
        preserveState:true
    })
}

watch(() => currentDate.value, () => {
    router.reload({
        data: {
            date: currentDate.value
        }
    })
})
watch(() => props.current, 
    () => currentDate.value = props.current
)

interface MyExamIndex extends ExamIndex{
    documents: Array<Record<DocumentKey, ExamDocument>>

}
</script>


<template>
    <Head>
        <title>Мои экзамены</title>
    </Head>

    <v-container>
        <div class="mx-auto d-flex flex-column ga-6 w-100" style="max-width: 56rem;">
            <h1 class="text-title-large">Мои экзамены</h1>

            <div class="d-flex align-center ga-2">
                <v-btn
                    variant="tonal"
                    :icon="mdiChevronLeft"
                    :disabled="loading"
                    @click="visit(props.links.prev)"
                />

                <v-date-input
                    v-model="currentDate"
                    hide-details
                    style="max-width: 12rem;"
                />

                <v-btn
                    variant="tonal"
                    :icon="mdiChevronRight"
                    :disabled="loading"
                    @click="visit(props.links.next)"
                />
            </div>

            <div
                v-if="exams.data.length > 0"
                class="d-flex flex-column ga-4"
            >
                <v-card
                    v-for="exam in exams.data"
                    :key="exam.id"
                >
                    <v-card-text class="d-flex flex-column ga-4 pa-5">
                        <div class="d-flex flex-wrap align-start justify-space-between ga-3">
                            <div class="d-flex flex-column ga-1" style="min-width: 0;">
                                <h2 class="text-title-medium text-high-emphasis">
                                    {{ exam.shortName }}
                                </h2>

                                <div class="d-flex align-center ga-2 text-body-small text-medium-emphasis">
                                    <v-icon
                                        :icon="mdiClockOutline"
                                        size="small"
                                    />
                                    {{ exam.beginTime }}
                                </div>
                            </div>

                            <v-chip
                                :color="exam.enrollmentsCount >= exam.capacity ? 'error' : 'success'"
                                variant="tonal"
                                size="small"
                                :prepend-icon="mdiAccountGroupOutline"
                            >
                                {{ exam.enrollmentsCount }} / {{ exam.capacity }}
                            </v-chip>
                        </div>

                        <v-divider />

                        <div class="d-flex flex-wrap align-center ga-2">
                            <ExamDocuments
                                :documents="exam.documents"
                            />

                            <v-spacer />

                            <v-btn
                                variant="text"
                                color="secondary"
                                :append-icon="mdiArrowRight"
                                @click="router.visit(exam.show.url, {
                                    method: exam.show.method
                                })"
                            >
                                Подробнее
                            </v-btn>
                        </div>
                    </v-card-text>
                </v-card>
            </div>

            <v-empty-state
                v-else
                :icon="mdiClipboardTextOutline"
                title="Экзаменов пока нет"
                text="На выбранную дату экзамены не запланированы. Попробуйте выбрать другую дату."
            />
        </div>
    </v-container>
</template>