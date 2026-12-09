<script setup lang="ts">

const props = defineProps<{
  errors?: {
    dateFrom?: string
    dateTo?: string
  }
}>()

const dateFrom = defineModel<string | null>('dateFrom', {default:null})
const dateTo = defineModel<string | null>('dateTo', {default:null})
</script>


<template>
    <div class="d-flex flex-column ga-3">
        <span class="text-body-small text-medium-emphasis">
            Период
        </span>

        <div class="d-flex flex-column flex-sm-row ga-2">
            <div class="flex-grow-1" style="min-width: 0;">
                <v-date-input
                    v-model="dateFrom"
                    name="dateFrom"
                    label="Дата начала"
                    :error-messages="props.errors?.dateFrom"
                    hide-details="auto"
                />
            </div>

            <div class="flex-grow-1" style="min-width: 0;">
                <v-date-input
                    v-model="dateTo"
                    name="dateTo"
                    label="Дата окончания"
                    :error-messages="props.errors?.dateTo"
                    hide-details="auto"
                />
            </div>
        </div>
    </div>
</template>