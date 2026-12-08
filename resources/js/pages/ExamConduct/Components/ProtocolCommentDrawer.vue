
<script setup lang="ts">
import { ref, watch } from 'vue'
import { useForm } from '@inertiajs/vue3'
import { useDisplay } from 'vuetify'
import { mdiClose } from '@mdi/js'

interface Exam {
    shortName: string
    protocolComment: string | null
}

const props = defineProps<{
    exam: Exam
    editTtlDays: number
    updateUrl: string
}>()

const isOpen = defineModel<boolean>({ default: false })

const { mobile } = useDisplay()

const originalComment = ref('')

const form = useForm({
    protocolComment: '',
})

watch(
    isOpen,
    (opened) => {
        if (opened) {
            originalComment.value = props.exam.protocolComment ?? ''
            form.protocolComment = originalComment.value
            form.clearErrors()
        }
    }
)

const close = () => {
    isOpen.value = false
}

const cancel = () => {
    form.protocolComment = originalComment.value
    form.clearErrors()
    close()
}

const save = () => {
    form.put(props.updateUrl, {
        onSuccess: () => {
            originalComment.value = form.protocolComment
            form.defaults()
            close()
        },
    })
}
</script>

<template>
    <v-dialog
        v-if="mobile"
        v-model="isOpen"
        max-width="500"
        scrollable
    >
        <v-card
            class="d-flex flex-column"
            max-height="90vh"
        >
            <v-card-text class="px-4 pt-5 pb-4">
                <div class="d-flex align-center justify-space-between">
                    <div>
                        <div class="text-title-large">
                            Комментарий протокола
                        </div>

                        <div class="text-body-small text-medium-emphasis mt-1">
                            {{ exam.shortName }}
                        </div>
                    </div>

                    <v-btn
                        icon
                        variant="text"
                        size="small"
                        :disabled="form.processing"
                        @click="close"
                    >
                        <v-icon :icon="mdiClose" />
                    </v-btn>
                </div>
            </v-card-text>

            <v-divider />

            <v-card-text class="flex-grow-1 overflow-y-auto px-4 py-5">
                <v-textarea
                    v-model="form.protocolComment"
                    maxlength="1000"
                    counter
                    :error-messages="form.errors.protocolComment"
                    label="Комментарий или нарушение"
                    placeholder="Введите комментарий..."
                    auto-grow
                    rows="5"
                    hide-details="auto"
                />

                <v-alert
                    type="info"
                    variant="tonal"
                    density="comfortable"
                    rounded="lg"
                    class="mt-4"
                >
                    Комментарий можно редактировать в течение
                    {{ editTtlDays }} дней после экзамена.
                </v-alert>
            </v-card-text>

            <v-divider />

            <v-card-actions class="justify-end ga-2 px-4 py-4">
                <v-btn
                    variant="text"
                    :disabled="form.processing"
                    @click="cancel"
                >
                    Отмена
                </v-btn>

                <v-btn
                    color="primary"
                    variant="flat"
                    :disabled="form.processing || !form.isDirty"
                    :loading="form.processing"
                    @click="save"
                >
                    Сохранить
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>

    <v-navigation-drawer
        v-else
        v-model="isOpen"
        location="right"
        temporary
        width="680"
    >
        <div class="d-flex flex-column fill-height">
            <div class="px-5 pt-5 pb-4">
                <div class="d-flex align-center justify-space-between">
                    <div>
                        <div class="text-title-large">
                            Комментарий протокола
                        </div>

                        <div class="text-body-small text-medium-emphasis mt-1">
                            {{ exam.shortName }}
                        </div>
                    </div>

                    <v-btn
                        icon
                        variant="text"
                        size="small"
                        :disabled="form.processing"
                        @click="close"
                    >
                        <v-icon :icon="mdiClose" />
                    </v-btn>
                </div>
            </div>

            <v-divider />

            <div class="flex-grow-1 overflow-y-auto pa-5">
                <v-textarea
                    v-model="form.protocolComment"
                    maxlength="1000"
                    counter
                    :error-messages="form.errors.protocolComment"
                    label="Комментарий или нарушение"
                    placeholder="Введите комментарий..."
                    auto-grow
                    rows="5"
                    hide-details="auto"
                />

                <v-alert
                    type="info"
                    variant="tonal"
                    density="comfortable"
                    rounded="lg"
                    class="mt-4"
                >
                    Комментарий можно редактировать в течение
                    {{ editTtlDays }} дней после экзамена.
                </v-alert>
            </div>

            <v-divider />

            <div class="d-flex justify-end ga-2 pa-5">
                <v-btn
                    variant="text"
                    :disabled="form.processing"
                    @click="cancel"
                >
                    Отмена
                </v-btn>

                <v-btn
                    color="primary"
                    variant="flat"
                    :disabled="form.processing || !form.isDirty"
                    :loading="form.processing"
                    @click="save"
                >
                    Сохранить
                </v-btn>
            </div>
        </div>
    </v-navigation-drawer>
</template>