<script setup lang="ts">
import { watch } from 'vue';

const props = defineProps<{
    inputAttr:Object,
    checkboxAttr:Object
}>()

const input = defineModel<string | null>('input')
const checkbox = defineModel<boolean>('checkbox', {default:false})

watch(() => checkbox.value, () => {
    if(!checkbox.value) return
    input.value = null
})
</script>

<template>
    <div class="d-flex flex-column pa-0">
        <v-text-field
            v-model="input"
            :disabled="checkbox"
            v-bind="inputAttr"
        />

        <v-checkbox
            v-model="checkbox"
            v-bind="checkboxAttr"
        />
    </div>
</template>