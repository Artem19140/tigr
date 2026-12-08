<script setup lang="ts">
import { Head, setLayoutProps, usePoll } from '@inertiajs/vue3'
import EmployeeLayout from '@layouts/EmployeeLayout.vue';
import { computed, onMounted, onUnmounted, ref} from 'vue';
import { DateFormatter } from '@helpers/DateFormatter';
import { ExamConduct } from '@/interfaces/Exam';
import {  mdiCancel, mdiCheckCircle, mdiCommentTextOutline, mdiMagnify, mdiMinus } from '@mdi/js'
import ExamLayout from '@/layouts/ExamLayout.vue';
import EnrollmentConductActions from './Components/EnrollmentConductActions.vue';
import ProtocolCommentDrawer from './Components/ProtocolCommentDrawer.vue';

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

const protocolCommentDrawer = ref(false)

</script>


<template>
    <Head>
        <title>
            {{ exam.data.shortName }}
            {{ new DateFormatter(exam?.data.beginTime).format('d.m.Y') }}
        </title>
    </Head>

    <v-container>
        <v-card class="mx-auto" style="max-width: 72rem;">
            <v-card-text class="d-flex align-center justify-space-between flex-wrap ga-4 pa-4">
                <div class="d-flex align-center ga-3">
                    <v-chip
                        v-if="isPolling"
                        color="success"
                        text="В процессе"
                        size="small"
                        variant="tonal"
                    />

                    <div
                        v-if="isPolling"
                        class="text-body-small text-medium-emphasis"
                    >
                        Автообновление каждые {{ pollFrequency / 1000 }} с
                    </div>
                </div>

                <!-- <v-btn
                    variant="outlined"
                    @click="router.visit(comment.url)"
                    :disabled="comment.availability.disabled"
                >
                    Комментарий
                </v-btn> -->
                <v-btn
                    color="primary"
                    variant="tonal"
                    :disabled="comment.availability.disabled"
                    @click="protocolCommentDrawer = true"
                >
                    <v-icon
                        :icon="mdiCommentTextOutline"
                        start
                    />
                    Комментарий
                </v-btn>
            </v-card-text>

            <v-divider />

            <v-card-text class="pa-4">
                <v-text-field
                    v-model="search"
                    density="compact"
                    label="Поиск"
                    :prepend-inner-icon="mdiMagnify"
                    hide-details
                    max-width="320"
                    clearable
                />
            </v-card-text>

            <v-divider />

            <!-- Таблица -->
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
                    <div class="d-flex align-center ga-2">
                        <span class="text-body-medium">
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
                    </div>
                </template>

                <template #item.startedAt="{ item }">
                    <span class="text-body-medium">
                        {{ new DateFormatter(item.attempt?.startedAt ?? '').format('H:i') }}
                    </span>
                </template>

                <template #item.finishedAt="{ item }">
                    <span class="text-body-medium">
                        {{ new DateFormatter(item.attempt?.finishedAt ?? '').format('H:i') }}
                    </span>
                </template>

                <template #item.speaking="{ item }">
                    <v-icon
                        v-if="item.attempt?.speakingFinishedAt"
                        :icon="mdiCheckCircle"
                        color="success"
                        size="18"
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

    <ProtocolCommentDrawer
        v-model="protocolCommentDrawer"
        :exam="exam.data"
        :edit-ttl-days="7"
        :update-url="comment.url"
    />
</template>