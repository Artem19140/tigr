<script setup lang="ts">
import { DateFormatter } from '@/helpers/DateFormatter';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';
import ExamLayout from '@/layouts/ExamLayout.vue';
import { Head, setLayoutProps } from '@inertiajs/vue3';
import { mdiAccountSearchOutline, mdiFileSearchOutline } from '@mdi/js';
import { computed, ref } from 'vue';

const props = defineProps<{
    exam: any,
    headers: Array<Header>,
    rows: Array<Array<Row>>,
    backUrl: string,
    availability: {
        available: boolean,
        reason: string
    }
}>()

defineOptions({
  layout: [ EmployeeLayout, ExamLayout ]
})

setLayoutProps({
	exam: props.exam.data
})

const results = [
    'Все',
    'Сертификат',
    'Справка'
]

const selected = ref<string>('Все')

const sortedRows = computed(() => {
    if(selected.value === 'Все'){
        return props.rows
    }
    
    return props.rows.filter(
        row => row.some(data => data.value === selected.value)
    )

})

interface Header{
    label: string,
    colspan: number | undefined,
    rowspan: number | undefined,
    childrens: Array<{
        label: string,
    } | undefined>
}

interface Row{
    value: string
}
</script>



<template>
    <Head>
        <title>
            {{ exam.data.shortName }}
            {{ new DateFormatter(exam?.data.beginTime).format('d.m.Y') }}
            — результаты
        </title>
    </Head>

    <v-container>
        <div>
            <v-card>
                <v-card-text>
                    <v-row align="center">
                        <v-col cols="12" sm="6" md="5">
                            <v-select
                                v-model="selected"
                                :items="results"
                                label="Тип результата"
                                variant="outlined"
                                density="comfortable"
                                hide-details
                                :disabled="!availability.available"
                            />
                        </v-col>
                    </v-row>
                </v-card-text>

                <template v-if="availability.available">
                    <v-divider />

                    <v-table>
                        <thead>
                            <tr>
                                <th
                                    v-for="(header, index) in headers"
                                    :key="index"
                                    :colspan="header.colspan ?? 1"
                                    :rowspan="header.rowspan ?? 1"
                                    class="text-center text-body-small font-weight-semibold text-medium-emphasis"
                                >
                                    {{ header.label }}
                                </th>
                            </tr>

                            <tr>
                                <template
                                    v-for="(header, index) in headers"
                                    :key="index"
                                >
                                    <th
                                        v-for="(children, childIndex) in header.childrens"
                                        :key="childIndex"
                                        class="text-center text-body-small font-weight-medium text-medium-emphasis"
                                    >
                                        {{ children?.label }}
                                    </th>
                                </template>
                            </tr>
                        </thead>

                        <tbody v-if="sortedRows.length">
                            <tr
                                v-for="(row, rowIndex) in sortedRows"
                                :key="rowIndex"
                            >
                                <td
                                    v-for="(data, dataIndex) in row"
                                    :key="dataIndex"
                                    class="text-center text-body-medium"
                                >
                                    <span
                                        :class="{
                                            'text-warning font-weight-medium': data.value === 'Справка',
                                            'text-success font-weight-medium': data.value === 'Сертификат',
                                        }"
                                    >
                                        {{ data.value }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </v-table>

                    <v-empty-state
                        v-if="sortedRows.length === 0"
                        :icon="mdiAccountSearchOutline"
                        title="Участники не найдены"
                        text="По выбранному фильтру нет результатов для отображения."
                        class="py-8"
                    />
                </template>

                <v-empty-state
                    v-else
                    :icon="mdiFileSearchOutline"
                    title="Данные недоступны"
                    :text="availability.reason"
                    class="py-8"
                />
            </v-card>
        </div>
    </v-container>
</template>