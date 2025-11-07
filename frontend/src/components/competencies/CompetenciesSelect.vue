<template>
    <div>
        <LUSelect default-value="frontend">
            <LUSelectTrigger class="w-[304px]">
                <LUSelectValue placeholder="Выберите компетенцию" class="text-lg" />
            </LUSelectTrigger>
            <LUSelectContent>
                <LUSelectGroup>
                    <LUSelectItem value="frontend" class="text-lg"> Frontend </LUSelectItem>
                    <LUSelectItem value="backend" class="text-lg"> Backend </LUSelectItem>
                    <LUSelectItem value="analysts" class="text-lg"> Аналитика </LUSelectItem>
                    <LUSelectItem value="design" class="text-lg"> Дизайн </LUSelectItem>
                    <LUSelectItem value="hr" class="text-lg"> HR </LUSelectItem>
                </LUSelectGroup>
            </LUSelectContent>
        </LUSelect>
    </div>
</template>

<script setup lang="ts">
import { LUSelect, LUSelectContent, LUSelectGroup, LUSelectItem, LUSelectTrigger, LUSelectValue } from '@lu';
</script>
