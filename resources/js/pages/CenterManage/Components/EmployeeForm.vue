<script setup lang="ts">

import { computed, onMounted, ref } from 'vue';
import { EmployeeCreate, EmployeeEdit, Role} from '@/interfaces/Employee';

const props = defineProps<{
    errors: any,
    loading:boolean,
    roles: Array<Role>
}>()

const form = defineModel<EmployeeEdit | EmployeeCreate>('form', {required:true})
const readOnly = computed(() => props.loading)
</script>


<template>
    <div class="d-flex flex-column ga-6">
        <div>
            <div class="text-title-small text-medium-emphasis mb-4">
                Личные данные
            </div>

            <v-row>
                <v-col cols="12" md="6">
                    <v-text-field
                        v-model="form.surname"
                        label="Фамилия"
                        :error-messages="errors.surname"
                        :readonly="readOnly"
                        variant="outlined"
                        density="comfortable"
                        hide-details="auto"
                    />
                </v-col>

                <v-col cols="12" md="6">
                    <v-text-field
                        v-model="form.name"
                        label="Имя"
                        :error-messages="errors.name"
                        :readonly="readOnly"
                        variant="outlined"
                        density="comfortable"
                        hide-details="auto"
                    />
                </v-col>

                <v-col cols="12" md="6">
                    <v-text-field
                        v-model="form.patronymic"
                        label="Отчество"
                        :error-messages="errors.patronymic"
                        :readonly="readOnly"
                        variant="outlined"
                        density="comfortable"
                        hide-details="auto"
                    />
                </v-col>
            </v-row>
        </div>

        <v-divider />

        <div>
            <div class="text-title-small text-medium-emphasis mb-4">
                Доступ
            </div>

            <div class="d-flex flex-column ga-5">
                <v-autocomplete
                    v-model="form.roles"
                    label="Роли"
                    :items="roles"
                    item-title="name"
                    item-value="id"
                    :loading="loading"
                    :disabled="loading"
                    :readonly="readOnly"
                    :error-messages="errors.roles"
                    multiple
                    chips
                    closable-chips
                    clearable
                    variant="outlined"
                    density="comfortable"
                    hide-details="auto"
                />

                <v-text-field
                    v-model="form.email"
                    label="E-mail"
                    type="email"
                    :error-messages="errors.email"
                    :readonly="readOnly"
                    variant="outlined"
                    density="comfortable"
                    hide-details="auto"
                />
            </div>
        </div>
    </div>
</template>