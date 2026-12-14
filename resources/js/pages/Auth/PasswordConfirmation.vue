<script setup lang="ts">
import AppPasswordInput from '@/components/UI/AppPasswordInput/AppPasswordInput.vue';
import { Endpoint } from '@/interfaces/Interfaces';
import { Form, router } from '@inertiajs/vue3';
import { mdiLockCheckOutline } from '@mdi/js';

const props = defineProps<{
    confirm: Endpoint,
    back: Endpoint
}>()
</script>

<template>
    <v-container class="fill-height d-flex align-center justify-center">
        <div class="w-100" style="max-width: 440px">
            <v-card>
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
                                :icon="mdiLockCheckOutline"
                                size="28"
                            />
                        </v-avatar>

                        <div class="text-h5 font-weight-medium mb-2">
                            Подтвердите пароль
                        </div>

                        <div class="text-body-2 text-medium-emphasis">
                            Для продолжения необходимо подтвердить
                            вашу личность, введя пароль от аккаунта.
                        </div>
                    </div>

                    <Form
                        :action="confirm.url"
                        :method="confirm.method"
                        #default="{ errors, processing }"
                    >
                        <AppPasswordInput
                            name="password"
                            label="Пароль"
                            autocomplete="current-password"
                            :error-messages="errors.password"
                        />

                        <div class="d-flex justify-end ga-2 mt-5">
                            <v-btn
                                variant="text"
                                color="secondary"
                                :disabled="processing"
                                @click="router.visit(back.url, {
                                    method: back.method,
                                    replace: true
                                })"
                            >
                                Назад
                            </v-btn>

                            <v-btn
                                color="primary"
                                type="submit"
                                :loading="processing"
                            >
                                Подтвердить
                            </v-btn>
                        </div>
                    </Form>
                </v-card-text>
            </v-card>
        </div>
    </v-container>
</template>