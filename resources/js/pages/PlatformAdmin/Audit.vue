
<script setup lang="ts">
import { ref, watch, computed, onBeforeUnmount } from 'vue'
import { router } from '@inertiajs/vue3'
import EmployeeLayout from '@/layouts/EmployeeLayout.vue'

import {
    mdiMagnify,
    mdiFilterOutline,
    mdiRefresh,
    mdiChevronDown,
    mdiCodeJson,
    mdiAccountOutline,
    mdiDatabaseOutline,
    mdiContentCopy,
    mdiClipboardTextOutline,
    mdiClose,
    mdiSwapHorizontal,
    mdiCheckCircleOutline,
} from '@mdi/js'

defineOptions({
    layout: [EmployeeLayout],
})

interface AuditEntity {
    id: number | string | null
    type: string | null
    label: string | null
}

interface AttributeChange {
    key: string
    oldValue: unknown
    newValue: unknown
    hasOld: boolean
    hasNew: boolean
}

interface AuditItem {
    id: number
    description: string
    event: string | null
    log_name: string | null
    causer: AuditEntity
    subject: AuditEntity
    properties: Record<string, any>
    attribute_changes: {
        old: Record<string, unknown>
        attributes: Record<string, unknown>
    }
    created_at: string
}

interface PaginatedItems {
    data: AuditItem[]
    current_page: number
    last_page: number
    per_page: number
    total: number
    from: number | null
    to: number | null
}

interface AuditFilters {
    causer_id: string
    subject_id: string
    causer_type: string
    subject_type: string
    action: string
}

interface MorphType {
    title: string
    value: string
}

const props = defineProps<{
    items: PaginatedItems
    filters: AuditFilters
    causerTypes: MorphType[]
    subjectTypes: MorphType[]
}>()

const filters = ref<AuditFilters>({
    causer_id: props.filters.causer_id ?? '',
    subject_id: props.filters.subject_id ?? '',
    causer_type: props.filters.causer_type ?? '',
    subject_type: props.filters.subject_type ?? '',
    action: props.filters.action ?? '',
})

const perPage = ref(props.items.per_page)
const loading = ref(false)
const expanded = ref<number[]>([])

let debounceTimer: ReturnType<typeof setTimeout> | null = null
let skipNextWatch = false

const hasFilters = computed(() =>
    Object.values(filters.value).some(value => value.trim() !== '')
)

const activeFiltersCount = computed(() =>
    Object.values(filters.value).filter(value => value.trim() !== '').length
)

const headers = [
    { title: 'ID', key: 'id', width: '80px' },
    { title: 'EVENT', key: 'event' },
    { title: 'CAUSER', key: 'causer' },
    { title: 'SUBJECT', key: 'subject' },
    { title: 'LOG', key: 'log_name' },
    { title: 'DATE', key: 'created_at' },
    {
        title: '',
        key: 'data-table-expand',
        sortable: false,
        width: '60px',
    },
]

function loadData(page = 1) {
    loading.value = true

    router.get(
        '/admin/audit',
        {
            ...filters.value,
            page,
            per_page: perPage.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            only: ['items', 'filters'],
            onFinish: () => {
                loading.value = false
            },
        }
    )
}

function clearFilters() {
    if (debounceTimer) {
        clearTimeout(debounceTimer)
    }

    skipNextWatch = true

    filters.value = {
        causer_id: '',
        subject_id: '',
        causer_type: '',
        subject_type: '',
        action: '',
    }

    loadData()
}

function changePerPage(value: number) {
    perPage.value = value
    loadData(1)
}

function refresh() {
    loadData(props.items.current_page)
}

watch(
    filters,
    () => {
        if (skipNextWatch) {
            skipNextWatch = false
            return
        }

        if (debounceTimer) {
            clearTimeout(debounceTimer)
        }

        debounceTimer = setTimeout(() => {
            loadData(1)
        }, 350)
    },
    { deep: true }
)

