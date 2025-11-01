<script setup lang="ts">
import HeaderLayout from './HeaderLayout.vue';
import SidebarLayout from './SidebarLayout.vue';

import type { BreadcrumbItemType } from '@/types';

interface Props {
    breadcrumbs?: BreadcrumbItemType[];
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});
</script>

<template>
    <div class="flex min-h-screen flex-col">
        <HeaderLayout />
        <div class="flex flex-1">
            <SidebarLayout />
            <main class="flex-1 overflow-y-auto bg-gray-50 p-8">
                <slot />
            </main>
        </div>
    </div>
</template>
