
<script setup lang="ts">
import { computed } from 'vue'
import { AddressForm as AddressFormType } from '@/interfaces/Address'

const props = defineProps<{
    form: AddressFormType & {
        errors: Record<string, string>
    }
    regions: string[]
    cities: string[]
    addressDisabled?: boolean
}>()

const roomTypes = [
    { title: 'Аудитория', value: 'auditorium' },
    { title: 'Кабинет', value: 'office' },
    { title: 'Лаборатория', value: 'laboratory' },
    { title: 'Другое помещение', value: 'room' },
]

const fullAddress = computed(() => {
    const parts = [
        props.form.region,
        props.form.city && `г. ${props.form.city}`,
        props.form.street && `ул. ${props.form.street}`,
        props.form.house && `д. ${props.form.house}`,
        props.form.building && `корп. ${props.form.building}`,
        props.form.floor && `${props.form.floor} этаж`,
        props.form.room_type && [
            roomTypes.find(type => type.value === props.form.room_type)?.title,
            props.form.room,
        ].filter(Boolean).join(' '),
        !props.form.room_type && props.form.room,
    ].filter(Boolean)

    return parts.join(', ')
})
</script>


<template>
    <div class="d-flex flex-column ga-5">
        <div class="text-title-medium">
            Адрес
        </div>

        <div class="d-flex flex-column ga-5">
            <v-autocomplete
                v-model="form.region"
                :disabled="addressDisabled"
                label="Регион / область"
                placeholder="Например, Московская область"
                density="comfortable"
                :error-messages="form.errors.region"
                :items="regions"
            />

            <v-autocomplete
                v-model="form.city"
                :disabled="addressDisabled"
                label="Город / населённый пункт"
                placeholder="Например, Москва"
                density="comfortable"
                :error-messages="form.errors.city"
                :items="cities"
            />

            <v-text-field
                v-model="form.street"
                :disabled="addressDisabled"
                label="Улица"
                placeholder="Например, Ленина"
                density="comfortable"
                :error-messages="form.errors.street"
            />

            <v-row>
                <v-col cols="12" sm="6">
                    <v-text-field
                        v-model="form.house"
                        :disabled="addressDisabled"
                        label="Дом"
                        placeholder="15"
                        density="comfortable"
                        :error-messages="form.errors.house"
                    />
                </v-col>

                <v-col cols="12" sm="6">
                    <v-text-field
                        v-model="form.building"
                        :disabled="addressDisabled"
                        label="Корпус / строение (необяз.)"
                        placeholder="2"
                        density="comfortable"
                        :error-messages="form.errors.building"
                    />
                </v-col>
            </v-row>
        </div>

        <v-divider />

        <div class="text-title-medium">
            Расположение внутри здания
        </div>

        <v-row>
            <v-col cols="12" sm="6">
                <v-text-field
                    v-model="form.floor"
                    :disabled="addressDisabled"
                    label="Этаж"
                    placeholder="3"
                    density="comfortable"
                    :error-messages="form.errors.floor"
                />
            </v-col>

            <v-col cols="12" sm="6">
                <v-select
                    v-model="form.room_type"
                    :disabled="addressDisabled"
                    :items="roomTypes"
                    label="Тип помещения"
                    placeholder="Выберите тип"
                    density="comfortable"
                    :error-messages="form.errors.room_type"
                />
            </v-col>
        </v-row>

        <v-text-field
            v-model="form.room"
            :disabled="addressDisabled"
            label="Номер / название помещения"
            placeholder="Например, 305"
            density="comfortable"
            :error-messages="form.errors.room"
        />

        <div class="text-body-small font-weight-medium text-medium-emphasis">
            Предварительный адрес
        </div>

        <div class="mt-1 text-body-medium font-weight-medium text-high-emphasis">
            {{ fullAddress || 'Заполните поля адреса' }}
        </div>

        <v-alert
            v-if="addressDisabled"
            type="info"
            variant="tonal"
            density="comfortable"
        >
            Адрес нельзя изменить, поскольку к нему уже привязаны экзамены.
            Вместимость можно изменить.
        </v-alert>

        <v-divider />

        <div class="text-title-medium">
            Вместимость
        </div>

        <v-number-input
            v-model="form.capacity"
            label="Вместимость"
            variant="outlined"
            control-variant="stacked"
            density="comfortable"
            :min="1"
            :error-messages="form.errors.capacity"
        />
    </div>
</template>