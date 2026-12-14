<script setup lang="ts">
import { ref, computed } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'
import { mdiShieldLockOutline } from '@mdi/js'
import { Endpoint } from '@/interfaces/Interfaces'

const props = defineProps<{
    twoFactorLogin: Endpoint
}>()

const isRecovery = ref(false)

const codeApi = useForm({
    code: '',
})

const recoveryCodeApi = useForm({
    recovery_code: '',
})

const form = computed(() =>
    isRecovery.value ? recoveryCodeApi : codeApi
)

const submit = () => {
    form.value
        .transform(data => data)
        .post(props.twoFactorLogin.url, {
            onFinish: () => {
                codeApi.reset()
                recoveryCodeApi.reset()
            },
        })
}

const toggleMode = () => {
    isRecovery.value = !isRecovery.value

    codeApi.reset()
    recoveryCodeApi.reset()
}
</script>

<template>
    <Head title="2fa" />

    <v-container class="fill-height d-flex align-center justify-center py-6">
        <v-card
            width="100%"
            max-width="440"
        >
            <v-card-text class="pa-6 pa-sm-8">
                <div class="text-center mb-6">
                    <v-avatar
                        color="primary"
                        variant="tonal"
                        size="56"
                        class="mb-4"
                    >
                        <v-icon
                            :icon="mdiShieldLockOutline"
                            size="28"
                        />
                    </v-avatar>

                    <h1 class="text-headline-small text-high-emphasis mb-2">
                        {{ isRecovery
                            ? 'Код восстановления'
                            : 'Двухфакторная аутентификация'
                        }}
                    </h1>

                    <p class="text-body-medium text-medium-emphasis">
                        {{ isRecovery
                            ? 'Введите один из сохранённых кодов восстановления.'
                            : 'Введите код из приложения-аутентификатора, чтобы продолжить вход.'
                        }}
                    </p>
                </div>

                <v-otp-input
                    v-if="!isRecovery"
                    v-model="codeApi.code"
                    :error="!!codeApi.errors.code"
                    
                    :disabled="codeApi.processing"
                />

                

                <v-text-field
                    v-else
                    v-model="recoveryCodeApi.recovery_code"
                    name="recovery_code"
                    label="Код восстановления"
                    variant="outlined"
                    autocomplete="off"
                    autofocus
                    :error-messages="recoveryCodeApi.errors.recovery_code"
                    :disabled="recoveryCodeApi.processing"
                />

                <p 
                    class="text-error text-label-small text-center" 
                    v-if="codeApi.errors.code"
                >
                    {{ codeApi.errors.code }}
                </p>
                
                <v-btn
                    color="primary"
                    block
                    size="large"
                    class="mt-4"
                    :disabled="isRecovery
                        ? !recoveryCodeApi.recovery_code.trim() || recoveryCodeApi.processing
                        : codeApi.code.length !== 6 || codeApi.processing"
                    :loading="form.processing"
                    @click="submit"
                >
                    Подтвердить
                </v-btn>

                <v-divider class="my-5" />

                <div class="text-body-small text-medium-emphasis text-center mb-2">
                    {{ isRecovery
                        ? 'Есть доступ к приложению-аутентификатору?'
                        : 'Нет доступа к приложению?'
                    }}
                </div>

                <v-btn
                    variant="text"
                    color="primary"
                    block
                    @click="toggleMode"
                >
                    {{ isRecovery
                        ? 'Ввести одноразовый код'
                        : 'Использовать код восстановления'
                    }}
                </v-btn>
            </v-card-text>
        </v-card>
    </v-container>
</template>