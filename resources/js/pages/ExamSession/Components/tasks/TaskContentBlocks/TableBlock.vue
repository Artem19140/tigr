<script setup lang="ts">
import RenderBlocks from './RenderBlocks.vue';

const props = defineProps<{
    rows : Array<Array<Object>>
}>()
</script>




<template>
    <div class="mt-5 mb-3 w-100" style="overflow-x: auto;">
        <table
            class="w-100"
            style="
                border-collapse: collapse;
                table-layout: fixed;
                border: 1px solid rgba(var(--v-border-color), var(--v-border-opacity));
            "
        >
            <tbody>
                <tr
                    v-for="(row, index) in rows"
                    :key="index"
                >
                    <td
                        v-for="(data, i) in row"
                        :key="i"
                        class="pa-2"
                        style="
                            min-width: 0;
                            border: 1px solid rgba(var(--v-border-color), var(--v-border-opacity));
                        "
                    >
                        <RenderBlocks :content="[data]" />
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>