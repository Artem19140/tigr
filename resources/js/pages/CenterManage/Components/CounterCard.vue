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
    <v-card
        :title=" keyLabel(counter.key)"
    >
        <v-card-text>
            <template v-if="mode === 'view'">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <div class="text-sm text-medium-emphasis">
                            Последний сгенерированный
                        </div>

                        <div class="mt-1 text-2xl font-semibold text-high-emphasis">
                            {{ form.value }}
                        </div>

                        
                    </div>

                    <div>
                        <div class="text-sm text-medium-emphasis">
                            Следующий к генерации
                        </div>

                        <div class="mt-1 text-2xl font-semibold text-high-emphasis">
                            {{ counter.nextValue }}
                        </div>
                    </div>
                </div>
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

        <v-card-text>
            
            <div class="flex justify-between items-center">
                <div class="text-xs text-disabled">Последнее изменение: {{ counter.lastIncrementAt ?? ''}} </div>
                <template v-if="mode === 'view'">
                    <v-btn
                        variant="text"
                        @click="mode = 'edit'"
                    >
                        Редактировать
                    </v-btn>
                </template>

                <template v-else>
                    <div>
                        <v-btn
                            variant="text"
                            :disabled="form.processing"
                            @click="cancelEdit"
                        >
                            Отмена
                        </v-btn>

                        <v-btn
                            color="primary"
                            :disabled="form.processing"
                            :loading="form.processing"
                            @click="change"
                        >Обновить</v-btn>
                    </div>
                </template>
            </div>
        </v-card-text>
    </v-card>
</template>