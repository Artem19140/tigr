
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
} from '@mdi/js'
import ThemeSwitcher from './ThemeSwitcher.vue'


const page = usePage<any>()
const { mobile } = useDisplay()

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

const drawer = ref(false)
const rail = ref(true)

const activeItem = ref<string[]>([page.url ?? ''])
const opened = ref<string[]>([])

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
            density="compact"
            flat
            class="border-b pr-4"
        >
            <v-app-bar-nav-icon
                v-if="mobile"
                :icon="drawer ? mdiMenuOpen : mdiMenu"
                aria-label="Открыть меню"
                @click="drawer = !drawer"
            />

            <v-app-bar-nav-icon
                v-if="!mobile"
                size="small"
                variant="text"
                :title="rail ? 'Закрепить меню' : 'Открепить меню'"
                @click="rail = !rail"
            >
                <v-icon :icon="rail ? mdiMenu : mdiMenuOpen" />
            </v-app-bar-nav-icon>

            <div class="d-flex align-center ga-2 ml-2">
                <v-icon
                    :icon="mdiPaw"
                    size="22"
                    color="medium-emphasis"
                />

                <span class="text-title-medium text-high-emphasis">
                    Тигр
                </span>
            </div>

            <v-spacer />

            <ThemeSwitcher />
            
            <v-menu location="bottom end">
                <template #activator="{ props }">
                    <v-btn
                        v-bind="props"
                        variant="text"
                        class="text-none"
                        :append-icon="mdiChevronDown"
                    >
                        {{ employeeName }}
                    </v-btn>
                </template>

                <v-card>
                    <v-list min-width="200" density="compact">
                        <template
                            v-for="(item, key) in navigation.profile"
                            :key="key"
                        >
                            <v-divider v-if="key === 'logout'" />

                            <v-list-item
                                :prepend-icon="profileProps[key as ProfileKey]?.icon"
                                :title="item.label"
                                @click="router.visit(item.url, { method: item.method })"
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