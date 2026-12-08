<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { mdiPageFirst, mdiChevronLeft, mdiChevronRight } from '@mdi/js'

const props = defineProps<{
  meta:{
    current_page:number,
    from:number,
    per_page:number,
    to:number
  },
  links:{
    first:string,
    last:string | null,
    prev:string | null,
    next:string
  },
  loading:boolean
}>()

const loading = defineModel<boolean>({default:false})

const visit = (url:string | null) => {
  if(!url) return
  loading.value = true
  router.visit(url,{
    preserveScroll:true,
    preserveState:true,
    replace:true,
    onFinish:() => {
        loading.value = false
    }
  })
}
</script>


<template>
    <div class="d-flex align-center justify-space-between flex-wrap ga-3 px-4 py-2">
        <div class="d-flex align-center ga-1">
            <v-btn
                variant="text"
                icon
                size="small"
                :disabled="!links.first || loading"
                aria-label="Первая страница"
                @click="visit(links.first)"
            >
                <v-icon
                    :icon="mdiPageFirst"
                    size="20"
                />
            </v-btn>

            <v-btn
                variant="text"
                icon
                size="small"
                :disabled="!links.prev || loading"
                aria-label="Предыдущая страница"
                @click="visit(links.prev)"
            >
                <v-icon
                    :icon="mdiChevronLeft"
                    size="20"
                />
            </v-btn>

            <v-chip
                color="primary"
                variant="tonal"
                size="default"
                class="font-weight-medium"
            >
                {{ meta.current_page }}
            </v-chip>

            <v-btn
                variant="text"
                icon
                size="small"
                :disabled="!links.next || loading"
                aria-label="Следующая страница"
                @click="visit(links.next)"
            >
                <v-icon
                    :icon="mdiChevronRight"
                    size="20"
                />
            </v-btn>
        </div>

        <div class="d-flex align-center flex-wrap ga-3 text-body-small text-medium-emphasis">
            <v-chip
                variant="tonal"
                size="small"
                color="secondary"
            >
                {{ meta.from }} – {{ meta.to }}
            </v-chip>

            <div>
                Записей на странице:
                <span class="font-weight-medium text-high-emphasis">
                    {{ meta.per_page }}
                </span>
            </div>
        </div>
    </div>
</template>