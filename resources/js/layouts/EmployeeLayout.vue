<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import { useDisplay } from 'vuetify'
import FileViewModal from '@/components/Modals/FileViewModal.vue'
import BaseLayout from './BaseLayout.vue'
import ProductionBadge from '@/components/ProductionBadge.vue'
import {
    mdiPaw,
    mdiAccountGroup,
    mdiFileChartOutline,
    mdiOfficeBuilding,
    mdiCog,
    mdiLogout,
    mdiClipboardText,
    mdiFileSign,
    mdiMenu,
    mdiClipboardList,
    mdiDevices,
    mdiChevronDown,
    mdiMenuOpen,
    mdiKeyOutline,
    mdiAccount
} from '@mdi/js'
import ThemeSwitcher from './ThemeSwitcher.vue'
import ServerTime from './ServerTime.vue'

const page = usePage<any>()

const { width, xs, mdAndUp } = useDisplay()

const mobile = computed(() => width.value < 1280)

const navigation = computed(
    () => page.props?.auth?.navigation
)

const user = computed(
    () => page.props?.auth?.user ?? null
)

const employeeName = computed(
    () => [user.value?.surname, user.value?.name]
        .filter(Boolean)
        .join(' ')
)

const activeItem = ref<string[]>([page.url ?? ''])
const opened = ref<string[]>([])

const drawer = ref(false)
const rail = ref(true)

watch(
    mobile,
    (isMobile) => {
        drawer.value = !isMobile
    },
    { immediate: true }
)

const visit = (url: string) => {
    if (mobile.value) {
        drawer.value = false
    }

    router.visit(url, {
        preserveScroll: true,
        preserveState: true,
    })
}

const menuProps = {
    foreignNationals: {
        icon: mdiAccountGroup,
    },
    exams: {
        icon: mdiClipboardText,
    },
    myExams: {
        icon: mdiFileSign,
    },
    reports: {
        icon: mdiFileChartOutline,
    },
    center: {
        icon: mdiOfficeBuilding,
    },
    admin: {
        icon: mdiCog,
    },
    examTypes: {
        icon: mdiClipboardList,
    }
}

const profileProps = {
    twoFactorAuth: {
        icon: mdiKeyOutline,
    },
    otherDevices: {
        icon: mdiDevices,
    },
    logout: {
        icon: mdiLogout,
    }
}

type MenuKey = keyof typeof menuProps
type ProfileKey = keyof typeof profileProps
</script>


<template>
    <BaseLayout>

        <v-app-bar
            :density="xs ? 'compact' : 'comfortable'"
            :height="xs ? 56 : 64"
            flat
            class="border-b px-2 px-sm-4"
        >
            <v-app-bar-nav-icon
                v-if="mobile"
                :icon="drawer ? mdiMenuOpen : mdiMenu"
                aria-label="Открыть меню"
                @click="drawer = !drawer"
            />

            <v-btn
                v-else
                icon
                size="small"
                variant="text"
                :title="rail ? 'Закрепить меню' : 'Открепить меню'"
                :aria-label="rail ? 'Закрепить меню' : 'Открепить меню'"
                @click="rail = !rail"
            >
                <v-icon :icon="rail ? mdiMenu : mdiMenuOpen" />
            </v-btn>

            <div class="d-flex align-center ga-2 ml-2 flex-shrink-0">
                <v-icon
                    :icon="mdiPaw"
                    size="22"
                    color="medium-emphasis"
                />

                <span class="text-title-medium font-weight-medium text-high-emphasis">
                    Тигр
                </span>
            </div>

            <v-spacer />

            <ServerTime
                v-if="mdAndUp"
                :time-sync-endpoint="page.props.timeSyncEndpoint"
                class="mr-2"
            />

            <ThemeSwitcher />

            <v-menu
                location="bottom end"
                :offset="8"
            >
                <template #activator="{ props }">
                    <v-btn
                        v-bind="props"
                        variant="text"
                        class="text-none ml-1 px-2"
                        :aria-label="`Профиль: ${employeeName}`"
                        :title="employeeName"
                    >
                        <v-avatar
                            color="primary"
                            variant="tonal"
                            size="32"
                            class="mr-2"
                        >
                            <v-icon
                                v-if="xs"
                                :icon="mdiAccount"
                                size="20"
                            />
                            <span v-else class="text-caption font-weight-medium">
                                {{ employeeName
                                    .split(' ')
                                    .slice(0, 2)
                                    .map(part => part.charAt(0))
                                    .join('')
                                }}
                            </span>
                        </v-avatar>

                        <span
                            v-if="!xs"
                            class="text-body-2 font-weight-medium text-truncate"
                            style="max-width: 160px"
                        >
                            {{ employeeName }}
                        </span>

                        <v-icon
                            :icon="mdiChevronDown"
                            size="small"
                            class="ml-1"
                        />
                    </v-btn>
                </template>

                <v-card min-width="220" max-width="280">
                    <v-list density="compact">
                        <template
                            v-for="(item, key) in navigation.profile"
                            :key="key"
                        >
                            <v-divider v-if="key === 'logout'" />

                            <v-list-item
                                :prepend-icon="profileProps[key as ProfileKey]?.icon"
                                :title="item.label"
                                @click="router.visit(item.url, {
                                    method: item.method
                                })"
                            />
                        </template>
                    </v-list>
                </v-card>
            </v-menu>
        </v-app-bar>


        <v-navigation-drawer
            v-model="drawer"
            :permanent="!mobile"
            :temporary="mobile"
            :rail="!mobile && rail"
            :expand-on-hover="!mobile && rail"
            :scrim="mobile"
            :width="280"
        >
            <div class="d-flex flex-column h-100">

                <v-list
                    v-model:selected="activeItem"
                    v-model:opened="opened"
                    density="compact"
                    nav
                    class="px-2 pt-3"
                >
                    <template
                        v-for="(item, key, index) in navigation.menu"
                        :key="key"
                    >
                        <v-list-group
                            v-if="item.submenu"
                            :value="String(index)"
                        >
                            <template #activator="{ props }">
                                <v-list-item
                                    v-bind="props"
                                    :title="item.label"
                                    :prepend-icon="menuProps[key as MenuKey]?.icon"
                                    color="primary"
                                    class="mb-1 rounded-lg"
                                />
                            </template>

                            <v-list-item
                                v-for="subItem in item.submenu"
                                :key="subItem.url"
                                :value="subItem.url"
                                :title="subItem.label"
                                color="primary"
                                class="mb-1 rounded-lg"
                                @click.stop="visit(subItem.url)"
                            />
                        </v-list-group>

                        <v-list-item
                            v-else
                            :value="item.url"
                            :title="item.label"
                            :prepend-icon="menuProps[key as MenuKey]?.icon"
                            color="primary"
                            class="mb-1 rounded-lg"
                            @click="visit(item.url)"
                        />
                    </template>
                </v-list>
            </div>
        </v-navigation-drawer>

        <ProductionBadge
            v-if="page.props.warningIsProduction"
        />

        <slot />
    </BaseLayout>

    <FileViewModal />
</template>