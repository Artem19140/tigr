<script setup lang="ts">
import { onUnmounted, ref } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import {
    mdiHeadphones,
    mdiCheckCircle,
    mdiVolumeHigh,
    mdiPlay,
    mdiPause,
    mdiArrowRight,
    mdiInformationOutline,
} from '@mdi/js'

const props = defineProps<{
    fullName: string
    infoUrl: string
}>()

const audioPlayer = ref<HTMLAudioElement | null>(null)
const isPlaying = ref(false)
const soundConfirmation = ref(false)
const audioError = ref(false)

const togglePlayPause = async () => {
    const audio = audioPlayer.value
    if (!audio) return

    if (isPlaying.value) {
        audio.pause()
        return
    }

    try {
        audioError.value = false
        await audio.play()
    } catch (error) {
        audioError.value = true
        console.error('Ошибка воспроизведения:', error)
    }
}

const continueToInfo = () => {
    audioPlayer.value?.pause()
    router.visit(props.infoUrl)
}

onUnmounted(() => {
    audioPlayer.value?.pause()
})
</script>

<template>
    <Head title="Настройка звука" />

    <v-container class="py-8 py-sm-12">
        <div class="mx-auto" style="max-width: 36rem;">
            <audio
                ref="audioPlayer"
                loop
                @play="isPlaying = true"
                @pause="isPlaying = false"
            >
                <source
                    src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
                    type="audio/mpeg"
                />
            </audio>

            <div class="d-flex flex-column align-center text-center mb-8">
                <v-avatar
                    color="primary"
                    variant="tonal"
                    size="64"
                    class="mb-5"
                >
                    <v-icon :icon="mdiHeadphones" size="32" />
                </v-avatar>

                <div class="text-body-small font-weight-medium text-primary mb-2">
                    Подготовка к экзамену
                </div>

                <h1 class="text-headline-medium text-high-emphasis">
                    Добро пожаловать, {{ fullName }}!
                </h1>

                <p class="text-body-medium text-medium-emphasis mt-3" style="max-width: 30rem;">
                    Перед началом экзамена убедитесь, что звук на вашем устройстве
                    работает корректно.
                </p>
            </div>

            <v-card>
                <v-card-text class="pa-5 pa-sm-6">
                    <div class="d-flex align-start ga-3">
                        <v-avatar
                            :color="soundConfirmation ? 'success' : 'primary'"
                            variant="tonal"
                            size="40"
                        >
                            <v-icon
                                :icon="soundConfirmation ? mdiCheckCircle : mdiVolumeHigh"
                                size="22"
                            />
                        </v-avatar>

                        <div class="flex-grow-1">
                            <div class="text-title-medium text-high-emphasis">
                                Проверьте звук
                            </div>

                            <p class="text-body-small text-medium-emphasis mt-1">
                                Наденьте наушники и включите тестовую запись.
                                Убедитесь, что звук слышен чётко и громкость комфортная.
                            </p>
                        </div>
                    </div>

                    <v-alert
                        type="info"
                        variant="tonal"
                        density="comfortable"
                        class="mt-5"
                    >
                        Если звук слишком тихий или громкий, отрегулируйте его
                        кнопками громкости на клавиатуре или самом устройстве.
                    </v-alert>

                    <v-btn
                        block
                        size="large"
                        variant="outlined"
                        class="mt-5"
                        :prepend-icon="isPlaying ? mdiPause : mdiPlay"
                        @click="togglePlayPause"
                    >
                        {{ isPlaying ? 'Остановить тестовый звук' : 'Воспроизвести тестовый звук' }}
                    </v-btn>

                    <v-alert
                        v-if="audioError"
                        type="error"
                        variant="tonal"
                        density="comfortable"
                        class="mt-3"
                    >
                        Не удалось воспроизвести звук. Проверьте подключение и попробуйте ещё раз.
                    </v-alert>

                    <v-divider class="my-5" />

                    <v-checkbox
                        v-model="soundConfirmation"
                        color="success"
                        hide-details
                        density="comfortable"
                        class="ma-0"
                    >
                        <template #label>
                            <span class="text-body-medium text-high-emphasis">
                                Звук слышен чётко, громкость комфортная
                            </span>
                        </template>
                    </v-checkbox>
                </v-card-text>
            </v-card>

            <div class="mt-6">
                <v-btn
                    color="primary"
                    size="large"
                    block
                    :disabled="!soundConfirmation"
                    @click="continueToInfo"
                    :append-icon="mdiArrowRight"
                >
                    Продолжить
                </v-btn>

                <p class="text-body-small text-medium-emphasis text-center mt-3">
                    Далее вы ознакомитесь с информацией и правилами экзамена
                </p>
            </div>
        </div>
    </v-container>
</template>