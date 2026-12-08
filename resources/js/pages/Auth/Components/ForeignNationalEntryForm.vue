<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'

const props = defineProps<{
  codesLength: number,
  url: string
}>()

const form = useForm<{code:string | undefined}>({
  code: undefined,
})

const submit = () => {
  form.post(props.url, {
    preserveScroll: true,
    preserveState: true
  })
}
</script>

<template>
    <v-form @submit.prevent="submit">
        <div class="d-flex flex-column ga-5">
            <div>
                <v-otp-input
                    v-model="form.code"
                    type="number"
                >
                    <template #fields>
                        <v-otp-group merged>
                            <v-otp-field :index="0" />
                            <v-otp-field :index="1" />
                            <v-otp-field :index="2" />
                        </v-otp-group>

                        <v-otp-separator>-</v-otp-separator>

                        <v-otp-group merged>
                            <v-otp-field :index="3" />
                            <v-otp-field :index="4" />
                            <v-otp-field :index="5" />
                        </v-otp-group>
                    </template>
                </v-otp-input>

                <div class="text-body-small text-medium-emphasis text-center mt-2">
                    Введите код из {{ codesLength }} цифр
                </div>
            </div>

            <v-alert
                v-if="form.errors.code"
                type="error"
                variant="tonal"
                density="comfortable"
                class="text-center"
            >
                {{ form.errors.code }}
            </v-alert>

            <v-btn
                color="primary"
                type="submit"
                block
                size="large"
                :loading="form.processing"
                :disabled="
                    form.processing ||
                    (form.code?.length ?? 0) < 6
                "
            >
                Войти
            </v-btn>
        </div>
    </v-form>
</template>