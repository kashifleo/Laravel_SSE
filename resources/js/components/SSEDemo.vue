<script setup>
import { onMounted } from 'vue';
import { useSSE } from '../composables/useSSE';

// Adjust URL as needed. Ensure /api prefix is correct based on Laravel routing.
const { messages, connectionStatus, error, connect } = useSSE('/api/sse/stream');

onMounted(() => {
    connect();
});
</script>

<template>
    <div class="p-6 max-w-lg mx-auto bg-white rounded-xl shadow-md border border-gray-200 mt-10">
        <h2 class="text-xl font-bold mb-4 text-gray-800">🔴 Live Server-Sent Events</h2>

        <div class="mb-4 flex items-center gap-2">
            <span class="text-sm font-semibold text-gray-600">Status:</span>
            <span
                class="px-2 py-1 text-xs font-bold rounded uppercase"
                :class="{
                    'bg-green-100 text-green-700': connectionStatus === 'connected',
                    'bg-yellow-100 text-yellow-700': connectionStatus === 'connecting',
                    'bg-red-100 text-red-700': connectionStatus === 'error' || connectionStatus === 'disconnected'
                }"
            >
                {{ connectionStatus }}
            </span>
        </div>

        <div v-if="error" class="mb-4 p-3 bg-red-50 text-red-700 rounded text-sm">
            {{ error }}
        </div>

        <div class="space-y-2 h-64 overflow-y-auto border border-gray-100 p-2 rounded bg-gray-50">
            <div v-if="messages.length === 0" class="text-center text-gray-400 py-10">
                Waiting for events...
            </div>
            <div
                v-for="(msg, index) in messages"
                :key="index"
                class="p-2 bg-white rounded shadow-sm border border-gray-100 text-sm animate-fade-in"
            >
                {{ msg }}
            </div>
        </div>
    </div>
</template>

<style scoped>
.animate-fade-in {
    animation: fadeIn 0.3s ease-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(5px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
