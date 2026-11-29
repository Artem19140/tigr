<script setup lang="ts">
import Timer from './Timer.vue';
import TaskSideList from './TaskSideList.vue';
import { computed } from 'vue';
import { Attempt } from '@/interfaces/Attempt';

const props = defineProps<{
  attempt:Attempt
  canFinish:boolean
}>()

const emit = defineEmits<{
    (e:'finish'): void
}>()

const progress = computed(() => {
  if (!props.attempt.tasks?.length) return 0
  return (solved.value  / props.attempt.tasks.length) * 100
})

const solved = computed(
    () =>  props.attempt.tasks.filter(item => item?.attemptAnswer?.answer !== null).length
)
</script>

<template>
    <div class="p-4">
        
        <div class="flex items-center justify-center">
            <Timer />
        </div>

        <div class="my-4 border-t border-gray-200" />

        <div>
            <div class="text-sm font-semibold leading-snug text-high-emphasis">
                {{ attempt.examName }}
            </div>

            <div class="mt-1 text-xs leading-relaxed text-medium-emphasis">
                {{ attempt.foreignNational.fullName }}
            </div>
        </div>

        <div class="my-4 border-t border-gray-200" />

        <div class="mb-2 flex items-center justify-between">
            <div class="text-xs font-medium text-medium-emphasis">
                Задания
            </div>

            <div class="text-xs font-medium text-medium-emphasis">
                {{ solved }} / {{ attempt.tasks.length }}
            </div>
        </div>

        <v-progress-linear
            :model-value="progress"
            color="primary"
            height="6"
            rounded
            class="mb-5"
        />

        <TaskSideList :tasks="attempt.tasks" />
        <div class="text-center mt-4">
            <v-btn
                color="primary"
                :disabled="! canFinish"
                @click="emit('finish')"
            >Завершить</v-btn>
        </div>
    </div>
</template>