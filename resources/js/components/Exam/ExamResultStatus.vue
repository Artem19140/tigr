<script setup lang="ts">
const props = defineProps<{
  status?: 'absent' | 'annulled' | 'failed' | 'passed'
}>()

const statuses = {
  absent: { text: 'н/я', class: 'bg-[#9e9e9e]' },
  annulled: { text: 'Снят', class: 'bg-orange-600' },
  failed: { text: 'Не сдан', class: 'bg-red-500' },
  passed: { text: 'Сдан', class: 'bg-green-500' },
} as const
</script>


<template>
    <div
        v-if="props.status"
        class="d-inline-flex align-center ga-2 text-body-small"
    >
        <span
            class="rounded-circle flex-shrink-0"
            :class="statuses[props.status].class"
            style="width: 6px; height: 6px;"
        />

        <span class="text-medium-emphasis">
            {{ statuses[props.status].text }}
        </span>
    </div>
</template>
