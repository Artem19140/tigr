<script setup lang="ts">
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import SessionCard from './Components/SessionCard.vue';
import LogoutAllDevicesModal from '@/layouts/LogoutAllDevicesModal.vue';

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

    <v-container>
        <div class="max-w-2xl mx-auto">
            <header class="mb-8">
                <h1>Активные сессии</h1>

                <p class="text-secondary mt-2">
                    Здесь отображаются устройства, на которых выполнен вход
                    в ваш аккаунт. Вы можете завершить любую сессию,
                    кроме текущей.
                </p>
            </header>

            <section v-if="currentSession" class="mb-8">
                <div class="flex items-center justify-between mb-3">
                    <h2>Текущая сессия</h2>
                    <v-chip color="success" size="small">
                        Активна
                    </v-chip>
                </div>

                <SessionCard :session="currentSession" />

                <v-btn
                    color="error"
                    variant="tonal"
                    class="w-100 mt-4"
                    @click="isOpen = true"
                >
                    Выйти с других устройств
                </v-btn>
            </section>

            <section>
                <div class="flex items-center justify-between mb-3">
                    <h2>Другие сессии</h2>

                    <span class="text-secondary text-sm">
                        {{ sessionsWithoutCurrent.length }}
                    </span>
                </div>

                <div v-if="sessionsWithoutCurrent.length" class="space-y-3">
                    <SessionCard
                        v-for="session in sessionsWithoutCurrent"
                        :key="session.id"
                        :session="session"
                    />
                </div>

                <v-card v-else>
                    <v-card-text class="text-center py-8">
                        <p>Других активных сессий нет</p>
                        <p class="text-secondary text-sm mt-1">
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