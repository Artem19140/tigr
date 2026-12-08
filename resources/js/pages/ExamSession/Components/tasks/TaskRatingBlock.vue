<script setup lang="ts">
import { Task } from '@/interfaces/Task';
import { useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { mdiAlertCircleOutline, mdiCheckCircle, mdiLockOutline, mdiRefresh } from '@mdi/js'

const props = defineProps<{
    task: Task,
    readonly: boolean
}>()

const form = useForm({
    mark: props.task.attemptAnswer.mark
})

const error = ref<boolean>(false)

const rate = () => {
    error.value = false
    form.put(props.task.attemptAnswer.rateUrl,{
        preserveScroll:true,
        preserveState: true,
        onSuccess: (page) => {
            if(page.flash.status !== 'ok'){
                error.value = true
            } else {
                error.value = false
            }
        }
    })
}

const isRated = computed(
    () => props.task.attemptAnswer.reviewedAt !== null
)

const marks = computed(() =>
    Array.from(
        { length: props.task.mark + 1 },
        (_, i) => i
    )
)
</script>


<template>
    <div>
        <v-autocomplete
            v-model="form.mark"
            :label="`Выберите балл от 0 до ${task.mark}`"
            :items="marks"
            item-title="mark"
            :readonly="readonly"
            :disabled="form.processing"
            :error-messages="form.errors.mark"
            variant="outlined"
            density="comfortable"
            hide-details="auto"
            @update:model-value="rate"
        />

        <div
            v-if="readonly"
            class="d-flex align-center ga-2 mt-2 text-body-small text-medium-emphasis"
        >
            <v-icon
                :icon="mdiLockOutline"
                size="16"
            />
            Попытка проверена, оценка недоступна
        </div>

        <div class="d-flex align-center flex-wrap ga-2 mt-2 px-1">
            <template v-if="form.processing">
                <v-progress-circular
                    indeterminate
                    size="16"
                    width="2"
                    color="primary"
                />

                <span class="text-body-small text-medium-emphasis">
                    Сохраняем...
                </span>
            </template>

            <template v-else-if="isRated && !error">
                <v-icon
                    :icon="mdiCheckCircle"
                    size="16"
                    color="success"
                />

                <span class="text-body-small font-weight-medium text-success">
                    Сохранено
                </span>
            </template>

            <template v-else-if="error">
                <v-icon
                    :icon="mdiAlertCircleOutline"
                    size="16"
                    color="error"
                />

                <span class="text-body-small font-weight-medium text-error">
                    Не удалось сохранить
                </span>

                <v-btn
                    size="small"
                    variant="text"
                    color="error"
                    :prepend-icon="mdiRefresh"
                    :disabled="form.processing"
                    @click="rate"
                >
                    Повторить
                </v-btn>
            </template>
        </div>
    </div>
</template>