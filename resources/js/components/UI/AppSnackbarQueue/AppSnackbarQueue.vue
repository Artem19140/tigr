<script setup lang="ts">
import { useSnackbarQueue } from '@/composables/useSnackbarQueue';
const {messages, queue} = useSnackbarQueue()
import { mdiClose } from '@mdi/js'

</script>


<template>
    <v-snackbar-queue
        ref="queue"
        v-model="messages"
        :total-visible="2"
        location="bottom center"
        closable
        timeout
        transition="bouncy-slide-auto"
    >
        <template #actions="{ props }">
            <v-btn
                v-bind="props"
                variant="text"
                :icon="mdiClose"
            />
        </template>
    </v-snackbar-queue>
</template>
