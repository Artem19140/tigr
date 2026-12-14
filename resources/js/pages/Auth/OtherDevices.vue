<script setup lang="ts">
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import SessionCard from './Components/SessionCard.vue';
import LogoutAllDevicesModal from '@/layouts/LogoutAllDevicesModal.vue';
import { mdiCheckCircleOutline } from '@mdi/js';

defineOptions({
  layout: [EmployeeLayout]
})

const props = defineProps<{
    sessions: Array<Session>,
    logoutOtherDevicesUrl: string
}>()

const currentSession = computed(
    () => props.sessions.find(s => s.isCurrent)
)

const sessionsWithoutCurrent = computed(
    () => props.sessions.filter(s => ! s.isCurrent)
)

export interface Session{
    id: number,
    ipAddress: string,
    userAgent: string,
    lastActivity: string,
    isCurrent: boolean,
    deleteUrl: string | null
}

const isOpen = ref<boolean>(false)
</script>

<template>
    <Head>
        <title>Активные сессии</title>
    </Head>

    <v-container class="py-6">
        <div class="mx-auto" style="max-width: 42rem;">
            <header class="mb-8">
                <h1 class="text-headline-medium text-high-emphasis">
                    Активные сессии
                </h1>

                <p class="text-body-medium text-medium-emphasis mt-2">
                    Здесь отображаются устройства, на которых выполнен вход
                    в ваш аккаунт. Вы можете завершить любую сессию,
                    кроме текущей.
                </p>
            </header>

            <section v-if="currentSession" class="mb-8">
                <div class="d-flex align-center justify-space-between mb-3">
                    <h2 class="text-title-medium text-high-emphasis">
                        Текущая сессия
                    </h2>

                    <v-chip
                        color="success"
                        size="small"
                    >
                        Активна
                    </v-chip>
                </div>

                <SessionCard :session="currentSession" />

                <v-btn
                    color="error"
                    variant="tonal"
                    block
                    class="mt-4"
                    @click="isOpen = true"
                >
                    Выйти с других устройств
                </v-btn>
            </section>

            <section>
                <div class="d-flex align-center justify-space-between mb-3">
                    <h2 class="text-title-medium text-high-emphasis">
                        Другие сессии
                    </h2>

                    <span class="text-body-small text-medium-emphasis tabular-nums">
                        {{ sessionsWithoutCurrent.length }}
                    </span>
                </div>

                <div
                    v-if="sessionsWithoutCurrent.length"
                    class="d-flex flex-column ga-3"
                >
                    <SessionCard
                        v-for="session in sessionsWithoutCurrent"
                        :key="session.id"
                        :session="session"
                    />
                </div>

                <v-card v-else>
                    <v-card-text class="text-center py-8">
                        <v-avatar
                            color="success"
                            variant="tonal"
                            size="48"
                            class="mb-3"
                        >
                            <v-icon :icon="mdiCheckCircleOutline" size="24" />
                        </v-avatar>

                        <div class="text-body-medium font-weight-medium text-high-emphasis">
                            Других активных сессий нет
                        </div>

                        <p class="text-body-small text-medium-emphasis mt-1">
                            Ваш аккаунт используется только на этом устройстве.
                        </p>
                    </v-card-text>
                </v-card>
            </section>
        </div>
    </v-container>

    <LogoutAllDevicesModal
        v-model="isOpen"
        :url="logoutOtherDevicesUrl"
    />
</template>