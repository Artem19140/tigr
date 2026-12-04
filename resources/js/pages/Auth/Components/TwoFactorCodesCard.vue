<script setup lang="ts">
import { useConfirm } from '@/composables/useConfirm';
import { HttpUrl } from '@/interfaces/Interfaces';
import { useHttp } from '@inertiajs/vue3';
import { mdiContentCopy, mdiEyeOutline, mdiInformationOutline, mdiKeyboardOffOutline, mdiKeyChainVariant, mdiRefresh } from '@mdi/js';
import { ref } from 'vue';

const props = defineProps<{
    recoveryCodes: HttpUrl | null,
    recoveryCodesRegenerate: HttpUrl | null,
    twoFactorIsEnabled: boolean
}>()

const recoveryCodesApi = useHttp<{}, Array<string>>()

const recoveryCodesList = ref<Array<string | undefined>>([])

const getCodes = () => {
    if(! props.recoveryCodes) return 

    recoveryCodesApi.submit(props.recoveryCodes.method, props.recoveryCodes.url, {
        onSuccess(response, httpResponse) {
            recoveryCodesList.value = response
        },
    })
}

const recoveryCodesRegenerateApi = useHttp<Array<string | undefined>>()

const regenerateRecoveryCodes = async () => {
    const ok = await useConfirm().confirmOpen('Перевыпустить? Старые кода перестанут действовать')
    if(! ok) return
    
    if(! props.recoveryCodesRegenerate) return 

    recoveryCodesApi.submit(props.recoveryCodesRegenerate.method, props.recoveryCodesRegenerate.url, {
        onSuccess(response, httpResponse) {
            getCodes()
        },
    })
}

const isCopied = ref(false)

const copyRecoveryCodes = async () => {
    await navigator.clipboard.writeText(
        recoveryCodesList.value.join('\n')
    )

    isCopied.value = true
    setTimeout(() => isCopied.value = false, 3000)
}
</script>

<template>
    <v-card v-if="twoFactorIsEnabled" >
        <v-card-text class="pa-5">
            <div class="d-flex align-center ga-3 mb-3">
                <v-avatar
                    color="secondary"
                    variant="tonal"
                    rounded="lg"
                    size="44"
                >
                    <v-icon :icon="mdiKeyChainVariant" />
                </v-avatar>

                <div>
                    <div class="text-subtitle-1 font-weight-medium">
                        Коды восстановления
                    </div>

                    <div class="text-body-2 text-medium-emphasis">
                        Для доступа к аккаунту при потере второго фактора
                    </div>
                </div>
            </div>

            <v-alert
                variant="tonal"
                color="info"
                density="compact"
                :icon="mdiInformationOutline"
                class="mb-4"
            >
                Храните коды в безопасном месте. Каждый код можно
                использовать только один раз.
            </v-alert>

            <div v-if="recoveryCodesList.length">
                <div class="d-flex align-center justify-space-between mb-3">
                    <div class="text-body-2 text-medium-emphasis">
                        Доступные коды
                    </div>

                    <div class="text-end">
                        <v-btn
                            variant="text"
                            size="small"
                            color="primary"
                            :prepend-icon="mdiContentCopy"
                            @click="copyRecoveryCodes"
                        >
                            Копировать все
                        </v-btn>

                        <div class="text-success text-caption" style="min-height: 18px">
                            {{ isCopied ? 'Скопировано' : '\u00A0' }}
                        </div>
                    </div>
                </div>

                <div class="d-grid"
                    style="grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px"
                >
                    <div
                        v-for="(code, index) in recoveryCodesList"
                        :key="code"
                        class="d-flex align-center ga-2"
                    >
                        <span class="text-caption text-medium-emphasis">
                            {{ index + 1 }}.
                        </span>

                        <span class="text-body-2 font-weight-medium font-monospace">
                            {{ code }}
                        </span>
                    </div>
                </div>
            </div>

            <div
                v-else
                class="text-center py-5"
            >
                <v-icon
                    :icon="mdiKeyboardOffOutline"
                    size="32"
                    color="medium-emphasis"
                    class="mb-2"
                />

                <div class="text-body-2 text-medium-emphasis">
                    Коды восстановления ещё не загружены
                </div>
            </div>

            <v-divider class="my-4" />

            <div class="d-flex flex-wrap ga-2">
                <v-btn
                    v-if="recoveryCodes"
                    variant="outlined"
                    color="primary"
                    :loading="recoveryCodesApi.processing"
                    @click="getCodes"
                >
                    <v-icon start :icon="mdiEyeOutline" />
                    {{ recoveryCodesList.length ? 'Обновить список' : 'Показать коды' }}
                </v-btn>

                <v-btn
                    v-if="recoveryCodesRegenerate"
                    variant="text"
                    color="error"
                    :loading="recoveryCodesRegenerateApi.processing"
                    @click="regenerateRecoveryCodes"
                >
                    <v-icon start :icon="mdiRefresh" />
                    Перевыпустить коды
                </v-btn>
            </div>
        </v-card-text>
    </v-card>
</template>