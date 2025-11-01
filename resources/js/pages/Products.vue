<script setup lang="ts">
import { useProducts } from '@/composables/useProducts';
import AppLayout from '@/layouts/AppLayout.vue';

const { products, loading, error } = useProducts();
</script>

<template>
    <AppLayout>
        <div class="p-6">
            <h1 class="mb-4 text-2xl font-bold text-gray-800">Products</h1>

            <div v-if="loading" class="text-gray-500">Loading products...</div>
            <div v-else-if="error" class="text-red-500">{{ error }}</div>

            <div v-else>
                <div
                    v-if="products.length"
                    class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <div
                        v-for="product in products"
                        :key="product.id"
                        class="rounded-xl border bg-white p-5 shadow transition hover:shadow-md"
                    >
                        <h2 class="mb-2 text-lg font-semibold">
                            {{ product.name }}
                        </h2>
                        <p class="mb-1 text-sm text-gray-500">
                            SKU: {{ product.sku }}
                        </p>
                        <p class="text-gray-700">
                            Price: <strong>${{ product.price }}</strong>
                        </p>
                        <p class="text-gray-600">
                            Stock: {{ product.quantity }}
                        </p>
                    </div>
                </div>
                <p v-else class="text-gray-500">No products found.</p>
            </div>
        </div>
    </AppLayout>
</template>
