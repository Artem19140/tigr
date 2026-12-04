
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
            class="border-b border-gray-200 bg-background pr-4"
        >
            <v-app-bar-nav-icon
                v-if="mobile"
                :icon="drawer ? mdiMenuOpen : mdiMenu"
                aria-label="Открыть меню"
                @click="drawer = !drawer"
            />
            
            <div class="d-flex align-center justify-end pa-2">
                <v-app-bar-nav-icon
                    v-if="!mobile"
                    icon
                    size="small"
                    variant="text"
                    :title="rail ? 'Закрепить меню' : 'Открепить меню'"
                    @click="rail = !rail"
                >
                    <v-icon
                        :icon="rail ? mdiMenu : mdiMenuOpen"
                    />
                </v-app-bar-nav-icon>
            </div>

            <div class="flex items-center gap-2 font-semibold text-base">
                <v-icon :icon="mdiPaw" size="22" color="grey" />
                <span>Тигр</span>
            </div>

            <v-spacer />

            <v-menu location="bottom end">
                <template #activator="{ props }">
                    <v-btn
                        v-bind="props"
                        variant="text"
                        class="normal-case"
                        :append-icon="mdiChevronDown"
                    >
                        {{ employeeName }}
                    </v-btn>
                </template>
                <v-card>
                    <v-list  min-width="180">
                        <template
                            v-for="(item, key, index) in navigation.profile"
                            :key="key"
                            
                        >
                            <v-divider v-if="key==='logout'" />

                            <v-list-item
                                :prepend-icon="profileProps[key as ProfileKey]?.icon"
                                @click="router.visit(item.url, {method:item.method})"
                                :title="item.label"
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
            <div class="flex h-full flex-col">
                
                <div class="px-3">
                    <div class="border-t border-gray-200" />
                </div>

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
                                    :prepend-icon="
                                        menuProps[key as MenuKey]?.icon
                                    "
                                    class="mb-1 rounded-lg"
                                    color="primary"
                                />
                            </template>

                            <v-list-item
                                v-for="subItem in item.submenu"
                                :key="subItem.url"
                                :value="subItem.url"
                                :title="subItem.label"
                                class="mb-1 rounded-lg"
                                color="primary"
                                @click.stop="visit(subItem.url)"
                            />
                        </v-list-group>

                        <v-list-item
                            v-else
                            :value="item.url"
                            :title="item.label"
                            :prepend-icon="
                                menuProps[key as MenuKey]?.icon
                            "
                            class="mb-1 rounded-lg"
                            color="primary"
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