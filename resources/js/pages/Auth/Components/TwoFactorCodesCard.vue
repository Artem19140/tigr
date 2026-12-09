<script setup lang="ts">
import { useConfirm } from '@/composables/useConfirm';
import { Endpoint } from '@/interfaces/Interfaces';
import { useHttp } from '@inertiajs/vue3';
import { mdiContentCopy, mdiEyeOutline, mdiInformationOutline, mdiKeyboardOffOutline, mdiKeyChainVariant, mdiRefresh } from '@mdi/js';
import { ref } from 'vue';

const props = defineProps<{
    recoveryCodes: Endpoint | null,
    recoveryCodesRegenerate: Endpoint | null,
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
    <v-card v-if="twoFactorIsEnabled">
        <v-card-text class="pa-5">
            <div class="d-flex align-center ga-3 mb-4">
                <v-avatar
                    color="secondary"
                    variant="tonal"
                    rounded="lg"
                    size="44"
                >
                    <v-icon :icon="mdiKeyChainVariant" />
                </v-avatar>

                <div class="flex-grow-1" style="min-width: 0;">
                    <div class="text-title-medium text-high-emphasis">
                        Коды восстановления
                    </div>

                    <div class="text-body-small text-medium-emphasis mt-1">
                        Для доступа к аккаунту при потере второго фактора
                    </div>
                </div>
            </div>

            <v-alert
                variant="tonal"
                type="info"
                density="comfortable"
                :icon="mdiInformationOutline"
                class="mb-4"
            >
                Храните коды в безопасном месте. Каждый код можно использовать только один раз.
            </v-alert>

            <template v-if="recoveryCodesList.length">
                <div class="d-flex align-center justify-space-between flex-wrap ga-2 mb-3">
                    <div>
                        <div class="text-body-medium font-weight-medium text-high-emphasis">
                            Доступные коды
                        </div>
                        <div class="text-body-small text-medium-emphasis">
                            {{ recoveryCodesList.length }} шт.
                        </div>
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

                        <div class="text-success text-caption" style="min-height: 18px;">
                            {{ isCopied ? 'Скопировано' : '\u00A0' }}
                        </div>
                    </div>
                </div>

                <v-sheet
                    color="surface-variant"
                    rounded="lg"
                    class="pa-3"
                >
                    <v-row density="compact">
                        <v-col
                            v-for="(code, index) in recoveryCodesList"
                            :key="code"
                            cols="12"
                            sm="6"
                        >
                            <div class="d-flex align-center ga-2 py-1">
                                <span class="text-body-small text-medium-emphasis" style="min-width: 20px;">
                                    {{ index + 1 }}.
                                </span>

                                <span class="text-body-medium font-weight-medium font-monospace text-high-emphasis">
                                    {{ code }}
                                </span>
                            </div>
                        </v-col>
                    </v-row>
                </v-sheet>
            </template>

            <div
                v-else
                class="d-flex flex-column align-center text-center py-6"
            >
                <v-avatar
                    color="secondary"
                    variant="tonal"
                    size="48"
                    class="mb-3"
                >
                    <v-icon
                        :icon="mdiKeyboardOffOutline"
                        size="24"
                    />
                </v-avatar>

                <div class="text-body-medium font-weight-medium text-high-emphasis">
                    Коды не отображаются
                </div>

                <div class="text-body-small text-medium-emphasis mt-1">
                    Загрузите коды, чтобы просмотреть и сохранить их.
                </div>
            </div>

            <v-divider class="my-4" />

            <div class="d-flex flex-column flex-sm-row flex-wrap ga-2">
                <v-btn
                    v-if="recoveryCodes"
                    color="primary"
                    variant="tonal"
                    :loading="recoveryCodesApi.processing"
                    :disabled="recoveryCodesRegenerateApi.processing"
                    @click="getCodes"
                >
                    <v-icon start :icon="mdiEyeOutline" />
                    {{ recoveryCodesList.length ? 'Обновить список' : 'Показать коды' }}
                </v-btn>

                <v-spacer class="d-none d-sm-flex" />

                <v-btn
                    v-if="recoveryCodesRegenerate"
                    color="error"
                    variant="text"
                    :loading="recoveryCodesRegenerateApi.processing"
                    :disabled="recoveryCodesApi.processing"
                    @click="regenerateRecoveryCodes"
                >
                    <v-icon start :icon="mdiRefresh" />
                    Перевыпустить коды
                </v-btn>
            </div>
        </v-card-text>
    </v-card>
</template>