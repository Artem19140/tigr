<script setup lang="ts">
import { useConfirm } from '@/composables/useConfirm.js';
import { Session } from '../OtherDevices.vue';
import { router } from '@inertiajs/vue3';
import { mdiLogout } from '@mdi/js';

const props = defineProps<{
   session: Session
}>()

const destroy = async () => {
    const {confirmOpen} = useConfirm()
    const ok = await confirmOpen('Завершить сессию?')
    if(! ok) return
    if(! props.session.deleteUrl) return
    router.delete(props.session.deleteUrl)
}
</script>

<template>
    <v-card>
        <v-card-title class="text-title-medium text-high-emphasis text-break">
            {{ session.userAgent }}
        </v-card-title>

        <v-card-text class="pt-0">
            <div class="d-flex flex-column ga-3">
                <div class="d-flex flex-column">
                    <span class="text-body-small text-medium-emphasis">
                        IP-адрес
                    </span>
                    <span class="text-body-medium text-high-emphasis">
                        {{ session.ipAddress }}
                    </span>
                </div>

                <v-divider />

                <div class="d-flex flex-column">
                    <span class="text-body-small text-medium-emphasis">
                        Последняя активность
                    </span>
                    <span class="text-body-medium text-high-emphasis">
                        {{ session.lastActivity }}
                    </span>
                </div>
            </div>
        </v-card-text>

        <v-card-actions
            v-if="!session.isCurrent && session.deleteUrl"
            class="pt-0"
        >
            <v-spacer />

            <v-btn
                color="error"
                variant="text"
                size="small"
                @click="destroy"
            >
                <v-icon :icon="mdiLogout" start />
                Завершить сессию
            </v-btn>
        </v-card-actions>
    </v-card>
</template>