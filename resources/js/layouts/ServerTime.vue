
<script setup lang="ts">
import { Endpoint } from '@/interfaces/Interfaces';
import { useHttp } from '@inertiajs/vue3';
import { onMounted, onUnmounted, ref } from 'vue';

const props = defineProps<{
    timeSyncEndpoint: Endpoint
}>()

const formattedTime = ref<string | null>(null);

const serverTime = ref<number | null>(null);
const startTime = ref<number | null>(null);
const timeZone = ref<string | null>(null);

const timeApi = useHttp<{}, Time>();

interface Time {
    timestamp: number;
    timeZone: string;
}

let clockInterval: ReturnType<typeof setInterval> | null = null;
let syncInterval: ReturnType<typeof setInterval> | null = null;

const syncTime = () => {
    timeApi.submit(props.timeSyncEndpoint.method, props.timeSyncEndpoint.url, {
        onSuccess(response) {
            serverTime.value = response.timestamp * 1000;
            startTime.value = performance.now();
            timeZone.value = response.timeZone;

            updateTime();
        },
    });
};

const updateTime = () => {
    if (
        startTime.value === null ||
        serverTime.value === null ||
        timeZone.value === null
    ) return;

    const elapsed = performance.now() - startTime.value;
    const currentTime = new Date(serverTime.value + elapsed);

    formattedTime.value = new Intl.DateTimeFormat('ru-RU', {
        timeZone: timeZone.value,
        hour: '2-digit',
        minute: '2-digit',
        hour12: false,
    }).format(currentTime);
};

onMounted(() => {
    syncTime();

    clockInterval = setInterval(updateTime, 1000);
    syncInterval = setInterval(syncTime, 5 * 60 * 1000);
});

onUnmounted(() => {
    if (clockInterval) clearInterval(clockInterval);
    if (syncInterval) clearInterval(syncInterval);
});
</script>


<template>
    <v-tooltip
        text="Это серверное время. Все процессы работают по нему."
        location="bottom"
    >
        <template #activator="{ props }">
            <v-chip
                v-bind="props"
                color="primary"
                variant="text"
                size="large"
                class="text-mono font-weight-bold"
            >
                <span class="text-body-2">
                    {{ formattedTime ?? '--:--' }}
                </span>
            </v-chip>
        </template>
    </v-tooltip>
</template>
