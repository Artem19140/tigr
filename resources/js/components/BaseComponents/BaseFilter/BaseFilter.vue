<script setup lang="ts">
import { computed, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { mdiFilterVariant, mdiClose, mdiMagnify } from '@mdi/js'

const props = defineProps<{
    form: any,
    url: string,
    filters: any
}>()

const isOpen = ref<boolean>(false)
const loading = defineModel<boolean>({default:false})
    
const filledCount = computed(() => {
    if(!props.filters) return 0
    return Object.values(props.filters).some(value => value !== null)
})

const find = () => {
    loading.value = true
    props.form.transform((data:any) => cleanFilters(data))
        .get(props.url, {
            preserveState: true,
            preserveScroll: true,
            replace: false,
            onFinish:() => {
                loading.value = false,
                isOpen.value = false
            }
        })
}

const clean = () => {
    props.form.reset()
    isOpen.value = false
    router.visit(props.url,  {
        onFinish:() => {
            loading.value = false
        }
    })
}

function cleanFilters(data: Record<string, any>) {
    return Object.fromEntries(
        Object.entries(data).map(([key, value]) => {
            if (
                value === '' ||
                value === null ||
                value === false ||
                (typeof value === 'number' && isNaN(value))
            ) {
                return [key, undefined]
            }
            return [key, value]
        })
    )
}
</script>

<template>
    <v-menu
        v-model="isOpen"
        width="400"
        :close-on-content-click="false"
        location="bottom start"
        offset="8"
    >
        <template #activator="{ props }">
            <v-btn
                v-bind="props"
                icon
                variant="text"
                size="small"
            >
                <v-badge
                    color="error"
                    :model-value="filledCount"
                    dot
                >
                    <v-icon :icon="mdiFilterVariant" />
                </v-badge>
            </v-btn>
        </template>

        <v-card>
            <div class="d-flex align-center justify-space-between px-5 py-4">
                <div class="text-title-medium text-high-emphasis">
                    Фильтры
                </div>

                <v-btn
                    :icon="mdiClose"
                    variant="text"
                    size="small"
                    density="comfortable"
                    color="medium-emphasis"
                    @click="isOpen = false"
                />
            </div>

            <v-divider />

            <div
                class="overflow-y-auto px-5 py-4"
                style="max-height: 65vh;"
            >
                <div class="d-flex flex-column ga-4">
                    <slot />
                </div>
            </div>

            <v-divider />

            <div class="d-flex align-center justify-end ga-2 px-5 py-3">
                <v-btn
                    variant="text"
                    :disabled="form.processing"
                    @click="clean"
                >
                    Очистить
                </v-btn>

                <v-btn
                    :prepend-icon="mdiMagnify"
                    color="primary"
                    :disabled="form.processing"
                    :loading="form.processing"
                    @click="find"
                >
                    Найти
                </v-btn>
            </div>
        </v-card>
    </v-menu>
</template>