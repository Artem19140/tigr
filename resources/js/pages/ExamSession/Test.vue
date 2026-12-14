<script setup lang="ts">
import SidePanel from './Components/SidePanel.vue';
import TasksList from './Components/tasks/TasksList.vue';
import { Head } from '@inertiajs/vue3';
import { useAttempt } from '@/composables/useAttempt';
import { Attempt } from '@/interfaces/Attempt';
import { useTimer } from '@/composables/useTimer.js';
import { onMounted, onUnmounted, ref } from 'vue';
import FinishModal from './Components/FinishModal.vue';

const props = defineProps<{
    attempt:{
        data:Attempt
    },
    finishUrl: string
}>()

const {examAttempt} = useAttempt()

examAttempt.value = props.attempt.data

const { startTimer, canFinish, stopTimer} = useTimer()

startTimer()

const isOpen = ref<boolean>(false)
const fullscreenDialog = ref<boolean>(false)
const isFullscreen = ref(false)

onMounted(() => {
    fullscreenDialog.value = true
})

async function enterFullscreen() {
    try {
        await document.documentElement.requestFullscreen()
    } catch (error) {
        console.error('Fullscreen error:', error)
    }
    fullscreenDialog.value = false
}

function handleFullscreenChange(){
    isFullscreen.value = !!document.fullscreenElement

    if (!isFullscreen.value) {
        fullscreenDialog.value = true
    } else {
        fullscreenDialog.value = false
    }
}

document.addEventListener(
    'fullscreenchange',
    handleFullscreenChange
)

onUnmounted(async () => {
    stopTimer()

    try{
        await document.exitFullscreen()
    } catch (error) {
        console.error('Fullscreen exit error:', error)
    }
    
    document.removeEventListener(
        'fullscreenchange',
        handleFullscreenChange
    )
})
</script>


<template>
    <Head title="Экзамен" />

    <v-container fluid class="py-4 py-sm-6">
        <div class="mx-auto w-100" style="max-width: 1800px;">
            <v-row v-if="examAttempt" align="start">
                <v-col cols="12" lg="9">
                    <div class="d-lg-none mb-4">
                        <SidePanel
                            :attempt="examAttempt"
                            :can-finish="canFinish"
                            @finish="isOpen = true"
                        />
                    </div>

                    <TasksList
                        :tasks="examAttempt.tasks"
                        :checking="false"
                    />

                    <div class="d-flex justify-center pt-5">
                        <v-btn
                            color="primary"
                            variant="flat"
                            size="large"
                            :disabled="!canFinish"
                            @click="isOpen = true"
                        >
                            Завершить
                        </v-btn>
                    </div>
                </v-col>

                <v-col cols="12" lg="3" class="d-none d-lg-block">
                    <div
                        class="position-fixed"
                        style="
                            top: 24px;
                            width: min(25vw - 24px, 420px);
                            max-height: calc(100dvh - 48px);
                            overflow-y: auto;
                        "
                    >
                        <SidePanel
                            :attempt="examAttempt"
                            :can-finish="canFinish"
                            @finish="isOpen = true"
                        />
                    </div>
                </v-col>
            </v-row>
        </div>
    </v-container>

    <FinishModal
        :url="finishUrl"
        v-model="isOpen"
    />

    <v-dialog
        v-model="fullscreenDialog"
        persistent
        max-width="400"
    >
        <v-card
            title="Полноэкранный режим"
            subtitle="Для продолжения экзамена нажмите кнопку"
        >
            <v-card-text>
                <v-btn
                    color="primary"
                    variant="flat"
                    block
                    @click="enterFullscreen"
                >
                    Полноэкранный режим
                </v-btn>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>
