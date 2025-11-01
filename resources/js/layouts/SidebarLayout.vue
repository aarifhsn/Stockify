<script setup lang="ts">
function route(...args: any[]) {
    return (window as any).route?.(...args);
}
</script>

<template>
    <aside class="w-64 bg-white shadow-lg">
        <nav class="py-8">
            <a
                :href="route('dashboard')"
                class="flex cursor-pointer items-center gap-3 border-l-4 border-indigo-900 bg-indigo-50 px-8 py-4 text-indigo-900"
            >
                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"
                    />
                </svg>
                <span class="font-medium">Dashboard</span>
            </a>
            <a
                :href="route('products')"
                class="flex cursor-pointer items-center gap-3 px-8 py-4 text-gray-600 transition hover:bg-gray-50 hover:text-indigo-900"
            >
                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"
                    />
                </svg>
                <span class="font-medium">Products</span>
            </a>
            <a
                :href="route('customers.index')"
                class="flex cursor-pointer items-center gap-3 px-8 py-4 text-gray-600 transition hover:bg-gray-50 hover:text-indigo-900"
            >
                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"
                    />
                </svg>
                <span class="font-medium">Customers</span>
            </a>
            <a
                :href="route('invoices.index')"
                class="flex items-center gap-3 px-8 py-4 text-gray-600 transition hover:bg-gray-50 hover:text-indigo-900"
            >
                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" />
                    <path
                        fill-rule="evenodd"
                        d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z"
                        clip-rule="evenodd"
                    />
                </svg>
                <span class="font-medium">Invoices</span>
            </a>
        </nav>
    </aside>
</template>
