<script setup lang="ts">
import { AttemptReview, AttemptConduct } from '@/interfaces/Attempt';
import { Task } from '@/interfaces/Task';
import { onMounted, ref } from 'vue';
import { mdiCheck, mdiClose} from '@mdi/js'

const props = defineProps<{
  attempt: AttemptReview | AttemptConduct
}>()

const getParams = (reviewedAt:string | null) => {
  if(reviewedAt === null) return {icon:'', color:'grey'}
  return reviewedAt ? {icon:mdiCheck, color:'success'} : {icon:mdiClose, color:'error'} 
}

const scrollToTask = (id: number) => {
  const el = document.getElementById(`task-${id}`)
  el?.scrollIntoView({
    behavior: 'smooth',
    block: 'start'
  }) 
}

const taskParams = (task: Task) =>
  getParams(task.attemptAnswer.reviewedAt)

const currentTaskId = ref<number | null>(null)

onMounted(() => {
  const observer = new IntersectionObserver(
  entries => {
    const visible = entries
      .filter(e => e.isIntersecting)
      .sort((a, b) => b.boundingClientRect.top - a.boundingClientRect.top)[0]

    if (visible) {
      currentTaskId.value = Number(visible.target.id.replace('task-', ''))
    }
  },
  {
    threshold: 0,
    rootMargin: '-20% 0px -70% 0px',
  }
)

  props.attempt.tasks.forEach(task => {
    const el = document.getElementById(`task-${task.id}`)
    if (el) observer.observe(el)
  })
})
</script>


<template>
    <aside class="position-sticky flex-shrink-0" style="top: 24px; width: 120px;">
        <v-card variant="flat">
            <div class="pa-3">
                <div class="mb-3 text-center text-body-small font-weight-medium text-medium-emphasis">
                    Задания
                </div>

                <div
                    style="
                        display: grid;
                        grid-template-columns: repeat(2, minmax(0, 1fr));
                        gap: 8px;
                    "
                >
                    <v-btn
                        v-for="task in attempt.tasks"
                        :key="task.id"
                        :color="currentTaskId === task.id ? 'primary' : 'secondary'"
                        :variant="currentTaskId === task.id ? 'flat' : 'outlined'"
                        size="small"
                        min-width="0"
                        height="36"
                        class="px-0"
                        @click="scrollToTask(task.id)"
                    >
                        <v-icon
                            :icon="taskParams(task).icon"
                            size="14"
                            :color="
                                currentTaskId === task.id
                                    ? 'white'
                                    : taskParams(task).color
                            "
                        />

                        <span class="ml-1">
                            {{ task.order }}
                        </span>
                    </v-btn>
                </div>
            </div>
        </v-card>
    </aside>
</template>
