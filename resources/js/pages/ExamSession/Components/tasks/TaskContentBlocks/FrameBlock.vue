<script setup lang="ts">
import RenderBlocks from './RenderBlocks.vue';
const props = defineProps<{
    value : any
}>()

</script>

<template>
    <v-card
        variant="outlined"
        class="my-4"
    >
        <v-card-text class="px-5 py-4">
            <RenderBlocks :content="value" />
        </v-card-text>
    </v-card>
</template>


