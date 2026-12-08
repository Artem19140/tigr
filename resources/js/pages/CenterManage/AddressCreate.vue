<script setup lang="ts">
import { useConfirm } from '@/composables/useConfirm'
import { AddressForm as AddressFormType } from '@/interfaces/Address';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue'
import { Head, router, useForm } from '@inertiajs/vue3'
import AddressForm from './Components/AddressForm.vue';

const props = defineProps<{
    storeUrl: string,
    backUrl: string
}>()

defineOptions({
    layout: [EmployeeLayout],
})

const regions = [
    'Удмурсткая республика'
]

const cities = [
    'Ижевск'
]

const form = useForm<AddressFormType>({
    region: undefined,
    city: undefined,
    street: undefined,
    house: undefined,
    building: undefined,
    floor: undefined,
    room_type: undefined,
    room: undefined,
    capacity: undefined,
})

const close = async () => {
    if (form.isDirty) {
        const { confirmOpen } = useConfirm()
        const ok = await confirmOpen('Отменить создание адреса?')
        if (!ok) return
    }

    form.resetAndClearErrors()
    router.visit(props.backUrl)
}
</script>


<template>
    <Head>
        <title>Создание адреса</title>
    </Head>

    <v-container max-width="700">
        <v-card>
            <v-card-text class="px-6 pt-6">
                <div class="text-title-large text-high-emphasis">
                    Создание адреса
                </div>

                <div class="mt-1 text-body-small text-medium-emphasis">
                    Укажите адрес и вместимость экзаменационного места.
                </div>
            </v-card-text>

            <v-card-text class="px-6">
                <AddressForm
                    :form="form"
                    :regions="regions"
                    :cities="cities"
                />
            </v-card-text>

            <v-divider />

            <v-card-actions class="justify-end flex-wrap ga-2 px-6 py-4">
                <v-btn
                    variant="text"
                    :disabled="form.processing"
                    @click="close"
                >
                    Отмена
                </v-btn>

                <v-btn
                    color="primary"
                    :loading="form.processing"
                    :disabled="form.processing || !form.capacity"
                    @click="form.post(storeUrl)"
                    variant="flat"
                >
                    Добавить
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-container>
</template>