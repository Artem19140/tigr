
<script setup lang="ts">
const props = defineProps<{
    status?: 'absent' | 'annulled' | 'failed' | 'passed'
}>()

const statuses = {
    absent: { text: 'н/я', color: 'secondary' },
    annulled: { text: 'Снят', color: 'warning' },
    failed: { text: 'Не сдан', color: 'error' },
    passed: { text: 'Сдан', color: 'success' },
} as const
</script>

<template>
    <div
        v-if="props.status"
        class="d-inline-flex align-center ga-2 text-body-small"
    >
        <span
            class="rounded-circle flex-shrink-0"
            :class="`bg-${statuses[props.status].color}`"
            style="width: 7px; height: 7px;"
        />

        <span :class="`text-${statuses[props.status].color}`">
            {{ statuses[props.status].text }}
        </span>
    </div>
</template>
