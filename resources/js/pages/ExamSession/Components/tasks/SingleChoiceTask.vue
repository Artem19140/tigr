<script setup lang="ts">
import { ref, watch } from 'vue';
import BaseTask from './BaseTask.vue';
import RenderBlocks from './TaskContentBlocks/RenderBlocks.vue';
import { Task } from '@/interfaces/Task';
import { debounce } from '@/helpers/debounce.js';

const props = defineProps<{
    task:Task
}>()

const emit = defineEmits<{
    (e:'updateAnswer', value: {
        task:Task,
        answer:any
    }):void
}>()

const attemptAnswer = ref<number | null>(
  props.task.attemptAnswer?.answer?.id
)

const send = () => {
    if(!attemptAnswer.value) return
    
    emit('updateAnswer', {
        task:props.task,
        answer: attemptAnswer.value
    })
}

const debouncedSend = debounce(
    () =>  send(),
    1000
)

watch(attemptAnswer, (value) => {
    if(! value) return
    debouncedSend()
})
</script>


<template>
    <BaseTask
        :task="task"
        @retry="send"
    >
        <template #answers>
            <v-radio-group
                v-model="attemptAnswer"
                class="mt-1"
                hide-details
            >
                <v-radio
                    v-for="answer in props.task.answers"
                    :key="answer?.id"
                    :value="answer?.id"
                    class="mb-2"
                >
                    <template #label>
                        <div class="text-body-medium text-high-emphasis">
                            <RenderBlocks :content="answer?.content" />
                        </div>
                    </template>
                </v-radio>
            </v-radio-group>

            <v-btn
                variant="text"
                color="secondary"
                size="small"
                :disabled="!attemptAnswer"
                @click="attemptAnswer = null"
            >
                Очистить мой выбор
            </v-btn>
        </template>
    </BaseTask>
</template>