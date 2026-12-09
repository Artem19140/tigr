<script setup lang="ts">
import EmployeeLayout from '@layouts/EmployeeLayout.vue';
import { ExamFilters, ExamIndex } from '@/interfaces/Exam';
import { Endpoint, Paginated } from '@/interfaces/Interfaces';
import { Head, router } from '@inertiajs/vue3';
import TableFilters from './Components/TableFilters.vue';
import { ref } from 'vue';
import AppPaginator from '@/components/UI/AppPaginator/AppPaginator.vue';
import { mdiCancel } from '@mdi/js';

defineOptions({
  layout: [EmployeeLayout]
})

const props = defineProps<{
  exams: Paginated<ExamIndex>,
  actions:{
    create: Endpoint,
    index: Endpoint
  },
  filters: ExamFilters,
  dateOptions: Array<{label: string, value: string}>
}>()

const headers = [
  {title : "Название",sortable: false, key: 'shortName' },
  {title : "Дата",sortable: false, key: 'beginTime' },
  {title : "Запись",sortable: false, key: 'enrollmentsCount' },
]

const loading = ref<boolean>(false)
</script>


<template>
    <Head title="Экзамены" />

    <v-container>
        <div class="mx-auto w-100" style="max-width: 56rem;">
            <div class="d-flex align-center flex-wrap ga-2 mb-4">
                <h1 class="text-title-large text-high-emphasis">
                    Экзамены
                </h1>

                <TableFilters
                    v-model="loading"
                    :filters="filters"
                    :dateOptions="dateOptions"
                    :url="actions.index.url"
                />

                <v-spacer />

                <v-btn
                    v-if="actions.create"
                    color="create"
                    variant="flat"
                    @click="router.visit(actions.create?.url, {
                        method: actions.create?.method,
                        replace: true
                    })"
                >
                    Добавить
                </v-btn>
            </div>

            <v-card>
                <v-data-table
                    :items="exams.data"
                    :headers="headers"
                    :loading="loading"
                    hover
                    @click:row="(event: Event, { item }: any) => router.visit(item.show.url, {
                        method: item.show.method
                    })"
                >

                    <template #item.shortName="{ item }">
                        <div class="d-flex align-center ga-2">
                            <span>{{ item.shortName }}</span>

                            <v-tooltip
                                v-if="item.isCancelled"
                                text="Экзамен отменён"
                            >
                                <template #activator="{ props }">
                                    <v-icon
                                        v-bind="props"
                                        :icon="mdiCancel"
                                        color="error"
                                        size="18"
                                    />
                                </template>
                            </v-tooltip>
                        </div>
                    </template>

                    <template #item.enrollmentsCount="{ item }">
                        <v-chip
                            :color="item.enrollmentsCount >= item.capacity ? 'error' : 'default'"
                            :variant="item.enrollmentsCount >= item.capacity ? 'tonal' : 'text'"
                            size="small"
                        >
                            {{ `${item.enrollmentsCount} / ${item.capacity}` }}
                        </v-chip>
                    </template>

                    <template #bottom>
                        <v-divider />

                        <AppPaginator
                            v-if="exams.data"
                            :meta="exams.meta"
                            :links="exams.links"
                            :loading="loading"
                        />
                    </template>
                </v-data-table>
            </v-card>
        </div>
    </v-container>
</template>