<script setup lang="ts">
import { AddressIndex } from '@/interfaces/Address';
import { Head, router } from '@inertiajs/vue3';
import { mdiClipboardTextOffOutline } from '@mdi/js'
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import AddressCard from './Components/AddressCard.vue';

const props = defineProps<{
    addresses:{
        data:AddressIndex[]
    },
    createUrl: string
}>()

defineOptions({
  layout: [EmployeeLayout],
})

</script>


<template>
    <Head>
        <title>Адреса</title>
    </Head>

    <v-container max-width="700">
        <div class="d-flex align-center justify-space-between ga-3">
            <div>
                <div class="text-title-large text-high-emphasis">
                    Адреса
                </div>

                <div class="mt-1 text-body-small text-medium-emphasis">
                    Экзаменационные адреса центра.
                </div>
            </div>

            <v-btn
                v-if="addresses.data.length > 0 && createUrl"
                color="create"
                @click="router.visit(createUrl)"
            >
                Добавить
            </v-btn>
        </div>

        <div
            v-if="addresses.data.length > 0"
            class="d-flex flex-column ga-3 mt-5"
        >
            <AddressCard
                v-for="address in addresses.data"
                :key="address.id"
                :address="address"
            />
        </div>

        <v-empty-state
            v-else
            :icon="mdiClipboardTextOffOutline"
            title="Адресов пока нет"
            text="Добавьте первый экзаменационный адрес."
            class="py-10"
        >
            <v-btn
                v-if="createUrl"
                color="create"
                @click="router.visit(createUrl)"
            >
                Добавить
            </v-btn>
        </v-empty-state>
    </v-container>
</template>