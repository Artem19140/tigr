<script setup lang="ts">
import EmployeeLayout from '@layouts/EmployeeLayout.vue';
import { ExamIndex } from '@/interfaces/Exam';
import { Paginated } from '@/interfaces/Interfaces';
import { Head, router } from '@inertiajs/vue3';
import BasePaginatedTable from '@/components/BaseComponents/BasePaginatedTable/BasePaginatedTable.vue';
import TableFilters from './Components/TableFilters.vue';
import { ref } from 'vue';
import { mdiCancel } from '@mdi/js';

defineOptions({
  layout: [EmployeeLayout]
})

const props = defineProps<{
  exams: Paginated<ExamIndex>,
  createUrl: string,
  indexUrl:string
}>()

const headers = [
  {title : "Название",sortable: false, key: 'shortName', align: 'center' },
  {title : "Дата",sortable: false, key: 'beginTime' },
  {title : "Запись",sortable: false, key: 'enrollmentsCount' },
]

const loading = ref<boolean>(false)
</script>

<template> 
    <Head>
        <title>Экзамены</title>
    </Head>
    <v-container>
        <div
            class="max-w-4xl m-auto"
        >
            <BasePaginatedTable
                :headers="headers"
                :elements="exams"
                title="Экзамены"
                :loading="loading"
                @row-click="(item) => router.visit(item.show.url, {
                    method:item.show.method
                })"
            >
                <template #header-left>
                    <TableFilters
                        v-model="loading"
                        :url="indexUrl"
                    />
                </template>
                
                <template #header-actions>
                    <v-btn
                        color="create"
                        @click="() => router.visit(createUrl)"
                        v-if="createUrl"
                    >Добавить</v-btn>
                </template>

                <template #item.enrollmentsCount="{ item }">
                    <span
                        :class="item?.enrollmentsCount >= item?.capacity
                        ? 'text-red-500 px-2 py-1'
                        : ''"
                    >
                        {{ `${item?.enrollmentsCount} / ${item?.capacity}` }}
                    </span>
                </template>

                <template #item.shortName="{ item }">
                    <div class="d-flex  items-center justify-center">

                        <span>{{item.shortName }} </span>

                        <v-icon 
                            v-tooltip="'Отменен'"
                            :icon="mdiCancel"
                            color="error"
                            size="18"
                            
                            v-if="item.isCancelled"
                        />
                    </div>
                </template>

                <template #item.beginTime="{ item }">
                    {{item.beginTime }}
                </template>

            </BasePaginatedTable>
        </div>
    </v-container>
</template>