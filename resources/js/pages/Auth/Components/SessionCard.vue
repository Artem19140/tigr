<script setup lang="ts">
import { useConfirm } from '@/composables/useConfirm.js';
import { Session } from '../OtherDevices.vue';
import { router } from '@inertiajs/vue3';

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
        <v-card-title>
            {{ session.userAgent }}
        </v-card-title>

        <v-card-text>
            <div class="space-y-2">
                <p>
                    IP-адрес: {{ session.ipAddress }}
                </p>

                <p>
                    Последняя активность: {{ session.lastActivity }}
                </p>
            </div>
        </v-card-text>

        <v-card-actions v-if="!session.isCurrent && session.deleteUrl">
            <v-spacer />

            <v-btn
                color="error"
                variant="text"
                @click="destroy"
            >
                Завершить сессию
            </v-btn>
        </v-card-actions>
    </v-card>
</template>