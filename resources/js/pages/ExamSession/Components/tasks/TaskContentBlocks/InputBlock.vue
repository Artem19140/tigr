<script setup lang="ts">
import { inject } from 'vue'

const props = defineProps<{
    field_id:string,
    hint?:string,
    width?:number,
    prepend?:string,
    append?:string,
    sd: string
}>()

const form = inject<Record<string, any>>('form')
const checking = inject<boolean>('checking')
</script>


<template>
    <div class="mx-1" style="min-width: 0;">
        <div class="d-flex flex-column w-100">
            <div class="d-flex align-center ga-1" style="min-width: 0;">
                <span class="flex-shrink-0">{{ prepend }}</span>

                <v-textarea
                    v-if="form"
                    v-model="form[field_id]"
                    :name="field_id"
                    :readonly="checking"
                    rows="1"
                    auto-grow
                    hide-details
                    class="flex-grow-1"
                    style="min-width: 0;"
                />

                <span class="flex-shrink-0">{{ append }}</span>
            </div>

            <div class="my-1 text-center text-body-small text-medium-emphasis">
                {{ hint }}
            </div>
        </div>
    </div>
</template>