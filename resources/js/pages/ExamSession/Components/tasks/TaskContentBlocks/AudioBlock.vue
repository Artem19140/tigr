<script setup lang="ts">
import { computed, ref } from 'vue'
import { useSnackbarQueue } from '@/composables/useSnackbarQueue'
import { useHttp } from '@inertiajs/vue3'
import {
  mdiCheck,
  mdiCircle,
  mdiHeadphones,
  mdiPlay,
  mdiVolumeOff,
} from '@mdi/js'
import { useAudioPlaying } from '@/composables/useAudioPlaying'

const props = defineProps<{
  url: string | null
  audioPlayUrl: string | null
}>()

const audioRef = ref<HTMLAudioElement | null>(null)

const currentTime = ref(0)
const duration = ref(0)

const playedTime = computed(() => {
  if (!duration.value) return 0

  return (currentTime.value / duration.value) * 100
})

const audioPlayed = ref<boolean>(
  props.url === null
)

const {
  audioPlayingUrl,
  audioStartPlaying,
  audioStopPlaying,
} = useAudioPlaying()

const http = useHttp()

const isCurrentAudioPlaying = computed(() => {
  return audioPlayingUrl.value === props.url
})

const isAnotherAudioPlaying = computed(() => {
  return !!audioPlayingUrl.value && !isCurrentAudioPlaying.value
})

const togglePlay = () => {
  if (isAnotherAudioPlaying.value) {
    const { add } = useSnackbarQueue()

    add('Сначала завершите текущее прослушивание', 'red')

    return
  }

  if (! audioRef.value || audioPlayed.value) return

  if ( ! props.url ) return

  audioStartPlaying(props.url)

  audioRef.value.play()

  if (! props.audioPlayUrl ) return

  http.put(
    props.audioPlayUrl
  )
}

const onTimeUpdate = () => {
  if (!audioRef.value) return

  currentTime.value = audioRef.value.currentTime
}

const onLoaded = () => {
  if (!audioRef.value) return

  duration.value = audioRef.value.duration
}

const onEnded = () => {
  audioStopPlaying()

  currentTime.value = 0
  audioPlayed.value = true
}

function format(time: number) {
  const m = Math.floor(time / 60)
  const s = Math.floor(time % 60)

  return `${m}:${s.toString().padStart(2, '0')}`
}
</script>


<template>
    <v-sheet class="w-100 pa-4" rounded="xl">
        <div class="d-flex align-start ga-3 mb-4">
            <v-avatar
                size="32"
                :color="
                    audioPlayed
                        ? 'surface-variant'
                        : isAnotherAudioPlaying
                            ? 'surface-variant'
                            : 'primary'
                "
                variant="tonal"
            >
                <v-icon size="17">
                    {{
                        audioPlayed
                            ? mdiCheck
                            : isAnotherAudioPlaying
                                ? mdiVolumeOff
                                : mdiHeadphones
                    }}
                </v-icon>
            </v-avatar>

            <div class="flex-grow-1" style="min-width: 0;">
                <div
                    class="text-body-medium font-weight-medium"
                    :class="
                        audioPlayed || isAnotherAudioPlaying
                            ? 'text-medium-emphasis'
                            : 'text-high-emphasis'
                    "
                >
                    {{
                        audioPlayed
                            ? 'Прослушано'
                            : isAnotherAudioPlaying
                                ? 'Аудио недоступно'
                                : 'Однократное прослушивание'
                    }}
                </div>

                <div
                    v-if="isAnotherAudioPlaying && !audioPlayed"
                    class="d-flex align-center ga-2 mt-1 text-body-small text-medium-emphasis"
                >
                    <v-icon
                        :icon="mdiCircle"
                        size="8"
                        color="primary"
                    />
                    Сейчас воспроизводится другая запись
                </div>

                <div
                    v-else-if="!audioPlayed"
                    class="text-body-small text-medium-emphasis mt-1"
                >
                    Не закрывайте и не перезагружайте страницу до окончания прослушивания.
                </div>

                <div
                    v-else
                    class="text-body-small text-medium-emphasis mt-1"
                >
                    Аудиозапись больше не доступна.
                </div>
            </div>
        </div>

        <audio
            v-if="url"
            ref="audioRef"
            :src="url"
            preload="auto"
            @timeupdate="onTimeUpdate"
            @loadedmetadata="onLoaded"
            @ended="onEnded"
        />

        <v-sheet
            class="d-flex align-center ga-3 px-3 py-3"
            color="surface-variant"
            rounded="lg"
        >
            <v-btn
                icon
                variant="flat"
                color="primary"
                size="40"
                :disabled="audioPlayed || isAnotherAudioPlaying || isCurrentAudioPlaying"
                class="flex-shrink-0"
                @click="togglePlay"
            >
                <v-icon size="20">
                    {{ isCurrentAudioPlaying ? '' : mdiPlay }}
                </v-icon>
            </v-btn>

            <div
                class="flex-grow-1"
                :class="{ 'opacity-50': isAnotherAudioPlaying || audioPlayed }"
                style="min-width: 0;"
            >
                <div
                    class="position-relative overflow-hidden rounded-pill"
                    style="height: 6px; background-color: rgba(var(--v-theme-on-surface), 0.12);"
                >
                    <div
                        class="position-absolute rounded-pill bg-primary"
                        style="top: 0; bottom: 0; left: 0; transition: width 100ms;"
                        :style="{ width: `${playedTime}%` }"
                    />
                </div>

                <div class="d-flex justify-space-between mt-2 text-caption text-medium-emphasis font-weight-medium">
                    <span>{{ format(currentTime) }}</span>
                    <span>{{ format(duration) }}</span>
                </div>
            </div>
        </v-sheet>
    </v-sheet>
</template>