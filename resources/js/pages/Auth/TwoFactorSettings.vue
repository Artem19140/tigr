<script setup lang="ts">
import { useConfirm } from '@/composables/useConfirm';
import { Endpoint } from '@/interfaces/Interfaces';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import { Head, router, useHttp } from '@inertiajs/vue3';
import { mdiCheckCircleOutline, mdiShieldCheckOutline, mdiShieldLockOutline, mdiShieldPlusOutline } from '@mdi/js';
import { ref } from 'vue';
import TwoFactorCodesCard from './Components/TwoFactorCodesCard.vue';

const props = defineProps<{
    enableTwoFactor: Endpoint | null,
    recoveryCodes: Endpoint | null,
    recoveryCodesRegenerate: Endpoint | null,
    qr: Endpoint | null,
    confirm: Endpoint | null,
    twoFactorIsEnabled: boolean
}>()

defineOptions({
  layout: [EmployeeLayout]
})

const enableApi = useHttp()

const qrApi = useHttp<{}, {svg: string, url: string}>()

const qrCode = ref<string | null>(null)

const enable = async () => {
    const ok = await useConfirm().confirmOpen('Подключить?')
    if(! ok) return

    if(!props.enableTwoFactor) return
    
    enableApi.submit(
        props.enableTwoFactor.method,
        props.enableTwoFactor.url,{
            onSuccess(response, httpResponse) {
                getQr()
            },
        }
    )
}

const getQr = () => {
    if(! props.qr) return

    qrApi.submit(props.qr?.method,props.qr?.url, {
        onSuccess(response, httpResponse) {
           qrCode.value = response.svg 
        },
    })
}

const confirmApi = useHttp({
    code: ''
})

const confirm = () => {
    if(! props.confirm) return 
    confirmApi.submit(props.confirm.method, props.confirm.url, {
        onSuccess(response, httpResponse) {
            qrCode.value = null
            router.reload()
        },
    })
}
</script>

<template>
    <Head title="Двухфакторная аутентификация" />

    <v-container class="py-6">
        <div class="mx-auto" style="max-width: 36rem;">
            <header class="mb-6">
                <h1 class="text-headline-medium text-high-emphasis">
                    Безопасность аккаунта
                </h1>

                <p class="text-body-medium text-medium-emphasis mt-2">
                    Управление двухфакторной аутентификацией и кодами восстановления.
                </p>
            </header>

            <v-card
                v-if="!qrCode"
                class="mb-5"
            >
                <v-card-text class="pa-5">
                    <div class="d-flex align-center ga-3">
                        <v-avatar
                            color="primary"
                            variant="tonal"
                            rounded="lg"
                            size="48"
                        >
                            <v-icon :icon="mdiShieldLockOutline" size="26" />
                        </v-avatar>

                        <div class="flex-grow-1" style="min-width: 0;">
                            <div class="text-title-medium text-high-emphasis">
                                Двухфакторная аутентификация
                            </div>

                            <div class="text-body-small text-medium-emphasis mt-1">
                                Дополнительная защита при входе в аккаунт
                            </div>
                        </div>

                        <v-chip
                            v-if="twoFactorIsEnabled"
                            color="success"
                            variant="tonal"
                            size="small"
                        >
                            <v-icon
                                start
                                :icon="mdiCheckCircleOutline"
                            />
                            Активна
                        </v-chip>

                        <v-chip
                            v-else
                            color="warning"
                            variant="tonal"
                            size="small"
                        >
                            Не активна
                        </v-chip>
                    </div>

                    <template v-if="enableTwoFactor">
                        <v-divider class="my-4" />

                        <v-btn
                            color="primary"
                            variant="flat"
                            block
                            size="large"
                            :loading="enableApi.processing"
                            @click="enable"
                        >
                            <v-icon
                                start
                                :icon="mdiShieldPlusOutline"
                            />
                            Подключить двухфакторную аутентификацию
                        </v-btn>
                    </template>
                </v-card-text>
            </v-card>

            <v-card v-if="qrCode" class="mb-5">
                <v-card-text class="pa-5">
                    <div class="d-flex align-center ga-3 mb-5">
                        <v-avatar
                            color="primary"
                            variant="tonal"
                            size="44"
                        >
                            <v-icon :icon="mdiShieldPlusOutline" />
                        </v-avatar>

                        <div>
                            <div class="text-title-medium text-high-emphasis">
                                Настройка двухфакторной аутентификации
                            </div>
                            <div class="text-body-small text-medium-emphasis mt-1">
                                Последний шаг — подтверждение подключения
                            </div>
                        </div>
                    </div>

                    <v-alert
                        type="info"
                        variant="tonal"
                        density="comfortable"
                        class="mb-5"
                    >
                        Отсканируйте QR-код приложением Google Authenticator
                        или другим приложением для аутентификации.
                    </v-alert>

                    <v-sheet
                        color="surface"
                        border
                        rounded="lg"
                        class="d-flex justify-center pa-4 mb-5"
                    >
                        <div
                            class="d-flex justify-center"
                            v-html="qrCode"
                        />
                    </v-sheet>

                    <div class="text-title-small text-high-emphasis mb-1">
                        Подтверждение подключения
                    </div>

                    <p class="text-body-small text-medium-emphasis mb-4">
                        Введите шестизначный код из приложения, чтобы завершить настройку.
                    </p>

                    <v-otp-input
                        v-model="confirmApi.code"
                        name="code"
                        :disabled="confirmApi.processing"
                        :error="!!confirmApi.errors.code"
                    />

                    <v-alert
                        v-if="confirmApi.errors.code"
                        type="error"
                        variant="tonal"
                        density="comfortable"
                        class="mt-3"
                    >
                        {{ confirmApi.errors.code }}
                    </v-alert>

                    <v-btn
                        color="primary"
                        block
                        size="large"
                        class="mt-5"
                        :loading="confirmApi.processing"
                        :disabled="confirmApi.processing || confirmApi.code.length < 6"
                        @click="confirm"
                    >
                        <v-icon
                            start
                            :icon="mdiShieldCheckOutline"
                        />
                        Подтвердить и включить
                    </v-btn>
                </v-card-text>
            </v-card>

            <TwoFactorCodesCard
                :recovery-codes="recoveryCodes"
                :recovery-codes-regenerate="recoveryCodesRegenerate"
                :two-factor-is-enabled="twoFactorIsEnabled"
            />
        </div>
    </v-container>
</template>