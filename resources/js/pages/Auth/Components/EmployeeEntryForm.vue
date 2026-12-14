<script setup lang="ts">
import {  router, useForm } from '@inertiajs/vue3';
import AppPasswordInput from '@components/UI/AppPasswordInput/AppPasswordInput.vue';
import { useValidationRules } from '@/composables/useValidationRules';
import { Endpoint } from '@/interfaces/Interfaces';
const props = defineProps<{
    url: string,
    forgotPassword: Endpoint
}>()

interface LoginEntryForm{
  email: string | null,
  password: string | null,
  remember: boolean
}

const form = useForm<LoginEntryForm>({
  email: null,
  password: null,
  remember:false
});

const submit = () => {
  form.post(props.url, { 
    preserveScroll: true,
    preserveState: true
});
};

const rules = useValidationRules()
</script>

<template>
    <v-form
        class="d-flex flex-column ga-4"
        @submit.prevent="submit"
    >
        <v-text-field
            v-model="form.email"
            label="E-mail"
            name="email"
            type="email"
            placeholder="example@mail.ru"
            :error-messages="form.errors.email"
            density="comfortable"
            :rules="[...rules.required, ...rules.email]"
        />

        <AppPasswordInput
            v-model="form.password"
            :error-messages="form.errors.password"
            :rules="[...rules.required]"
        />

        <v-checkbox
            v-model="form.remember"
            label="Запомнить меня"
            :error-messages="form.errors.remember"
            density="comfortable"
            hide-details="auto"
        />

        <v-btn
            type="submit"
            color="primary"
            block
            size="large"
            :loading="form.processing"
            :disabled="
                !form.email ||
                !form.password ||
                form.processing
            "
        >
            Войти
        </v-btn>

        <div class="d-flex justify-center">
            <v-btn
                variant="text"
                size="small"
                color="primary"
                :disabled="form.processing"
                @click="router.visit(forgotPassword.url, {
                    method: forgotPassword.method
                })"
            >
                Забыли пароль?
            </v-btn>
        </div>
    </v-form>
</template>