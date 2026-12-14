<script setup lang="ts">
const props = defineProps<{
    order: string,
    saving: boolean
}>()
</script>


<template>
    <div class="d-flex align-center ga-3 pa-4" style="min-width: 0;">
        <v-chip
            size="small"
            color="primary"
            variant="tonal"
            :text="`Задание ${order}`"
        />

        <div
            v-if="saving"
            class="d-flex align-center ga-2 text-body-small text-medium-emphasis"
        >
            <v-progress-circular
                indeterminate
                color="primary"
                size="16"
                width="2"
            />

            <span>Сохранение ответа...</span>
        </div>
    </div>
</template>