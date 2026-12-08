<script setup lang="ts">
import EmployeeLayout from '@layouts/EmployeeLayout.vue';
import { Endpoint, Paginated } from '@/interfaces/Interfaces';
import { ForeignNationalIndex } from '@/interfaces/ForeignNational';
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import TableFilters from './Components/TableFilters.vue';
import AppPaginator from '@/components/UI/AppPaginator/AppPaginator.vue';

defineOptions({
  layout: [EmployeeLayout]
})

const props = defineProps<{
	foreignNationals: Paginated<ForeignNationalIndex>,
	createUrl:string,
	indexUrl: string,
	actions: {
		create: Endpoint | null,
		index: Endpoint
	}
}>()

const headers = [
	{title : ""},
	{title : "ФИО",sortable: false, key: 'fullName'},
	{title : "Дата рождения",sortable: false, key: 'dateBirth'},
]

const loading = ref<boolean>(false)
</script>


<template>
    <Head title="ИГ" />

    <v-container>
        <div class="mx-auto w-100" style="max-width: 56rem;">
            <div class="d-flex align-center flex-wrap ga-2 mb-4">
                <h1 class="text-title-large text-high-emphasis">
                    Иностранные граждане
                </h1>

                <TableFilters
                    v-model="loading"
                    :url="actions.index.url"
                />

                <v-spacer />

                <v-btn
                    v-if="actions.create"
                    color="create"
                    variant="flat"
                    @click="router.visit(actions.create?.url, {
                        method: actions.create?.method,
                        replace: true
                    })"
                >
                    Добавить
                </v-btn>
            </div>

            <v-card>
                <v-data-table
                    :items="foreignNationals.data"
                    :headers="headers"
                    :loading="loading"
                    hover
                    @click:row="(event: Event, { item }: any) => router.visit(item.actions.show.url, {
                        method: item.actions.show.method
                    })"
                >
                    <template #bottom>
                        <v-divider />

                        <AppPaginator
                            v-if="foreignNationals.data"
                            :meta="foreignNationals.meta"
                            :links="foreignNationals.links"
                            :loading="loading"
                        />
                    </template>
                </v-data-table>
            </v-card>
        </div>
    </v-container>
</template>