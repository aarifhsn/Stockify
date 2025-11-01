<script setup lang="ts">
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
    <header
        class="bg-gradient-to-r from-indigo-900 to-indigo-800 px-8 py-4 text-white"
    >
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div
                    class="flex h-8 w-8 items-center justify-center rounded bg-white"
                >
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M2 4L4 2L8 6L4 10L2 8" fill="#312e81" />
                        <path d="M10 4L12 2L16 6L12 10L10 8" fill="#312e81" />
                        <path d="M2 12L4 10L8 14L4 18L2 16" fill="#312e81" />
                    </svg>
                </div>
                <span class="text-xl font-semibold"
                    >{{ appName }} <strong>POS</strong></span
                >
            </div>
            <div class="flex items-center gap-4">
                <div
                    class="flex items-center gap-3 rounded-lg bg-white px-4 py-2 text-gray-800"
                >
                    <div
                        class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-600"
                    >
                        {{ user?.name.charAt(0).toUpperCase() }}
                    </div>
                    <span class="font-medium">{{ user?.name }}</span>
                    <button class="text-sm text-gray-600 hover:text-gray-800">
                        Logout
                    </button>
                </div>
                <button
                    class="bg-opacity-20 hover:bg-opacity-30 flex h-10 w-10 items-center justify-center rounded-lg bg-white transition"
                >
                    🌙
                </button>
            </div>
        </div>
    </header>
</template>
