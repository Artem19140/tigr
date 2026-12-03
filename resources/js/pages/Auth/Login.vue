<script setup lang="ts">
import { ref } from 'vue';
import EmployeeEntryForm from './Components/EmployeeEntryForm.vue';
import ForeignNationalEntryForm from './Components/ForeignNationalEntryForm.vue';
import { Head } from '@inertiajs/vue3';
import { mdiAccount, mdiAccountOutline, mdiChevronUp } from '@mdi/js'
import { HttpUrl } from '@/interfaces/Interfaces.js';

const isForeignNationalEntry = ref<boolean>(true)

const props = defineProps<{
    loginUrl: string,
    codesVerificationUrl: string,
    codesLength: number,
    forgotPassword: HttpUrl
}>()
</script>

<template>
    <Head>
        <title>Вход</title>
    </Head>
    
    <v-container class="min-h-screen d-flex align-center justify-center">
        <div class="w-100 max-w-md mx-auto">
            <v-card>
                <v-card-text>
                    <h1 class="text-center font-semibold text-xl">Вход</h1>
                </v-card-text>

                <v-card-text>
                    <ForeignNationalEntryForm
                        v-if="isForeignNationalEntry"
                        :codesLength="codesLength"
                        :url="codesVerificationUrl"
                    />

                    <EmployeeEntryForm
                        v-else
                        :url="loginUrl"
                        :forgot-password="forgotPassword"
                    />
                </v-card-text>
            </v-card>
        </div>
    </v-container>

    <div class="fixed bottom-5 left-1/2 z-20 -translate-x-1/2">
        <v-menu
            location="top center"
            width="220"
        >
            <template #activator="{ props }">
                <v-btn
                    v-bind="props"
                    variant="text"
                    size="small"
                    color="grey-darken-1"
                    class="rounded-lg"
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
                class="rounded-xl"
            >
                <v-list-item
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
</template>