<template>
    <div class="breadcrumb-skeleton mb-6 flex items-center gap-2">
        <LUSkeleton class="h-5 w-20 rounded-md" />
        <LUSkeleton class="h-4 w-4 rounded-full" />
        <LUSkeleton class="h-5 w-24 rounded-md" />
        <LUSkeleton class="h-4 w-4 rounded-full" />
        <LUSkeleton class="h-5 w-16 rounded-md" />
    </div>
</template>

<script setup lang="ts">
import { LUSkeleton } from '@lu';
</script>
