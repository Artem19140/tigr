<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import EmployeeLayout from '@layouts/EmployeeLayout.vue';
import { ref, watch } from 'vue';
import { HttpUrl, Paginated } from '@/interfaces/Interfaces';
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
        <div class="mx-auto flex w-full max-w-4xl flex-col gap-6">

            <div class="flex flex-col gap-1">
                <h1 class="text-title-large">Мои экзамены</h1>
                <p class="text-sm text-disabled">
                    Просматривайте экзамены и управляйте записями
                </p>
            </div>

            <div class="flex items-center gap-2">
                <v-btn
                    variant="tonal"
                    :icon="mdiChevronLeft"
                    :disabled="loading"
                    @click="visit(props.links.prev)"
                />

                <v-date-input
                    v-model="currentDate"
                    hide-details
                    class="max-w-48"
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
                class="grid grid-cols-1 gap-4"
            >
                <v-card
                    v-for="exam in exams.data"
                    :key="exam.id"
                >
                    <v-card-text class="flex flex-col gap-4 pa-5">

                        <div class="flex flex-wrap items-start justify-between gap-3">

                            <div class="flex min-w-0 flex-col gap-1">
                                <h2 class="text-lg font-semibold text-high-emphasis">
                                    {{ exam.shortName }}
                                </h2>

                                <div class="flex items-center gap-2 text-sm text-medium-emphasis">
                                    <v-icon :icon="mdiClockOutline" size="small" />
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

                        <div class="flex flex-wrap gap-2">

                            <ExamDocuments
                                :documents="exam.documents"
                            />

                            <v-spacer />

                            <v-btn
                                variant="text"
                                color="secondary"
                                rounded="lg"
                                :append-icon="mdiArrowRight"
                                @click="router.visit(exam.show.url, {
                                    method: exam.show.method
                                })"
                            >
                                Подробнее
                            </v-btn>

                            
                        </div>

                        <div>
                            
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