onBeforeUnmount(() => {
    if (debounceTimer) {
        clearTimeout(debounceTimer)
    }
})

function formatDate(date: string | null) {
    if (!date) return '—'

    return new Intl.DateTimeFormat('ru-RU', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
    }).format(new Date(date))
}

function formatModel(type: string | null) {
    if (!type) return '—'

    return type.split('\\').pop() ?? type
}

function getEventColor(event: string | null) {
    const colors: Record<string, string> = {
        created: 'success',
        updated: 'info',
        deleted: 'error',
        restored: 'warning',
    }

    return colors[event?.toLowerCase() ?? ''] ?? 'secondary'
}

function getEventLabel(item: AuditItem) {
    const labels: Record<string, string> = {
        created: 'Created',
        updated: 'Updated',
        deleted: 'Deleted',
        restored: 'Restored',
    }

    return labels[item.event?.toLowerCase() ?? ''] ?? item.description
}

function formatValue(value: unknown): string {
    if (value === null || value === undefined) {
        return 'null'
    }

    if (typeof value === 'object') {
        return JSON.stringify(value, null, 2)
    }

    return String(value)
}

function getAttributeChanges(item: AuditItem): AttributeChange[] {
    const old = item.attribute_changes?.old ?? {}
    const attributes = item.attribute_changes?.attributes ?? {}

    const keys = new Set([
        ...Object.keys(old),
        ...Object.keys(attributes),
    ])

    return Array.from(keys).map(key => ({
        key,
        oldValue: old[key],
        newValue: attributes[key],
        hasOld: Object.prototype.hasOwnProperty.call(old, key),
        hasNew: Object.prototype.hasOwnProperty.call(attributes, key),
    }))
}

function formatJson(value: unknown) {
    return JSON.stringify(value ?? {}, null, 2)
}

async function copyJson(value: unknown) {
    try {
        await navigator.clipboard.writeText(formatJson(value))
    } catch (error) {
        console.error('Unable to copy JSON:', error)
    }
}
</script>

