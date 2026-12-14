<script setup lang="ts">
import { useTimer } from '@/composables/useTimer';
import { computed} from 'vue';

const {timeLeft} = useTimer()

const formattedTime = computed(() => {
    const seconds = timeLeft.value % 60
    return `${minutes.value}:${seconds.toString().padStart(2, '0')}`
})

const minutes = computed(() => {
    return Math.floor(timeLeft.value / 60)
})

const limit = 5;
</script>

<template>
    <v-sheet
        class="d-flex align-center justify-space-between px-3 py-2"
        rounded="lg"
        :color="minutes <= limit ? 'error' : 'surface-variant'"
        variant="tonal"
    >
        <span
            class="text-body-small font-weight-medium"
            :class="minutes <= limit ? 'text-on-error' : 'text-medium-emphasis'"
        >
            Время
        </span>

        <span
            class="text-body-medium font-weight-semibold tabular-nums ml-1"
            :class="minutes <= limit ? 'text-on-error' : 'text-high-emphasis'"
        >
            {{ formattedTime }}
        </span>
    </v-sheet>
</template>