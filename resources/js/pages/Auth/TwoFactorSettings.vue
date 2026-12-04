<script setup lang="ts">
import { useConfirm } from '@/composables/useConfirm';
import { HttpUrl } from '@/interfaces/Interfaces';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import { Head, router, useHttp } from '@inertiajs/vue3';
import { mdiCheckCircleOutline, mdiShieldLockOutline, mdiShieldPlusOutline } from '@mdi/js';
import { ref } from 'vue';
import TwoFactorCodesCard from './Components/TwoFactorCodesCard.vue';

const props = defineProps<{
    enableTwoFactor: HttpUrl | null,
    recoveryCodes: HttpUrl | null,
    recoveryCodesRegenerate: HttpUrl | null,
    qr: HttpUrl | null,
    confirm: HttpUrl | null,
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
    <v-container>
        <div class="max-w-xl m-auto">
            <div class="mb-6">
                <div class="text-h5 font-weight-medium mb-2">
                    Безопасность аккаунта
                </div>

                <div class="text-body-2 text-medium-emphasis">
                    Управление двухфакторной аутентификацией и кодами восстановления.
                </div>
            </div>

            <v-card
                class="mb-5"
                v-if="! qrCode"
            >
                <v-card-text class="pa-5">
                    <div class="d-flex align-center justify-space-between ga-4">
                        <div class="d-flex align-center ga-3">
                            <v-avatar
                                color="primary"
                                variant="tonal"
                                rounded="lg"
                                size="44"
                            >
                                <v-icon :icon="mdiShieldLockOutline" />
                            </v-avatar>

                            <div>
                                <div class="text-subtitle-1 font-weight-medium">
                                    Двухфакторная аутентификация
                                </div>

                                <div class="text-body-2 text-medium-emphasis">
                                    Дополнительная защита при входе в аккаунт
                                </div>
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

                    <v-divider class="my-4" v-if="! twoFactorIsEnabled" />

                    <v-btn
                        color="primary"
                        variant="flat"
                        block
                        v-if="enableTwoFactor"
                        :loading="enableApi.processing"
                        @click="enable"
                    >
                        <v-icon
                            start
                            :icon="mdiShieldPlusOutline"
                        />
                        Подключить двухфакторную аутентификацию
                    </v-btn>
                </v-card-text>
            </v-card>

            <v-card v-if="qrCode">
                <v-card-title>
                    Настройка двухфакторной аутентификации
                </v-card-title>

                <v-card-text>
                    <div class="text-body-2 text-medium-emphasis mb-4">
                        Отсканируйте QR-код приложением Google Authenticator
                        или другим приложением для аутентификации и введите код из 6 цифр.
                    </div>

                    <div
                        class="d-flex justify-center pa-4"
                        v-html="qrCode"
                    />
                </v-card-text>

                <v-card-text>
                    <v-otp-input
                        v-model="confirmApi.code"
                        name="code"
                        
                    />

                    <div
                        class="text-center text-red-400 min-h-6"
                    >{{ confirmApi.errors.code }}</div>

                    <div class="text-center mt-4">
                    
                        <v-btn
                            color="primary"
                            @click="confirm"
                            text="Подтвердить"
                            class="w-full"
                            :loading="confirmApi.processing"
                            :disabled="confirmApi.processing || confirmApi.code.length < 6"
                        />
                        
                    </div>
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