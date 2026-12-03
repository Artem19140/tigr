<script setup lang="ts">
import { router, useHttp } from '@inertiajs/vue3';
import AppPasswordInput from '@/components/UI/AppPasswordInput/AppPasswordInput.vue';

const props = defineProps<{
    url: string
}>()

const isOpen = defineModel<boolean>({default:false})

const http = useHttp<{password :string| null}>({
    password:null
})

const logout = () => {
    http.post(props.url, {
        onSuccess(response, httpResponse) {
            isOpen.value = false
            http.resetAndClearErrors()
            router.reload()
        },
    })
}
</script>

<template>
    <v-dialog
        v-model="isOpen"
        max-width="500"
        persistent
    >
        <v-card
            title="Выход с других устройств"
            subtitle="Чтобы завершить все остальные сеансы, введите пароль от вашей учётной записи."
        >
            <v-card-text>
                <AppPasswordInput
                    v-model="http.password"
                    label="Пароль"
                    :error-messages="http.errors.password"
                />
            </v-card-text>

            <v-card-text>
                <div class="flex justify-end gap-2">
                    <v-btn
                        variant="text"
                        :disabled="http.processing"
                        @click="isOpen = false"
                    >
                        Отмена
                    </v-btn>

                    <v-btn
                        color="primary"
                        :loading="http.processing"
                        :disabled="!http.isDirty || http.processing"
                        @click="logout"
                    >Выйти</v-btn>
                </div>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>