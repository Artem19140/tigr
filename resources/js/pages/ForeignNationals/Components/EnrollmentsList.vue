<script setup lang="ts">
import { DateFormatter } from '@helpers/DateFormatter';
import ExamResultStatus from '@/components/Exam/ExamResultStatus.vue';
import { Enrollment } from '@/interfaces/Enrollment';
import EnrollmentDropDown from '@/components/Enrollment/EnrollmentDropDown.vue';
import { mdiAlertCircleOutline } from '@mdi/js';

const props = defineProps<{
  enrollments: Array<Enrollment>
}>();
</script>


<template>
    <div>
        <div
            v-for="(enrollment, index) in enrollments"
            :key="enrollment.id"
        >
            <div class="d-flex align-start justify-space-between ga-3 py-4">
                <div class="flex-grow-1" style="min-width: 0;">
                    <div class="d-flex flex-wrap align-center ga-2">
                        <div class="text-body-medium font-weight-medium text-high-emphasis">
                            {{ enrollment.exam.shortName }}
                        </div>

                        <v-chip
                            v-if="enrollment.exam.cancelledAt !== null"
                            color="error"
                            variant="tonal"
                            size="x-small"
                        >
                            Отменён
                        </v-chip>
                    </div>

                    <div class="d-flex flex-wrap align-center ga-3 mt-1 text-body-small text-medium-emphasis">
                        <span>
                            {{ new DateFormatter(enrollment.exam.beginTime).format('H:i · d.m.Y') }}
                        </span>

                        <span
                            v-if="!enrollment.hasPayment"
                            class="d-inline-flex align-center ga-1 text-error font-weight-medium"
                        >
                            <v-icon
                                :icon="mdiAlertCircleOutline"
                                size="14"
                            />
                            Нет оплаты
                        </span>
                    </div>
                </div>

                <div
                    class="d-flex align-center flex-shrink-0 ga-2"
                    @click.stop
                >
                    <ExamResultStatus
                        v-if="!enrollment.cancelledAt"
                        :status="enrollment.examResult"
                    />

                    <v-chip
                        v-if="enrollment.cancelledAt"
                        color="error"
                        variant="tonal"
                        size="small"
                    >
                        Отказался
                    </v-chip>

                    <EnrollmentDropDown
                        :enrollment="enrollment"
                    />
                </div>
            </div>

            <v-divider v-if="index !== enrollments.length - 1" />
        </div>
    </div>
</template>