<template>
    <v-container fluid>
        <!-- Header -->
        <v-row align="center" class="mb-6">
            <v-col>
                <div class="text-overline text-medium-emphasis">
                    PLATFORM / MONITORING
                </div>

                <div class="text-h4 font-weight-bold">
                    Audit log
                </div>

                <div class="text-body-2 text-medium-emphasis mt-1">
                    Track and review activity across your platform.
                </div>
            </v-col>

            <v-col cols="auto">
                <v-btn
                    :prepend-icon="mdiRefresh"
                    :loading="loading"
                    @click="refresh"
                >
                    Refresh
                </v-btn>
            </v-col>
        </v-row>

        <!-- Statistics -->
        <v-row class="mb-4">
            <v-col cols="12" sm="6" md="3">
                <v-card>
                    <v-card-text>
                        <div class="text-body-2 text-medium-emphasis">
                            Total events
                        </div>

                        <div class="text-h4 font-weight-bold mt-2">
                            {{ items.total.toLocaleString() }}
                        </div>
                    </v-card-text>
                </v-card>
            </v-col>

            <v-col cols="12" sm="6" md="3">
                <v-card>
                    <v-card-text>
                        <div class="text-body-2 text-medium-emphasis">
                            Current page
                        </div>

                        <div class="text-h4 font-weight-bold mt-2">
                            {{ items.current_page }}
                            <span class="text-medium-emphasis text-body-1">
                                / {{ items.last_page }}
                            </span>
                        </div>
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>

        <!-- Filters -->
        <v-card class="mb-5">
            <v-card-title class="d-flex align-center ga-2">
                <v-icon :icon="mdiFilterOutline" />

                <span class="text-subtitle-1">
                    Filters
                </span>

                <v-chip
                    v-if="activeFiltersCount"
                    size="x-small"
                    color="primary"
                    variant="tonal"
                >
                    {{ activeFiltersCount }}
                </v-chip>

                <v-spacer />

                <v-btn
                    v-if="hasFilters"
                    variant="text"
                    size="small"
                    :prepend-icon="mdiClose"
                    @click="clearFilters"
                >
                    Clear filters
                </v-btn>
            </v-card-title>

            <v-divider />

            <v-card-text>
                <v-row>
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field
                            v-model="filters.action"
                            label="Action"
                            placeholder="Search action..."
                            :prepend-inner-icon="mdiMagnify"
                            density="comfortable"
                            clearable
                        />
                    </v-col>

                    <v-col cols="12" sm="6" md="4">
                        <v-text-field
                            v-model="filters.causer_id"
                            label="Causer ID"
                            placeholder="Enter causer ID..."
                            :prepend-inner-icon="mdiAccountOutline"
                            density="comfortable"
                            clearable
                        />
                    </v-col>

                    <v-col cols="12" sm="6" md="4">
                        <v-autocomplete
                            v-model="filters.causer_type"
                            label="Causer Type"
                            placeholder="All causer types"
                            :items="causerTypes"
                            density="comfortable"
                            clearable
                            item-title="title"
                            item-value="value"
                        />
                    </v-col>

                    <v-col cols="12" sm="6" md="4">
                        <v-text-field
                            v-model="filters.subject_id"
                            label="Subject ID"
                            placeholder="Enter subject ID..."
                            :prepend-inner-icon="mdiDatabaseOutline"
                            density="comfortable"
                            clearable
                        />
                    </v-col>

                    <v-col cols="12" sm="6" md="4">
                        <v-autocomplete
                            v-model="filters.subject_type"
                            label="Subject Type"
                            placeholder="All subject types"
                            :items="subjectTypes"
                            density="comfortable"
                            clearable
                            item-title="title"
                            item-value="value"
                        />
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>

        <!-- Activity table -->
        <v-card>
            <v-card-title class="d-flex align-center justify-space-between py-4">
                <div>
                    <div class="text-h6">
                        Activity history
                    </div>

                    <div class="text-caption text-medium-emphasis">
                        Detailed record of platform events
                    </div>
                </div>

                <v-chip
                    size="small"
                    variant="tonal"
                    color="success"
                >
                    {{ items.total }} events
                </v-chip>
            </v-card-title>

            <v-divider />

            <v-data-table
                :headers="headers"
                :items="items.data"
                :loading="loading"
                :items-per-page="-1"
                item-value="id"
                show-expand
                v-model:expanded="expanded"
                hide-default-footer
                hover
            >
                <!-- ID -->
                <template #item.id="{ item }">
                    <span class="text-caption text-medium-emphasis">
                        #{{ item.id }}
                    </span>
                </template>

                <!-- Event -->
                <template #item.event="{ item }">
                    <div class="d-flex flex-column align-start ga-1">
                        <v-chip
                            size="small"
                            variant="tonal"
                            :color="getEventColor(item.event)"
                        >
                            {{ getEventLabel(item) }}
                        </v-chip>

                        <span
                            v-if="item.event && item.description !== item.event"
                            class="text-caption text-medium-emphasis"
                        >
                            {{ item.description }}
                        </span>
                    </div>
                </template>

                <!-- Causer -->
                <template #item.causer="{ item }">
                    <div class="d-flex align-center ga-2">
                        <v-avatar
                            size="32"
                            color="primary"
                            variant="tonal"
                        >
                            <v-icon :icon="mdiAccountOutline" size="18" />
                        </v-avatar>

                        <div>
                            <div class="text-body-2 font-weight-medium">
                                {{ item.causer.label || 'System' }}
                            </div>

                            <div class="text-caption text-medium-emphasis">
                                {{ formatModel(item.causer.type) }}

                                <template v-if="item.causer.id">
                                    #{{ item.causer.id }}
                                </template>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Subject -->
                <template #item.subject="{ item }">
                    <div class="d-flex align-center ga-2">
                        <v-avatar
                            size="32"
                            color="secondary"
                            variant="tonal"
                        >
                            <v-icon :icon="mdiDatabaseOutline" size="18" />
                        </v-avatar>

                        <div>
                            <div class="text-body-2 font-weight-medium">
                                {{ item.subject.label || '—' }}
                            </div>

                            <div class="text-caption text-medium-emphasis">
                                {{ formatModel(item.subject.type) }}

                                <template v-if="item.subject.id">
                                    #{{ item.subject.id }}
                                </template>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Log name -->
                <template #item.log_name="{ item }">
                    <v-chip size="small" variant="outlined">
                        {{ item.log_name || 'default' }}
                    </v-chip>
                </template>

                <!-- Date -->
                <template #item.created_at="{ item }">
                    <span class="text-body-2 text-medium-emphasis">
                        {{ formatDate(item.created_at) }}
                    </span>
                </template>

                <!-- Expand button -->
                <template #item.data-table-expand="{ internalItem, isExpanded, toggleExpand }">
                    <v-btn
                        :icon="isExpanded(internalItem) ? mdiChevronDown : mdiCodeJson"
                        variant="text"
                        size="small"
                        @click="toggleExpand(internalItem)"
                    />
                </template>

                <!-- Expanded row -->
                <template #expanded-row="{ columns, item }">
                    <tr>
                        <td :colspan="columns.length" class="pa-4">
                            <v-card variant="tonal">
                                <v-card-title class="text-subtitle-1">
                                    Activity details
                                </v-card-title>

                                <v-card-text>
                                    <!-- Metadata -->
                                    <v-row>
                                        <v-col cols="12" sm="6" md="3">
                                            <div class="text-caption text-medium-emphasis">
                                                ACTIVITY ID
                                            </div>

                                            <div class="text-body-2 font-weight-medium">
                                                #{{ item.id }}
                                            </div>
                                        </v-col>

                                        <v-col cols="12" sm="6" md="3">
                                            <div class="text-caption text-medium-emphasis">
                                                CAUSER TYPE
                                            </div>

                                            <div class="text-body-2">
                                                {{ item.causer.type || '—' }}
                                            </div>
                                        </v-col>

                                        <v-col cols="12" sm="6" md="3">
                                            <div class="text-caption text-medium-emphasis">
                                                SUBJECT TYPE
                                            </div>

                                            <div class="text-body-2">
                                                {{ item.subject.type || '—' }}
                                            </div>
                                        </v-col>

                                        <v-col cols="12" sm="6" md="3">
                                            <div class="text-caption text-medium-emphasis">
                                                LOG NAME
                                            </div>

                                            <div class="text-body-2">
                                                {{ item.log_name || 'default' }}
                                            </div>
                                        </v-col>
                                    </v-row>

                                    <v-divider class="my-4" />

                                    <!-- Attribute changes -->
                                    <div class="d-flex align-center ga-2 mb-4">
                                        <v-icon
                                            :icon="mdiSwapHorizontal"
                                            color="primary"
                                        />

                                        <span class="text-subtitle-1 font-weight-bold">
                                            Attribute changes
                                        </span>

                                        <v-chip
                                            size="x-small"
                                            variant="tonal"
                                        >
                                            {{ getAttributeChanges(item).length }}
                                        </v-chip>
                                    </div>

                                    <template v-if="getAttributeChanges(item).length">
                                        <v-table density="comfortable">
                                            <thead>
                                                <tr>
                                                    <th class="text-left">
                                                        Attribute
                                                    </th>

                                                    <th class="text-left">
                                                        Old value
                                                    </th>

                                                    <th class="text-center">
                                                        <v-icon
                                                            :icon="mdiSwapHorizontal"
                                                            size="small"
                                                        />
                                                    </th>

                                                    <th class="text-left">
                                                        New value
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr
                                                    v-for="change in getAttributeChanges(item)"
                                                    :key="change.key"
                                                >
                                                    <td>
                                                        <span class="font-weight-medium">
                                                            {{ change.key }}
                                                        </span>
                                                    </td>

                                                    <td>
                                                        <v-sheet
                                                            rounded
                                                            color="error"
                                                            class="pa-2"
                                                            style="background-color: rgba(var(--v-theme-error), 0.08)"
                                                        >
                                                            <pre class="text-body-2 text-error text-wrap">{{ change.hasOld ? formatValue(change.oldValue) : '—' }}</pre>
                                                        </v-sheet>
                                                    </td>

                                                    <td class="text-center">
                                                        <v-icon
                                                            :icon="mdiSwapHorizontal"
                                                            color="medium-emphasis"
                                                            size="small"
                                                        />
                                                    </td>

                                                    <td>
                                                        <v-sheet
                                                            rounded
                                                            color="success"
                                                            class="pa-2"
                                                            style="background-color: rgba(var(--v-theme-success), 0.08)"
                                                        >
                                                            <pre class="text-body-2 text-success text-wrap">{{ change.hasNew ? formatValue(change.newValue) : '—' }}</pre>
                                                        </v-sheet>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </v-table>
                                    </template>

                                    <v-alert
                                        v-else
                                        type="info"
                                        variant="tonal"
                                        density="compact"
                                        class="mb-4"
                                    >
                                        No attribute changes recorded for this activity.
                                    </v-alert>

                                    <v-divider class="my-4" />

                                    <!-- Properties JSON -->
                                    <div class="d-flex align-center justify-space-between mb-3">
                                        <div class="d-flex align-center ga-2">
                                            <v-icon :icon="mdiCodeJson" />

                                            <span class="text-subtitle-2 font-weight-bold">
                                                Raw properties
                                            </span>
                                        </div>

                                        <v-btn
                                            size="small"
                                            variant="text"
                                            :prepend-icon="mdiContentCopy"
                                            @click="copyJson(item.properties)"
                                        >
                                            Copy JSON
                                        </v-btn>
                                    </div>

                                    <v-sheet
                                        rounded="lg"
                                        border
                                        color="surface"
                                        class="pa-4"
                                    >
                                        <pre class="text-body-2 overflow-x-auto">{{ formatJson(item.properties) }}</pre>
                                    </v-sheet>
                                </v-card-text>
                            </v-card>
                        </td>
                    </tr>
                </template>

                <!-- Empty state -->
                <template #no-data>
                    <v-empty-state
                        title="No activity found"
                        text="There are no events matching your filters."
                        :icon="mdiClipboardTextOutline"
                    >
                        <template #actions>
                            <v-btn
                                v-if="hasFilters"
                                variant="outlined"
                                @click="clearFilters"
                            >
                                Clear filters
                            </v-btn>
                        </template>
                    </v-empty-state>
                </template>
            </v-data-table>

            <v-divider />

            <!-- Pagination -->
            <v-card-text class="d-flex flex-wrap align-center justify-space-between ga-4">
                <div class="text-caption text-medium-emphasis">
                    Showing
                    <strong>{{ items.from ?? 0 }}–{{ items.to ?? 0 }}</strong>
                    of
                    <strong>{{ items.total }}</strong>
                </div>

                <div class="d-flex flex-wrap align-center ga-4">
                    <v-select
                        v-model="perPage"
                        :items="[10, 20, 50, 100]"
                        label="Per page"
                        density="compact"
                        variant="outlined"
                        hide-details
                        style="width: 110px"
                        @update:model-value="changePerPage"
                    />

                    <v-pagination
                        :model-value="items.current_page"
                        :length="Math.max(items.last_page, 1)"
                        :total-visible="5"
                        density="comfortable"
                        @update:model-value="loadData"
                    />
                </div>
            </v-card-text>
        </v-card>
    </v-container>
</template>
