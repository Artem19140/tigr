<script setup lang="ts">
import { AttemptConduct, AttemptReview } from '@/interfaces/Attempt';
import { mdiCheckCircleOutline } from '@mdi/js'

const props = defineProps<{
    attempt:AttemptReview | AttemptConduct
}>()
</script>


<template>
    <div
        v-if="!attempt.reviewedAt"
        class="text-center py-2 text-body-small text-medium-emphasis"
    >
        Баллы сохраняются автоматически
    </div>

    <div
        v-else
        class="d-flex justify-center py-2"
    >
        <div class="d-flex align-center ga-2 text-body-small text-success font-weight-medium">
            <v-icon
                :icon="mdiCheckCircleOutline"
                size="18"
            />
            Попытка проверена — изменения недоступны
        </div>
    </div>
</template>
