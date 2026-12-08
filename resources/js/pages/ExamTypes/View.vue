
<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import EmployeeLayout from '@/layouts/EmployeeLayout.vue'
import {
    mdiChevronRight,
    mdiFileDocumentOutline,
    mdiFolderOutline,
} from '@mdi/js'

defineOptions({
    layout: [EmployeeLayout],
})

interface Task {
    id: number
    order: number
    postscriptum: string | null
    description: string | null
    showUrl: string
}

interface Subblock {
    id: number
    name: string
    minMark: number | null
    tasks: Task[]
}

interface Block {
    id: number
    name: string
    minMark: number
    subblocks: Subblock[]
    backUrl?: string
}

interface ExamType {
    id: number
    name: string
    blocks: Block[]
}

const props = defineProps<{
    type: {
        data: ExamType
    }
}>()
</script>

<template>
    <v-container class="py-6 py-sm-8">
        <div class="mx-auto" style="max-width: 56rem;">
            <header class="mb-6">
                <h1 class="text-headline-medium">
                    {{ props.type.data.name }}
                </h1>

                <p class="mt-1 text-body-small text-medium-emphasis">
                    Учебные блоки и задания
                </p>
            </header>

            <div class="d-flex flex-column ga-5">
                <v-card
                    v-for="block in props.type.data.blocks"
                    :key="block.id"
                >
                    <div class="d-flex align-start ga-4 pa-4 pa-sm-5">
                        <v-avatar
                            color="primary"
                            variant="tonal"
                            size="40"
                            rounded="lg"
                        >
                            <v-icon
                                :icon="mdiFolderOutline"
                                size="21"
                            />
                        </v-avatar>

                        <div class="flex-1-1-0" style="min-width: 0;">
                            <h2 class="text-title-medium">
                                {{ block.name }}
                            </h2>

                            <p class="mt-1 text-body-small text-medium-emphasis">
                                Минимальная оценка:
                                <span class="font-weight-medium">
                                    {{ block.minMark }} баллов
                                </span>
                            </p>
                        </div>
                    </div>

                    <v-divider />

                    <div class="pa-4 pa-sm-5">
                        <template v-if="block.subblocks.length">
                            <div class="d-flex flex-column ga-5">
                                <section
                                    v-for="subblock in block.subblocks"
                                    :key="subblock.id"
                                    class="position-relative pl-5"
                                >
                                    <div
                                        class="position-absolute"
                                        style="
                                            left: 0;
                                            top: 12px;
                                            bottom: 12px;
                                            width: 1px;
                                            background: rgba(var(--v-border-color), var(--v-border-opacity));
                                        "
                                    />

                                    <div
                                        class="position-absolute"
                                        style="
                                            left: 0;
                                            top: 28px;
                                            width: 12px;
                                            height: 1px;
                                            background: rgba(var(--v-border-color), var(--v-border-opacity));
                                        "
                                    />

                                    <div class="d-flex align-start ga-3">
                                        <v-avatar
                                            color="secondary"
                                            variant="tonal"
                                            size="32"
                                            rounded="lg"
                                        >
                                            <v-icon
                                                :icon="mdiFolderOutline"
                                                size="17"
                                            />
                                        </v-avatar>

                                        <div
                                            class="flex-1-1-0 py-1"
                                            style="min-width: 0;"
                                        >
                                            <h3 class="text-title-small">
                                                {{ subblock.name }}
                                            </h3>

                                            <p
                                                v-if="subblock.minMark !== null"
                                                class="mt-1 text-body-small text-medium-emphasis"
                                            >
                                                Минимальная оценка:
                                                {{ subblock.minMark }} баллов
                                            </p>
                                        </div>

                                        <v-chip
                                            size="small"
                                            color="secondary"
                                            variant="tonal"
                                        >
                                            {{ subblock.tasks.length }}
                                        </v-chip>
                                    </div>

                                    <div
                                        v-if="subblock.tasks.length"
                                        class="ml-4 mt-3"
                                    >
                                        <div class="d-flex flex-column">
                                            <Link
                                                v-for="task in subblock.tasks"
                                                :key="task.id"
                                                :href="task.showUrl"
                                                class="d-flex align-center ga-3 rounded-lg px-3 py-3 text-decoration-none"
                                                style="color: inherit;"
                                            >
                                                <v-icon
                                                    :icon="mdiFileDocumentOutline"
                                                    size="18"
                                                    color="medium-emphasis"
                                                    class="flex-shrink-0"
                                                />

                                                <div
                                                    class="flex-1-1-0"
                                                    style="min-width: 0;"
                                                >
                                                    <p class="text-body-medium font-weight-medium">
                                                        Задание {{ task.order }}
                                                    </p>

                                                    <p
                                                        v-if="task.description || task.postscriptum"
                                                        class="mt-1 text-body-small text-medium-emphasis"
                                                        style="
                                                            display: -webkit-box;
                                                            -webkit-line-clamp: 2;
                                                            -webkit-box-orient: vertical;
                                                            overflow: hidden;
                                                        "
                                                    >
                                                        {{ task.description || task.postscriptum }}
                                                    </p>
                                                </div>

                                                <v-icon
                                                    :icon="mdiChevronRight"
                                                    size="18"
                                                    color="medium-emphasis"
                                                    class="flex-shrink-0"
                                                />
                                            </Link>
                                        </div>
                                    </div>

                                    <p
                                        v-else
                                        class="ml-4 mt-3 py-2 pl-4 text-body-small text-medium-emphasis"
                                    >
                                        Заданий пока нет
                                    </p>
                                </section>
                            </div>
                        </template>

                        <p
                            v-else
                            class="py-3 text-center text-body-small text-medium-emphasis"
                        >
                            В этом блоке пока нет подблоков
                        </p>
                    </div>
                </v-card>
            </div>

            <v-card
                v-if="!props.type.data.blocks.length"
                variant="outlined"
                class="mt-5"
            >
                <v-card-text class="pa-6 text-center">
                    <v-icon
                        :icon="mdiFolderOutline"
                        size="32"
                        color="medium-emphasis"
                    />

                    <p class="mt-3 text-body-medium font-weight-medium">
                        Блоков пока нет
                    </p>

                    <p class="mt-1 text-body-small text-medium-emphasis">
                        Учебные материалы появятся здесь позже
                    </p>
                </v-card-text>
            </v-card>
        </div>
    </v-container>
</template>