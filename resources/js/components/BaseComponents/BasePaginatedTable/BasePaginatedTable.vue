<script setup lang="ts" generic="T">
import AppPaginator from '@/components/UI/AppPaginator/AppPaginator.vue';
import { Paginated } from '@interfaces/Interfaces';
const props = defineProps<{
    elements?: Paginated<T>,
    headers: Array<Object>,
    title?:string
    loading?:boolean,
}>()

const emit = defineEmits<{
    (e: 'row-click', item: T): void
}>()
</script>

<template>
    <v-card>
        <div class="table-header">
            <div class="d-flex align-center justify-space-between flex-wrap ga-3">
                <div class="d-flex align-center ga-3 min-w-0">
                    <div class="text-subtitle-1 font-weight-medium text-truncate">
                        {{ title ?? 'Таблица' }}
                    </div>

                    <slot name="header-left" />
                </div>
                <div class="flex align-center gap-2 pr-4">
                    <slot name="header-actions" />
                </div>

            </div>
        </div>

        <v-divider />

        <v-data-table
            :items="elements?.data"
            :headers="headers"
            :loading="loading"
            hover
            @click:row="(event :Event, { item } : any) => emit('row-click', item)"
        >
            <template
                v-for="(_, slotName) in $slots"
                #[slotName]="slotProps"
            >
                <slot :name="slotName" v-bind="slotProps" />
            </template>

            <template #bottom>
                <div class="table-footer">
                    <AppPaginator
                        v-if="elements"
                        :meta="elements.meta"
                        :links="elements.links"
                        :loading="loading"
                    />
                </div>
            </template>
        </v-data-table>
    </v-card>
</template>

<style lang="css" scoped>

.table-header {
    padding: 14px 16px;
    position: sticky;
    top: 0;
    z-index: 2;
    backdrop-filter: blur(10px);
}

.table-footer {
    padding: 12px 16px;
    border-top: 1px solid rgba(var(--v-border-color), 0.08);
}
</style>