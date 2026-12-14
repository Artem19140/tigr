<script setup lang="ts">
import RenderBlocks from './TaskContentBlocks/RenderBlocks.vue';
import { Task } from '@/interfaces/Task';
import { TaskTypes } from '@/constants/TaskTypes';
import { useAttempt } from '@/composables/useAttempt';
import { mdiRefresh } from '@mdi/js';

const props = defineProps<{
  task:Task
}>()

const emit = defineEmits<{
  (e:'retry'):void,
  (e:'updateAnswer'):void
}>() 

const getDefaultDescription = (type:string) => {
  switch(type){
    case TaskTypes.SINGLE_CHOICE:
      return 'Выберите правильный ответ.'
    case TaskTypes.SINGLE_INPUT:
      return 'Впишите ответ в поле ввода'
  }
}

const {errors} = useAttempt()
</script>


<template>
    <div>
        <div class="px-5 pt-5">
            <div class="text-title-medium font-weight-semibold text-high-emphasis">
                {{
                    task?.description?.trim()
                        ? task.description
                        : getDefaultDescription(task.type)
                }}
            </div>
        </div>

        <div class="px-5 pt-4">
            <RenderBlocks :content="task.content" />

            <div
                v-if="task.postscriptum"
                class="mt-4 text-body-medium text-medium-emphasis"
            >
                {{ task.postscriptum }}
            </div>
        </div>

        <div class="px-5 pt-5 pb-5">
            <slot name="answers" />
        </div>

        <div
            v-if="errors.has(task.id)"
            class="px-5 pb-5"
        >
            <v-alert
                density="comfortable"
                variant="tonal"
                type="error"
            >
                <div class="d-flex align-center justify-space-between ga-3">
                    <span class="text-body-small">
                        Ошибка сохранения. Пожалуйста, повторите действие.
                    </span>

                    <v-btn
                        icon
                        variant="text"
                        color="error"
                        size="small"
                        :disabled="false"
                        @click="emit('retry')"
                    >
                        <v-icon
                            :icon="mdiRefresh"
                            size="20"
                        />
                    </v-btn>
                </div>
            </v-alert>
        </div>
    </div>
</template>