<script setup lang="ts">
import { useValidationRules } from '@/composables/useValidationRules';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { mdiLockReset } from '@mdi/js';

const props = defineProps<{
    loginUrl: string,
    forgotUrl: string
}>()

const form = useForm({
    email:null
})
const rules = useValidationRules()
const page = usePage()
</script>

<template>
    <Head>
        <title>Сброс пароля</title>
    </Head>

    <v-container
        class="d-flex align-center justify-center py-6"
        style="min-height: 100dvh;"
    >
        <v-card
            class="w-100 mx-auto"
            max-width="440"
        >
            <v-card-text class="pa-6">
                <div class="text-center mb-8">
                    <v-avatar
                        color="primary"
                        variant="tonal"
                        size="56"
                        class="mb-4"
                    >
                        <v-icon :icon="mdiLockReset" size="28" />
                    </v-avatar>

                    <h1 class="text-headline-small text-high-emphasis">
                        Восстановление пароля
                    </h1>

                    <p class="text-body-medium text-medium-emphasis mt-2">
                        Введите адрес электронной почты, указанный при регистрации.
                        Мы отправим ссылку для сброса пароля.
                    </p>
                </div>

                <v-text-field
                    v-model="form.email"
                    label="E-mail"
                    placeholder="example@mail.ru"
                    type="email"
                    :error-messages="form.errors.email || page.props.errors.status"
                    :disabled="form.processing"
                    :rules="[...rules.required, ...rules.email]"
                    variant="outlined"
                    density="comfortable"
                    hide-details="auto"
                />

                <div class="d-flex flex-column ga-2 mt-6">
                    <v-btn
                        color="primary"
                        size="large"
                        block
                        :disabled="form.processing || !form.email"
                        :loading="form.processing"
                        @click="form.post(forgotUrl)"
                    >
                        Прислать ссылку
                    </v-btn>

                    <v-btn
                        variant="text"
                        block
                        :disabled="form.processing"
                        @click="router.visit(loginUrl)"
                    >
                        Вернуться к входу
                    </v-btn>
                </div>
            </v-card-text>
        </v-card>
    </v-container>
</template>