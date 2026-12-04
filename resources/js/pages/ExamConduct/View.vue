<script setup lang="ts">
import { Head, router, setLayoutProps, usePoll } from '@inertiajs/vue3'
import EmployeeLayout from '@layouts/EmployeeLayout.vue';
import { computed, onMounted, onUnmounted, ref} from 'vue';
import { DateFormatter } from '@helpers/DateFormatter';
import { ExamConduct } from '@/interfaces/Exam';
import { mdiAlertCircle, mdiCancel, mdiCheckCircle, mdiMagnify, mdiMinus } from '@mdi/js'
import ExamLayout from '@/layouts/ExamLayout.vue';
import EnrollmentConductActions from './Components/EnrollmentConductActions.vue';

defineOptions({
  layout: [EmployeeLayout, ExamLayout]
})

const props = defineProps<{
    exam:{
        data: ExamConduct
    },
    comment: {
        url: string,
        availability: {
            disabled: boolean
        }
    },
    polling: boolean
}>()

setLayoutProps({
	exam: props.exam.data
})

const pollFrequency = 15000

const { start, stop } = usePoll(pollFrequency, {}, {
    autoStart: false,
})

const headers = [
    {title:'ФИО', key:"foreignNational.fullName",sortable: true},
    {title:'Дата рождения', key:"foreignNational.dateBirth",sortable: false},
    {
        title:'Время',
        align:'center',
        children:[
            {title:'Начала',key:'startedAt',sortable: false, align:'center'},
            {title:'Завершения',key:'finishedAt',sortable: false, align:'center'}
        ]
    },
    {title:'', key:"actions",sortable: false,align: 'end'}
]

if(props.exam.data.hasSpeakingTasks){
    headers.splice(headers.length -1 , 0, {title:'Говор.', key:"speaking",sortable: false, align:'center'})
}

const isPolling = computed(() => props.polling)

onMounted(()=>{
    if(isPolling.value){
        start()
    }
})

onUnmounted(()=>{
    stop()
})

const search = ref<string>('')
</script>

<template>
    <Head>
        <title>{{ exam.data.shortName }} {{ new DateFormatter(exam?.data.beginTime).format('d.m.Y') }}</title>
    </Head>

    <v-container>
        <v-card class="max-w-6xl m-auto">
            <v-card-text class="d-flex justify-space-between align-center py-4 ">
                <div class="min-w-0">
                    <div class="d-flex align-center ga-2 flex-wrap">
                        <v-chip 
                            color="green"
                            text="В процессе"
                            size="small"
                            v-if="isPolling"
                        />
                    </div>

                    <div class="text-caption text-medium-emphasis mt-1">

                        <span v-if="isPolling" class="ml-2">
                            · автообновление каждые {{ pollFrequency / 1000 }} с
                        </span>
                    </div>
                </div>

                <v-btn
                    variant="outlined"
                    rounded="lg"
                    @click="router.visit(comment.url)"
                    :disabled="comment.availability.disabled"
                >
                    Комментарий 
                </v-btn>
            </v-card-text>

            <v-divider />

            <v-card-text class="d-flex justify-space-between align-center py-3">
                <v-text-field
                    v-model="search"
                    density="compact"
                    label="Поиск"
                    :prepend-inner-icon="mdiMagnify"
                    hide-details
                    max-width="320"
                />
            </v-card-text>

            <v-divider />
            <v-data-table
                :items="exam.data.enrollments"
                :headers="headers"
                hide-default-footer
                :items-per-page="-1"
                :search="search"
            >
                <template #item.actions="{ item }">
                    <EnrollmentConductActions
                        :enrollment="item"
                        :has-speaking="exam.data.hasSpeakingTasks"
                    />
                </template>

                <template #item.foreignNational.fullName="{ item }">
                    <div class="flex items-center gap-2">
                        <span>
                            {{ item.foreignNational.fullName }}
                        </span>
                        
                        <v-tooltip text="Попытка аннулирована">
                            <template #activator="{ props }">
                                <v-icon
                                    v-if="item.attempt?.annulledAt"
                                    v-bind="props"
                                    :icon="mdiCancel"
                                    color="error"
                                    size="18"
                                />

                                
                            </template>
                        </v-tooltip>

                        <!-- <v-icon
                            v-if="item.foreignNational.needFillData.needFill"
                            v-bind="props"
                            :icon="mdiAlertCircle"
                            color="error"
                            size="18"
                            v-tooltip="'Не все обязательные поля заполнены'"
                        /> -->
                    </div>

                    
                </template>

                <template #item.startedAt="{ item }">
                    {{ new DateFormatter(item.attempt?.startedAt ?? '').format('H:i') }}
                </template>

                <template #item.finishedAt="{ item }">
                    {{ new DateFormatter(item.attempt?.finishedAt ?? '').format('H:i') }}
                </template>

                <template #item.speaking="{ item }">
                    <v-icon
                        :icon="mdiCheckCircle"
                        color="success"
                        size="18"
                        v-if="item.attempt?.speakingFinishedAt"
                    />

                    <v-icon
                        v-else
                        :icon="mdiMinus"
                        size="18"
                        color="grey-lighten-1"
                    />
                </template>
            </v-data-table>
        </v-card>
    </v-container>
</template>