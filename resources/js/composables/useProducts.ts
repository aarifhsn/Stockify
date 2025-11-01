import axios from 'axios';
import { onMounted, ref } from 'vue';

export function useProducts() {
    const products = ref([]);
    const loading = ref(false);
    const error = ref<string | null>(null);

    const fetchProducts = async () => {
        loading.value = true;
        error.value = null;
        try {
            // await axios.get('/sanctum/csrf-cookie'); // get CSRF cookie
            const response = await axios.get('/api/products');
            products.value = Array.isArray(response.data)
                ? response.data
                : response.data.data;
        } catch (e: any) {
            error.value =
                e.response?.data?.message || 'Failed to load products';
        } finally {
            loading.value = false;
        }
    };

    onMounted(fetchProducts);
    return { products, loading, error, fetchProducts };
}
