<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'
import AppPasswordInput from '@/components/UI/AppPasswordInput/AppPasswordInput.vue';
import { mdiLockReset } from '@mdi/js';

const props=defineProps<{
  token:string,
  email:string,
  resetUrl: string
}>()

interface PasswordChange{
  password: string | null, 
  password_confirmation: string | null,
  token:string,
  email:string | null
}

const form = useForm<PasswordChange>({
  password: null, 
  password_confirmation: null,
  token:props.token,
  email: props.email
})

const change = () => {
  form.errors.password = undefined
  form.errors.password_confirmation = undefined
  if(form.password !== form.password_confirmation){
    form.errors.password = 'Пароли не совпадают!'
    form.errors.password_confirmation = 'Пароли не совпадают!'
    return
  }
  form.post(props.resetUrl, {
    preserveScroll: true,
    preserveState: true
  })
}
</script>

<template>
    <Head>
        <title>Смена пароля</title>
    </Head>

    <v-container class="d-flex align-center justify-center py-6 min-h-screen">
        <v-card
            class="w-100 mx-auto"
            max-width="440"
        >
            <v-card-text class="pa-6">
                <div class="text-center">
                    <v-avatar
                        color="primary"
                        variant="tonal"
                        size="56"
                        class="mb-4"
                    >
                        <v-icon :icon="mdiLockReset" size="28" />
                    </v-avatar>

                    <h1 class="text-headline-small text-high-emphasis">
                        Смена пароля
                    </h1>

                    <p class="text-body-medium text-medium-emphasis mt-2">
                        Временный пароль необходимо заменить.
                        Новый пароль должен содержать не менее 8 символов.
                    </p>
                </div>

                <v-form
                    class="d-flex flex-column ga-4 mt-6"
                    @submit.prevent="change"
                >
                    <AppPasswordInput
                        v-model="form.password"
                        :error-messages="form.errors.password"
                    />

                    <AppPasswordInput
                        v-model="form.password_confirmation"
                        :error-messages="form.errors.password_confirmation"
                    />

                    <v-btn
                        type="submit"
                        color="primary"
                        size="large"
                        block
                        class="mt-2"
                        :loading="form.processing"
                        :disabled="
                            !form.password ||
                            !form.password_confirmation ||
                            form.processing
                        "
                    >
                        Сменить пароль
                    </v-btn>
                </v-form>
            </v-card-text>
        </v-card>
    </v-container>
</template>