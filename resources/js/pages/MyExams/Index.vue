<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import EmployeeLayout from '@layouts/EmployeeLayout.vue';
import { DateFormatter } from '@helpers/DateFormatter';
import { ref, watch } from 'vue';
import { Paginated } from '@/interfaces/Interfaces';
import { ExamIndex } from '@/interfaces/Exam';
import BaseTable from '@/components/BaseComponents/BaseTable/BaseTable.vue';
import { mdiChevronLeft, mdiChevronRight } from '@mdi/js';

defineOptions({
  layout: [EmployeeLayout]
})

const props = defineProps<{
    exams:Paginated<ExamIndex>,
    links:{
        prev:string,
        next:string
    },
    current:string
}>()

const headers = [
    {title:'Название', key:"shortName",sortable:false, align:'center'},
    {title:'Дата', key:"beginTime",sortable:false, align:'start'},
    {title:'Запись', key:"capacity", sortable:false, align:'start'},
]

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
</script>

<template>
    <Head>
        <title>Мои экзамены</title>
    </Head>
    <v-container> 
        <div
            class="max-w-4xl m-auto"
        >   
            <BaseTable
                :elements="exams.data"
                :headers="headers"
                title="Мои экзамены"
                @row-click="( item:ExamIndex ) => router.visit(item.show.url, {
                    method:item.show.method
                })"
            >
                <template #header-left>
                    <div class="grid grid-cols-[40px_minmax(0,1fr)_40px] gap-2 items-center">
                        <v-btn
                            variant="text"
                            :icon="mdiChevronLeft"
                            :disabled="loading"
                            @click="visit(props.links.prev)"
                        
                        />

                        <v-date-input
                            v-model="currentDate"
                            hide-details
                            width="140"
                        />

                        <v-btn
                            variant="text"
                            :icon="mdiChevronRight"
                            :disabled="loading"
                            @click="visit(props.links.next)"
                        />
                    </div>
                </template>

                <template #item.capacity="{ item }">
                    <span
                        :class="item?.enrollmentsCount >= item?.capacity
                            ? 'rounded-full bg-red-500 px-2 py-1 text-white'
                            : ''"
                        >
                        {{ `${item?.enrollmentsCount} / ${item?.capacity}` }}
                    </span>
                </template>
                

                <template #item.beginTime="{ item }">
                    {{ new DateFormatter(item.beginTime).format('H:i • d M Y') }}
                </template>
            
            </BaseTable>
        </div>
    </v-container>
</template>