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
    <div class="pa-4">
        <div class="d-flex justify-center">
            <Timer />
        </div>

        <v-divider class="my-4" />

        <div>
            <div class="text-title-small text-high-emphasis">
                {{ attempt.examName }}
            </div>

            <div class="text-body-small text-medium-emphasis mt-1">
                {{ attempt.foreignNational.fullName }}
            </div>
        </div>

        <v-divider class="my-4" />

        <div class="d-flex align-center justify-space-between mb-2">
            <span class="text-body-small font-weight-medium text-medium-emphasis">
                Задания
            </span>

            <span class="text-body-small font-weight-medium text-medium-emphasis">
                {{ solved }} / {{ attempt.tasks.length }}
            </span>
        </div>

        <v-progress-linear
            :model-value="progress"
            color="primary"
            height="6"
            rounded
            class="mb-5"
        />

        <TaskSideList :tasks="attempt.tasks" />

        <v-btn
            block
            color="primary"
            class="mt-5"
            :disabled="!canFinish"
            @click="emit('finish')"
        >
            Завершить
        </v-btn>
    </div>
</template>
