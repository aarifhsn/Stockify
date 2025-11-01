<script setup lang="ts">
import { useProducts } from '@/composables/useProducts';

const { products, loading, error } = useProducts();
</script>

<template>
    <div class="p-6">
        <h1 class="mb-4 text-2xl font-bold">All Products</h1>

        <div v-if="loading" class="text-gray-500">Loading products...</div>
        <div v-else-if="error" class="text-red-500">{{ error }}</div>

        <div v-else>
            <div v-if="products.length" class="grid grid-cols-3 gap-4">
                <div
                    v-for="product in products"
                    :key="product.id"
                    class="rounded border p-4 shadow"
                >
                    <h2 class="font-semibold">{{ product.name }}</h2>
                    <p>SKU: {{ product.sku }}</p>
                    -
                    <p>Price: ${{ product.price }}</p>
                    <p>Stock: {{ product.quantity }}</p>
                </div>
            </div>
            <p v-else>No products found.</p>
        </div>
    </div>
</template>
