<script setup lang="ts">
import { ref, computed } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'
import { mdiShieldLockOutline } from '@mdi/js'
import { HttpUrl } from '@/interfaces/Interfaces'

const props = defineProps<{
    twoFactorLogin: HttpUrl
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
    <v-container class="fill-height d-flex align-center justify-center">
        <v-card
            width="100%"
            max-width="420"
            rounded="lg"
        >
            <v-card-text class="pa-6 pa-sm-8">
                <div class="text-center mb-6">
                    <v-avatar
                        color="primary"
                        variant="tonal"
                        size="56"
                        rounded="lg"
                        class="mb-4"
                    >
                        <v-icon
                            :icon="mdiShieldLockOutline"
                            size="28"
                        />
                    </v-avatar>

                    <div class="text-h5 font-weight-medium mb-2">
                        {{ isRecovery
                            ? 'Код восстановления'
                            : 'Двухфакторная аутентификация'
                        }}
                    </div>

                    <div class="text-body-2 text-medium-emphasis">
                        {{ isRecovery
                            ? 'Введите один из сохранённых кодов восстановления.'
                            : 'Введите код из приложения-аутентификатора, чтобы продолжить вход.'
                        }}
                    </div>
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
                />

                <v-btn
                    color="primary"
                    block
                    size="large"
                    :disabled="isRecovery
                        ? !recoveryCodeApi.recovery_code.trim()
                        : codeApi.code.length !== 6"
                    :loading="form.processing"
                    class="mt-4"
                    @click="submit"
                >
                    Подтвердить
                </v-btn>

                <v-divider class="my-5" />

                <div class="text-body-2 text-medium-emphasis text-center mb-2">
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