<script setup lang="ts">
import EmployeeLayout from '@layouts/EmployeeLayout.vue';
import { Enrollment } from '@/interfaces/Enrollment';
import { ExamReview } from '@/interfaces/Exam';
import { Head, router, setLayoutProps } from '@inertiajs/vue3';
import ExamLayout from '@/layouts/ExamLayout.vue';
import { mdiAccountSearchOutline } from '@mdi/js';

defineOptions({
  layout: [EmployeeLayout, ExamLayout]
})

const props = defineProps<{
    exam:{
        data:ExamReview
    },
    actions:any
}>()

setLayoutProps({
	exam: props.exam.data
})

const headers = [
    {title : "№",sortable: false, key: 'index', align: 'center' },
    {title : "Рег номер",sortable: false, key: 'name', align: 'center' },
    {title : "Статус",sortable: false, key: 'status', align: 'center' }
]

const openAttempt =  (item : Enrollment) => {
    if(!item.attempt) return
    router.visit(item.attempt.checkUrl)
}

</script>


<template>
    <Head>
        <title>Проверка {{ exam.data.shortName }}</title>
    </Head>

    <v-container>
        <div class="mx-auto" style="max-width: 72rem;">
            <v-card>
                <v-data-table
                    :items="exam.data.enrollments"
                    :headers="headers"
                    hover
                    @click:row="(event: Event, { item }: any) => openAttempt(item)"
                    hide-default-footer
                    :items-per-page="-1"
                >
                    <template #item.index="{ index }">
                        <span class="text-body-small text-medium-emphasis">
                            {{ index + 1 }}
                        </span>
                    </template>

                    <template #item.name="{ item }">
                        <span class="text-body-medium font-weight-medium text-high-emphasis">
                            {{ item.regNum }}
                        </span>
                    </template>

                    <template #item.status="{ item }">
                        <v-chip
                            v-if="item.attempt?.reviewedAt"
                            color="success"
                            variant="tonal"
                            size="small"
                        >
                            Проверено
                        </v-chip>

                        <v-chip
                            v-else
                            color="warning"
                            variant="tonal"
                            size="small"
                        >
                            Ожидает проверки
                        </v-chip>
                    </template>

                    <template #no-data>
                        <v-empty-state
                            :icon="mdiAccountSearchOutline"
                            title="Участники не найдены"
                            text="В этом экзамене пока нет участников для проверки."
                            class="py-8"
                        />
                    </template>
                </v-data-table>
            </v-card>
        </div>
    </v-container>
</template>
