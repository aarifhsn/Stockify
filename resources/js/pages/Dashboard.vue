<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import axios from 'axios';
import { onMounted, ref } from 'vue';

const user = ref<{ name: string } | null>(null);
const appName = ref('');

// Fetch current user and app info
const fetchUserInfo = async () => {
    try {
        const { data } = await axios.get('/api/user');
        user.value = data.user;
        appName.value = data.appName;
    } catch (err) {
        console.error('Error fetching user info:', err);
    }
};

onMounted(fetchUserInfo);

const logout = async () => {
    await axios.post('/logout');
    window.location.href = '/login';
};
</script>

<template>
    <AppLayout>
        <Head title="Dashboard" />
        <h1 class="mb-8 text-3xl font-semibold text-gray-800">
            Welcome, {{ user?.name }}
        </h1>

        <!-- Stats, Chart, and Bottom Sections (same as your HTML) -->
        <!-- Paste the body design content here exactly as before -->
    </AppLayout>
</template>
