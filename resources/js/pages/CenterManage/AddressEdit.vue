<script setup lang="ts">
import { useConfirm } from '@/composables/useConfirm'
import { AddressForm as AddressFormType } from '@/interfaces/Address'
import EmployeeLayout from '@/layouts/EmployeeLayout.vue'
import { Head, router, useForm } from '@inertiajs/vue3'
import AddressForm from './Components/AddressForm.vue';

const props = defineProps<{
    address: {
        data: AddressFormType
    },
    updateUrl: string,
    backUrl: string
}>()

defineOptions({
    layout: [EmployeeLayout],
})

const regions = [
    'Удмуртская республика'
]

const cities = [
    'Ижевск'
]

const form = useForm({
    region: props.address.data.region ?? undefined,
    city: props.address.data.city ?? undefined,
    street: props.address.data.street ?? undefined,
    house: props.address.data.house ?? undefined,
    building: props.address.data.building ?? undefined,
    floor: props.address.data.floor ?? undefined,
    room_type: props.address.data.room_type ?? undefined,
    room: props.address.data.room ?? undefined,
    capacity: props.address.data.capacity ?? undefined,
})

const close = async () => {
    if (form.isDirty) {
        const { confirmOpen } = useConfirm()
        const ok = await confirmOpen('Отменить редактирование адреса?')
        if (!ok) return
    }

    form.resetAndClearErrors()
    router.visit(props.backUrl)
}
</script>


<template>
    <Head title="Редактирование адреса" />

    <v-container max-width="700" class="px-3 px-sm-4">
        <v-card>
            <v-card-text class="px-4 px-sm-6 pt-5 pt-sm-6">
                <div class="text-title-large text-high-emphasis">
                    Редактирование адреса
                </div>

                <div class="mt-1 text-body-small text-medium-emphasis">
                    Измените адрес и вместимость экзаменационного места.
                </div>
            </v-card-text>

            <v-card-text class="px-4 px-sm-6">
                <AddressForm
                    :form="form"
                    :regions="regions"
                    :cities="cities"
                    :address-disabled="address.data.examsExists"
                />
            </v-card-text>

            <v-divider />

            <v-card-actions class="d-flex flex-column-reverse flex-sm-row justify-end ga-2 px-4 px-sm-6 py-4">
                <v-btn
                    variant="text"
                    :disabled="form.processing"
                    @click="close"
                >
                    Отмена
                </v-btn>

                <v-btn
                    color="primary"
                    variant="flat"
                    :loading="form.processing"
                    :disabled="form.processing || !form.capacity || !form.isDirty"
                    @click="form.patch(updateUrl)"
                >
                    Сохранить
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-container>
</template>