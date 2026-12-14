
<script setup lang="ts">
import { Task } from '@/interfaces/Task'
import { useAttempt } from '@/composables/useAttempt'
import { onMounted, onBeforeUnmount, ref } from 'vue'

const props = defineProps<{
    tasks: Task[]
}>()

const currentTaskId = ref<number | null>(null)

const { errors } = useAttempt()

const go = (id: string) => {
    const taskId = Number(id.replace('task-', ''))
    currentTaskId.value = taskId

    document.getElementById(id)?.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    })
}

const getColor = (task: Task): string => {
    if (currentTaskId.value === task.id) return 'primary'
    if (errors.value.has(task.id)) return 'error'
    if (task?.attemptAnswer?.answer) return 'grey'

    return 'surface'
}

onMounted(() => {
    const updateCurrentTask = () => {
        const marker = window.innerHeight * 0.5

        let currentId: number | null = null

        for (const task of props.tasks) {
            const element = document.getElementById(`task-${task.id}`)

            if (!element) continue

            const rect = element.getBoundingClientRect()

            if (rect.top <= marker && rect.bottom >= marker) {
                currentId = task.id
                break
            }

            if (rect.top > marker) {
                break
            }

            currentId = task.id
        }

        if (currentId !== null) {
            currentTaskId.value = currentId
        }
    }

    window.addEventListener('scroll', updateCurrentTask, { passive: true })
    window.addEventListener('resize', updateCurrentTask)

    updateCurrentTask()

    onBeforeUnmount(() => {
        window.removeEventListener('scroll', updateCurrentTask)
        window.removeEventListener('resize', updateCurrentTask)
    })
})

</script>

<template>
    <div>
        <div
            style="
                display: grid;
                grid-template-columns: repeat(5, minmax(0, 1fr));
                gap: 0.5rem;
            "
        >
            <v-btn
                v-for="task in tasks"
                :key="task.id"
                :color="getColor(task)"
                size="small"
                style="
                    height: 36px;
                    min-width: 0;
                    border-radius: 0.5rem;
                    padding: 0;
                    font-size: 0.75rem;
                    font-weight: 600;
                "
                @click="go(`task-${task.id}`)"
            >
                {{ task.order }}
            </v-btn>
        </div>

        <v-divider class="my-3" />

        <div class="d-flex flex-column ga-2">
            <div class="d-flex align-center ga-2">
                <v-avatar color="primary" size="10" />
                <span class="text-caption text-medium-emphasis">Текущее задание</span>
            </div>

            <div class="d-flex align-center ga-2">
                <v-avatar color="grey" size="10" />
                <span class="text-caption text-medium-emphasis">Есть ответ</span>
            </div>

            <div class="d-flex align-center ga-2">
                <v-avatar color="error" size="10" />
                <span class="text-caption text-medium-emphasis">Ошибка</span>
            </div>

            <div class="d-flex align-center ga-2">
                <v-avatar
                    color="surface"
                    size="10"
                    class="border"
                />
                <span class="text-caption text-medium-emphasis">Нет ответа</span>
            </div>
        </div>
    </div>
</template>