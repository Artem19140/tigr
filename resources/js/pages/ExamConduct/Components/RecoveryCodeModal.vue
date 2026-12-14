<script setup lang="ts">
import { ForeignNationalEnrollment } from '@/interfaces/ForeignNational';
import {  useHttp } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import { 
    mdiCheckCircleOutline, 
    mdiInformationOutline, 
    mdiLockReset, 
    mdiShieldCheckOutline 
} from '@mdi/js';

const props = defineProps<{
    url: string,
    foreignNational: ForeignNationalEnrollment
}>()

const isOpen = defineModel<boolean>({default:false})

const recoveryCode = ref<string | null>(null)

const generationUrl = ref<string | null>(null)
const generateRecoveryCodeHttp = useHttp<{reason: null},RecoveryCode>({
    reason: null
})

const generate = () => {
    if(! generationUrl.value) return
    generateRecoveryCodeHttp.post(generationUrl.value, {
        onSuccess:(response) => {
            recoveryCode.value = response.code
        }
    })
}

const cancel = () => {
    generateRecoveryCodeHttp.reason = null
    isOpen.value = false
}

const checkRecoveryCodeHttp = useHttp<{}, RecoveryCode & { generationUrl: string | null} >()

onMounted(() => {
    checkRecoveryCodeHttp.get(props.url, {
        onSuccess(response) {
            recoveryCode.value = response.code
            generationUrl.value = response.generationUrl
        },
    })
})

interface RecoveryCode{
    code: string | null,
    ttl: string | null
}
</script>


<template>
    <v-dialog
        v-model="isOpen"
        max-width="520"
        width="calc(100% - 32px)"
    >
        <v-card>
            <v-card-text class="pb-2">
                <div class="text-title-large text-high-emphasis">
                    Восстановление доступа
                </div>

                <div class="text-body-small text-medium-emphasis mt-1">
                    Проверьте данные и подтвердите создание повторного кода.
                </div>
            </v-card-text>

            <v-card-text class="pt-2">
                <v-sheet
                    color="surface-variant"
                    rounded="lg"
                    class="pa-4"
                >
                    <div class="mb-4">
                        <div class="text-body-small font-weight-medium text-medium-emphasis text-uppercase">
                            ФИО
                        </div>

                        <div class="text-body-medium font-weight-medium text-high-emphasis mt-1">
                            {{ foreignNational.fullName }}
                        </div>
                    </div>

                    <div>
                        <div class="text-body-small font-weight-medium text-medium-emphasis text-uppercase">
                            Дата рождения
                        </div>

                        <div class="text-body-medium font-weight-medium text-high-emphasis mt-1">
                            {{ foreignNational.dateBirth }}
                        </div>
                    </div>
                </v-sheet>
            </v-card-text>

            <template v-if="generateRecoveryCodeHttp.processing || checkRecoveryCodeHttp.processing">
                <v-card-text class="d-flex flex-column align-center justify-center ga-3 py-12">
                    <v-progress-circular
                        indeterminate
                        color="primary"
                        size="40"
                    />

                    <div class="text-body-small text-medium-emphasis">
                        {{ checkRecoveryCodeHttp.processing
                            ? 'Проверка кода...'
                            : 'Создание нового кода...'
                        }}
                    </div>
                </v-card-text>
            </template>

            <template v-else-if="recoveryCode">
                <v-card-text class="px-5 pt-5 pb-2">
                    <v-sheet
                        color="surface-variant"
                        rounded="lg"
                        class="pa-5 text-center"
                    >
                        <v-avatar
                            color="success"
                            variant="tonal"
                            size="48"
                        >
                            <v-icon
                                :icon="mdiCheckCircleOutline"
                                size="28"
                            />
                        </v-avatar>

                        <div class="text-title-medium text-high-emphasis mt-3">
                            Новый код создан
                        </div>

                        <p class="text-body-small text-medium-emphasis mt-1">
                            Передайте код участнику лично для восстановления доступа к текущей попытке.
                        </p>

                        <v-sheet
                            color="surface"
                            rounded="lg"
                            class="pa-4 mt-5"
                        >
                            <div class="text-body-small font-weight-medium text-medium-emphasis text-uppercase">
                                Одноразовый код
                            </div>

                            <div class="text-h4 font-weight-semibold text-high-emphasis font-monospace mt-2" style="overflow-wrap: anywhere;">
                                {{ recoveryCode }}
                            </div>
                        </v-sheet>

                        <div class="d-flex align-start ga-2 text-left mt-3">
                            <v-icon
                                :icon="mdiInformationOutline"
                                size="18"
                                color="medium-emphasis"
                                class="mt-1"
                            />

                            <p class="text-body-small text-medium-emphasis">
                                Код предназначен только для восстановления доступа к текущей попытке. Срок действия <strong>10</strong> минут.
                            </p>
                        </div>
                    </v-sheet>
                </v-card-text>

                <v-card-actions class="px-5 pt-3 pb-5">
                    <v-spacer />
                    <v-btn
                        color="primary"
                        variant="flat"
                        block
                        @click="cancel"
                    >
                        Готово
                    </v-btn>
                </v-card-actions>
            </template>

            <template v-else>
                <v-card-text class="d-flex flex-column ga-4 px-5 pt-4">
                    <v-textarea
                        v-model="generateRecoveryCodeHttp.reason"
                        label="Причина восстановления"
                        placeholder="Укажите причину..."
                        variant="outlined"
                        auto-grow
                        rows="2"
                        :error-messages="generateRecoveryCodeHttp.errors.reason"
                        :disabled="generateRecoveryCodeHttp.processing"
                        hide-details="auto"
                    />

                    <v-sheet
                        rounded="lg"
                        border
                        class="d-flex align-start ga-3 pa-4"
                    >
                        <v-icon
                            :icon="mdiShieldCheckOutline"
                            color="primary"
                            size="21"
                            class="mt-1"
                        />

                        <div style="min-width: 0;">
                            <div class="text-body-medium font-weight-medium text-high-emphasis">
                                Действие будет записано в журнал
                            </div>

                            <p class="text-body-small text-medium-emphasis mt-1">
                                Будут зафиксированы экзаменатор, участник, время и причина восстановления.
                            </p>
                        </div>
                    </v-sheet>
                </v-card-text>

                <v-card-actions class="flex-column-reverse flex-sm-row ga-2 px-5 pt-2 pb-5">
                    <v-btn
                        variant="text"
                        block
                        class="flex-sm-grow-0"
                        :disabled="generateRecoveryCodeHttp.processing"
                        @click="cancel"
                    >
                        Отмена
                    </v-btn>

                    <v-btn
                        color="primary"
                        variant="flat"
                        block
                        class="flex-sm-grow-0"
                        :disabled="generateRecoveryCodeHttp.processing || !generateRecoveryCodeHttp.reason?.trim()"
                        @click="generate"
                    >
                        <v-icon
                            :icon="mdiLockReset"
                            start
                        />
                        Создать новый код
                    </v-btn>
                </v-card-actions>
            </template>
        </v-card>
    </v-dialog>
</template>