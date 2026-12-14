<script setup lang="ts">
import { Counter } from '@/interfaces/Counter';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps<{
    counter: Counter
}>()

const form = useForm<{
    value:number | null
}>({
    value: props.counter.value,
})

const change = () => {
    form.patch(props.counter.updateUrl,{ 
        onSuccess() {
            mode.value = 'view'
        },
    })
}
const keyLabel = ( key: string) => {
    switch(key){
        case 'reg_num': 
            return 'Регистрационный номер'
        case 'group':
            return 'Группа'
        case 'session':
            return 'Сессия'
    }
}

const mode = ref<string>('view')

const cancelEdit = () => {
    form.cancel()
    form.resetAndClearErrors()
    mode.value = 'view'
}
</script>


<template>
    <v-card :title="keyLabel(counter.key)">
        <v-card-text>
            <template v-if="mode === 'view'">
                <v-row>
                    <v-col cols="12" sm="6">
                        <div class="text-body-small text-medium-emphasis">
                            Последний сгенерированный
                        </div>

                        <div class="mt-1 text-headline-medium font-weight-semibold text-high-emphasis">
                            {{ form.value }}
                        </div>
                    </v-col>

                    <v-col cols="12" sm="6">
                        <div class="text-body-small text-medium-emphasis">
                            Следующий к генерации
                        </div>

                        <div class="mt-1 text-headline-medium font-weight-semibold text-primary">
                            {{ counter.nextValue }}
                        </div>
                    </v-col>
                </v-row>
            </template>

            <div v-else>
                <v-text-field
                    v-model="form.value"
                    label="Номер"
                    :error-messages="form.errors.value"
                    :readonly="form.processing"
                    hide-details="auto"
                />
            </div>
        </v-card-text>

        <v-divider />

        <v-card-actions class="flex-wrap justify-space-between ga-2 px-4 py-3">
            <div class="text-body-small text-medium-emphasis">
                Последнее изменение: {{ counter.lastIncrementAt ?? '' }}
            </div>

            <template v-if="mode === 'view'">
                <v-btn
                    variant="text"
                    color="primary"
                    @click="mode = 'edit'"
                >
                    Редактировать
                </v-btn>
            </template>

            <template v-else>
                <div class="d-flex align-center ga-2">
                    <v-btn
                        variant="text"
                        :disabled="form.processing"
                        @click="cancelEdit"
                    >
                        Отмена
                    </v-btn>

                    <v-btn
                        color="primary"
                        variant="flat"
                        :disabled="form.processing"
                        :loading="form.processing"
                        @click="change"
                    >
                        Обновить
                    </v-btn>
                </div>
            </template>
        </v-card-actions>
    </v-card>
</template>