<script setup lang="ts">
const props = defineProps<{
    value : string,
    font?:string
}>()
</script>

<template>
    <div
        class="text-body-medium"
        :class="{
            'font-weight-bold': font === 'bold'
        }"
    >
        {{ value }}
    </div>
</template>