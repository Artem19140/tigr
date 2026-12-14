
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
    mdiSwapHorizontal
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
    <Head title="Журнал аудита" />

    <v-container fluid class="py-5 py-sm-6">
        <div class="d-flex flex-wrap align-center justify-space-between ga-3 mb-6">
            <div>
                <div class="text-overline text-medium-emphasis">
                    МОНИТОРИНГ / СИСТЕМА
                </div>

                <h1 class="text-headline-medium text-high-emphasis">
                    Журнал аудита
                </h1>

                <div class="text-body-small text-medium-emphasis mt-1">
                    История действий пользователей и изменений в системе
                </div>
            </div>

            <v-btn
                color="primary"
                variant="tonal"
                :prepend-icon="mdiRefresh"
                :loading="loading"
                @click="refresh"
            >
                Обновить
            </v-btn>
        </div>

        <v-row class="mb-4">
            <v-col cols="12" sm="6" md="3">
                <v-card height="100%">
                    <v-card-text>
                        <div class="text-body-small text-medium-emphasis">
                            Всего событий
                        </div>

                        <div class="text-headline-medium font-weight-bold mt-2">
                            {{ items.total.toLocaleString('ru-RU') }}
                        </div>
                    </v-card-text>
                </v-card>
            </v-col>

            <v-col cols="12" sm="6" md="3">
                <v-card height="100%">
                    <v-card-text>
                        <div class="text-body-small text-medium-emphasis">
                            Текущая страница
                        </div>

                        <div class="text-headline-medium font-weight-bold mt-2">
                            {{ items.current_page }}
                            <span class="text-body-medium text-medium-emphasis">
                                / {{ items.last_page }}
                            </span>
                        </div>
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>

        <v-card class="mb-5">
            <v-card-text class="pa-4 pa-sm-5">
                <div class="d-flex align-center ga-2 mb-4">
                    <v-icon :icon="mdiFilterOutline" color="primary" />

                    <div class="text-title-medium">
                        Фильтры
                    </div>

                    <v-chip
                        v-if="activeFiltersCount"
                        size="small"
                        color="primary"
                        variant="tonal"
                    >
                        {{ activeFiltersCount }}
                    </v-chip>

                    <v-spacer />

                    <v-btn
                        v-if="hasFilters"
                        variant="text"
                        color="secondary"
                        size="small"
                        :prepend-icon="mdiClose"
                        @click="clearFilters"
                    >
                        Сбросить
                    </v-btn>
                </div>

                <v-row>
                    <v-col cols="12" sm="6" md="4">
                        <v-text-field
                            v-model="filters.action"
                            label="Действие"
                            placeholder="Поиск по действию"
                            :prepend-inner-icon="mdiMagnify"
                            density="comfortable"
                            clearable
                            hide-details="auto"
                        />
                    </v-col>

                    <v-col cols="12" sm="6" md="4">
                        <v-text-field
                            v-model="filters.causer_id"
                            label="ID пользователя"
                            placeholder="Введите ID"
                            :prepend-inner-icon="mdiAccountOutline"
                            density="comfortable"
                            clearable
                            hide-details="auto"
                        />
                    </v-col>

                    <v-col cols="12" sm="6" md="4">
                        <v-autocomplete
                            v-model="filters.causer_type"
                            label="Тип пользователя"
                            placeholder="Все типы"
                            :items="causerTypes"
                            density="comfortable"
                            clearable
                            item-title="title"
                            item-value="value"
                            hide-details="auto"
                        />
                    </v-col>

                    <v-col cols="12" sm="6" md="4">
                        <v-text-field
                            v-model="filters.subject_id"
                            label="ID объекта"
                            placeholder="Введите ID"
                            :prepend-inner-icon="mdiDatabaseOutline"
                            density="comfortable"
                            clearable
                            hide-details="auto"
                        />
                    </v-col>

                    <v-col cols="12" sm="6" md="4">
                        <v-autocomplete
                            v-model="filters.subject_type"
                            label="Тип объекта"
                            placeholder="Все типы"
                            :items="subjectTypes"
                            density="comfortable"
                            clearable
                            item-title="title"
                            item-value="value"
                            hide-details="auto"
                        />
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>

        <v-card>
            <v-card-text class="d-flex align-center justify-space-between ga-3 pa-4 pa-sm-5">
                <div>
                    <div class="text-title-medium">
                        История активности
                    </div>

                    <div class="text-body-small text-medium-emphasis mt-1">
                        Подробная информация о событиях системы
                    </div>
                </div>

                <v-chip
                    size="small"
                    color="primary"
                    variant="tonal"
                >
                    {{ items.total }} событий
                </v-chip>
            </v-card-text>

            <v-divider />

            <v-data-table
                :headers="headers"
                :items="items.data"
                :loading="loading"
                :items-per-page="-1"
                item-value="id"
                show-expand
                
                hide-default-footer
                hover
            >
                <template #item.id="{ item }">
                    <span class="text-body-small text-medium-emphasis">
                        #{{ item.id }}
                    </span>
                </template>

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
                            <div class="text-body-small font-weight-medium">
                                {{ item.causer.label || 'Система' }}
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
                            <div class="text-body-small font-weight-medium">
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

                <template #item.log_name="{ item }">
                    <v-chip size="small" variant="outlined">
                        {{ item.log_name || 'default' }}
                    </v-chip>
                </template>

                <template #item.created_at="{ item }">
                    <span class="text-body-small text-medium-emphasis">
                        {{ formatDate(item.created_at) }}
                    </span>
                </template>

                <template #item.data-table-expand="{ internalItem, isExpanded, toggleExpand }">
                    <v-btn
                        :icon="isExpanded(internalItem) ? mdiChevronDown : mdiCodeJson"
                        variant="text"
                        size="small"
                        @click="toggleExpand(internalItem)"
                    />
                </template>

                <template #expanded-row="{ columns, item }">
                    <tr>
                        <td :colspan="columns.length" class="pa-2 pa-sm-4">
                            <v-card variant="flat">
                                <v-card-text class="pa-3 pa-sm-5">
                                    <div class="text-title-medium mb-4">
                                        Подробности события
                                    </div>

                                    <v-row>
                                        <v-col cols="12" sm="6" md="3">
                                            <div class="text-caption text-medium-emphasis">
                                                ID СОБЫТИЯ
                                            </div>

                                            <div class="text-body-medium font-weight-medium">
                                                #{{ item.id }}
                                            </div>
                                        </v-col>

                                        <v-col cols="12" sm="6" md="3">
                                            <div class="text-caption text-medium-emphasis">
                                                ТИП ПОЛЬЗОВАТЕЛЯ
                                            </div>

                                            <div class="text-body-small">
                                                {{ item.causer.type || '—' }}
                                            </div>
                                        </v-col>

                                        <v-col cols="12" sm="6" md="3">
                                            <div class="text-caption text-medium-emphasis">
                                                ТИП ОБЪЕКТА
                                            </div>

                                            <div class="text-body-small">
                                                {{ item.subject.type || '—' }}
                                            </div>
                                        </v-col>

                                        <v-col cols="12" sm="6" md="3">
                                            <div class="text-caption text-medium-emphasis">
                                                ЖУРНАЛ
                                            </div>

                                            <div class="text-body-small">
                                                {{ item.log_name || 'default' }}
                                            </div>
                                        </v-col>
                                    </v-row>

                                    <v-divider class="my-4" />

                                    <div class="d-flex align-center ga-2 mb-4">
                                        <v-icon
                                            :icon="mdiSwapHorizontal"
                                            color="primary"
                                        />

                                        <div class="text-title-medium">
                                            Изменения атрибутов
                                        </div>

                                        <v-chip size="x-small" variant="tonal">
                                            {{ getAttributeChanges(item).length }}
                                        </v-chip>
                                    </div>

                                    <template v-if="getAttributeChanges(item).length">
                                        <div class="overflow-x-auto">
                                            <v-table density="comfortable">
                                                <thead>
                                                    <tr>
                                                        <th class="text-left">
                                                            Атрибут
                                                        </th>

                                                        <th class="text-left">
                                                            Старое значение
                                                        </th>

                                                        <th class="text-center">
                                                            <v-icon
                                                                :icon="mdiSwapHorizontal"
                                                                size="small"
                                                            />
                                                        </th>

                                                        <th class="text-left">
                                                            Новое значение
                                                        </th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <tr
                                                        v-for="change in getAttributeChanges(item)"
                                                        :key="change.key"
                                                    >
                                                        <td>
                                                            <span class="text-body-small font-weight-medium">
                                                                {{ change.key }}
                                                            </span>
                                                        </td>

                                                        <td>
                                                            <v-sheet
                                                                color="error"
                                                                variant="tonal"
                                                                class="pa-2 rounded"
                                                            >
                                                                <pre class="text-body-small text-error text-wrap">{{ change.hasOld ? formatValue(change.oldValue) : '—' }}</pre>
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
                                                                color="success"
                                                                variant="tonal"
                                                                class="pa-2 rounded"
                                                            >
                                                                <pre class="text-body-small text-success text-wrap">{{ change.hasNew ? formatValue(change.newValue) : '—' }}</pre>
                                                            </v-sheet>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </v-table>
                                        </div>
                                    </template>

                                    <v-alert
                                        v-else
                                        type="info"
                                        variant="tonal"
                                        density="comfortable"
                                    >
                                        Для этого события нет записанных изменений атрибутов.
                                    </v-alert>

                                    <v-divider class="my-4" />

                                    <div class="d-flex flex-wrap align-center justify-space-between ga-2 mb-3">
                                        <div class="d-flex align-center ga-2">
                                            <v-icon :icon="mdiCodeJson" />

                                            <div class="text-title-small">
                                                Исходные данные
                                            </div>
                                        </div>

                                        <v-btn
                                            size="small"
                                            variant="text"
                                            :prepend-icon="mdiContentCopy"
                                            @click="copyJson(item.properties)"
                                        >
                                            Копировать JSON
                                        </v-btn>
                                    </div>

                                    <v-sheet
                                        rounded="lg"
                                        border
                                        color="surface"
                                        class="pa-3 pa-sm-4"
                                    >
                                        <pre class="text-body-small overflow-x-auto">{{ formatJson(item.properties) }}</pre>
                                    </v-sheet>
                                </v-card-text>
                            </v-card>
                        </td>
                    </tr>
                </template>

                <template #no-data>
                    <v-empty-state
                        title="Записи не найдены"
                        text="Нет событий, соответствующих выбранным фильтрам."
                        :icon="mdiClipboardTextOutline"
                    >
                        <template #actions>
                            <v-btn
                                v-if="hasFilters"
                                variant="tonal"
                                color="primary"
                                @click="clearFilters"
                            >
                                Сбросить фильтры
                            </v-btn>
                        </template>
                    </v-empty-state>
                </template>
            </v-data-table>

            <v-divider />

            <v-card-text class="d-flex flex-wrap align-center justify-space-between ga-4 pa-4">
                <div class="text-body-small text-medium-emphasis">
                    Показано
                    <span class="font-weight-medium text-high-emphasis">
                        {{ items.from ?? 0 }}–{{ items.to ?? 0 }}
                    </span>
                    из
                    <span class="font-weight-medium text-high-emphasis">
                        {{ items.total }}
                    </span>
                </div>

                <div class="d-flex flex-wrap align-center ga-3">
                    <v-select
                        v-model="perPage"
                        :items="[10, 20, 50, 100]"
                        label="На странице"
                        density="compact"
                        variant="outlined"
                        hide-details
                        style="width: 130px"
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