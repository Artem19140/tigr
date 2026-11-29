<script setup lang="ts">
import { DateFormatter } from '@helpers/DateFormatter';
import ExamResultStatus from '@/components/Exam/ExamResultStatus.vue';
import { Enrollment } from '@/interfaces/Enrollment';
import EnrollmentDropDown from '@/components/Enrollment/EnrollmentDropDown.vue';

const props = defineProps<{
  enrollments: Array<Enrollment>
}>();
</script>

<template>
    <div class="overflow-hidden">
        <div
            v-for="enrollment in enrollments"
            :key="enrollment.id"
            class="flex items-center justify-between gap-4 border-b border-gray-100 py-4 last:border-b-0"
        >
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-2">
                    <div class="truncate text-sm font-semibold text-high-emphasis">
                        {{ enrollment.exam.shortName }}
                    </div>

                    <span
                        v-if="enrollment.exam.cancelledAt !== null"
                        class="text-xs font-medium text-red-600"
                    >
                        Отменён
                    </span>
                </div>

                <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-medium-emphasis">
                    <span>
                        {{ new DateFormatter(enrollment.exam.beginTime).format('H:i • d.m.Y') }}
                    </span>

                    <span
                        v-if="! enrollment.hasPayment"
                        class="font-medium text-red-600"
                    >
                        Нет оплаты
                    </span>
                </div>
            </div>

            <div
                class="flex shrink-0 items-center gap-2"
                @click.stop
            >
                <ExamResultStatus
                    :status="enrollment.examResult"
                    v-if="! enrollment.cancelledAt"
                />

                <span
                    v-if="enrollment.cancelledAt"
                    class="inline-flex items-center gap-1.5 text-[13px]"
                >
                    <span
                        class="size-1.5 rounded-full bg-red"
                    />
                    Отказался
                </span>

                <EnrollmentDropDown
                    :enrollment="enrollment"
                />
            </div>
        </div>
    </div>
</template>