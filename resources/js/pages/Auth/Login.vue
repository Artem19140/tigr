<script setup lang="ts">
import { ref } from 'vue';
import EmployeeEntryForm from './Components/EmployeeEntryForm.vue';
import ForeignNationalEntryForm from './Components/ForeignNationalEntryForm.vue';
import { Head } from '@inertiajs/vue3';
import { mdiAccount, mdiAccountOutline, mdiChevronUp } from '@mdi/js'
import { Endpoint } from '@/interfaces/Interfaces.js';

const isForeignNationalEntry = ref<boolean>(true)

const props = defineProps<{
    loginUrl: string,
    codesVerificationUrl: string,
    codesLength: number,
    forgotPassword: Endpoint
}>()
</script>

<template>
    <Head>
        <title>Вход</title>
    </Head>

    <v-main class="bg-background">
        <v-container
            fluid
            class="fill-height d-flex align-center justify-center pa-4 pt-16"
        >
            <v-card
                width="100%"
                max-width="440"
                elevation="2"
            >
                <v-card-text class="pa-5 pa-sm-8">
                    <div class="text-center mb-7">
                        <div class="text-h5 font-weight-bold mb-2">
                            Вход в систему
                        </div>

                        <div class="text-body-2 text-medium-emphasis">
                            Введите данные для авторизации
                        </div>
                    </div>

                    <ForeignNationalEntryForm
                        v-if="isForeignNationalEntry"
                        :codes-length="codesLength"
                        :url="codesVerificationUrl"
                    />

                    <EmployeeEntryForm
                        v-else
                        :url="loginUrl"
                        :forgot-password="forgotPassword"
                    />
                </v-card-text>
            </v-card>
        </v-container>

        <div class="position-fixed bottom-0 left-0 right-0 d-flex justify-center pa-4">
            <v-menu
                location="top center"
                width="280"
                rounded="lg"
                offset="8"
            >
                <template #activator="{ props }">
                    <v-btn
                        v-bind="props"
                        variant="plain"
                        color="secondary"
                        size="large"
                        rounded="lg"
                        :append-icon="mdiChevronUp"
                    >
                        {{
                            isForeignNationalEntry
                                ? 'Вход для сотрудника'
                                : 'Вход для ИГ'
                        }}
                    </v-btn>
                </template>

                <v-list
                    density="comfortable"
                    rounded="lg"
                    class="pa-2"
                >
                    <v-list-item
                        rounded="lg"
                        :title="
                            isForeignNationalEntry
                                ? 'Вход сотрудника'
                                : 'Вход иностранного гражданина'
                        "
                        :prepend-icon="
                            isForeignNationalEntry
                                ? mdiAccount
                                : mdiAccountOutline
                        "
                        @click="isForeignNationalEntry = !isForeignNationalEntry"
                    />
                </v-list>
            </v-menu>
        </div>
    </v-main>
</template>