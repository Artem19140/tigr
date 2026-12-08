<script setup lang="ts">
import RenderBlocks from './RenderBlocks.vue';

const props = defineProps<{
    children:Array<Object>,
    justify?:string,
    hint?:string,
    direction?:string,
    align?:string,
    width?:number,
    gap?:number
}>()

</script>

<template>
    <div class="my-4 w-100">
        <div
            class="d-flex"
            :class="{
                'justify-space-between': justify === 'between',
                'flex-column': direction === 'column',
                'align-end': align === 'end',
            }"
            :style="{ gap: `${gap}px`, minWidth: 0 }"
        >
            <RenderBlocks :content="children" />
        </div>
    </div>
</template>