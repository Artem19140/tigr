<script setup lang="ts">
import SingleChoiceTask from './SingleChoiceTask.vue';
import EssayTask from './EssayTask.vue';
import SingleInputTask from './SingleInputTask.vue';
import { TaskTypes } from '@/constants/TaskTypes';
import { Answer, AttemptAnswer, Task } from '@/interfaces/Task';
import { useAttempt } from '@/composables/useAttempt';
import { useHttp } from '@inertiajs/vue3';
import MultynputTask from './MultyInputTask.vue';
import BaseTask from './BaseTask.vue';
import { computed, provide, ref } from 'vue';
import TaskRatingBlock from './TaskRatingBlock.vue';
import { mdiClipboardTextOffOutline } from '@mdi/js'
import TaskHeader from './TaskHeader.vue';

const props = defineProps<{
    tasks: Task[]
    checking?:boolean,
}>()

const resolveTaskComponent = (type: string) => {
    switch (type) {
        case TaskTypes.SINGLE_CHOICE:
            return SingleChoiceTask
        case TaskTypes.SPEAKING:
            return BaseTask
        case TaskTypes.ESSAY:
            return EssayTask
        case TaskTypes.SINGLE_INPUT:
            return SingleInputTask
        case TaskTypes.MULTY_INPUT:
            return MultynputTask
        default:
            return SingleChoiceTask
    }
}

const http = useHttp<{answer:any}, {data:AttemptAnswer}>({
    answer:null
})

const {
    updateAnswer, 
    setError,
    removeError,  
} = useAttempt()

const update = (value: {
    task: Task,
    answer: Answer
}) => {
    http.answer = value.answer
    updatingId.value = value.task.id
    http.put(value.task.attemptAnswer.updateUrl,{
        onSuccess:(response) => {
            updateAnswer(value.task.id, response.data)
        },
        
        onFinish() {
            http.wasSuccessful 
                ? removeError(value.task.id) 
                : setError(value.task.id)
            updatingId.value = null
        },
    })
}

provide<boolean>('checking', props.checking)

const groupedTasks =  computed(() =>{
    const groups = new Map()
    props.tasks.forEach(task => {
        const groupKey = task.groupNumber ?? task.fipiNumber
        if(! groups.has(groupKey)){
            groups.set(groupKey, [])
        }
        groups.get(groupKey).push(task)
    })
    return groups.values()
})

const updatingId = ref<number | null>(null)
</script>


<template>
    <div
        v-if="tasks?.length > 0"
        class="d-flex flex-column ga-6"
    >
        <section
            v-for="(group, index) in groupedTasks"
            :key="index"
            class="d-flex flex-column ga-4"
        >
            <v-card
                v-for="task in group"
                :key="task.id"
                :id="`task-${task.id}`"
            >
                <TaskHeader
                    :order="task.order"
                    :saving="task.id === updatingId"
                />

                <component
                    :is="resolveTaskComponent(task.type)"
                    :task="task"
                    @update-answer="update"
                />

                <template v-if="checking">
                    <v-divider />

                    <v-card-text>
                        <task-rating-block
                            :task="task"
                            :readonly="false"
                        />
                    </v-card-text>
                </template>
            </v-card>
        </section>
    </div>

    <v-empty-state
        v-else
        :icon="mdiClipboardTextOffOutline"
        title="Заданий нет"
        text="Пока что здесь ничего не появилось"
        class="py-12"
    />
</template>