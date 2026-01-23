import { ref, onUnmounted } from 'vue';

export function useSSE(url) {
    const connectionStatus = ref('disconnected'); // disconnected, connected, error
    const messages = ref([]);
    const error = ref(null);
    let eventSource = null;

    const connect = () => {
        if (eventSource) {
            eventSource.close();
        }

        connectionStatus.value = 'connecting';

        // Pass credentials if using Sanctum/Session auth
        eventSource = new EventSource(url, { withCredentials: true });

        eventSource.onopen = () => {
            connectionStatus.value = 'connected';
            error.value = null;
            console.log('SSE Connected', new Date().toLocaleTimeString());
        };

        eventSource.onmessage = (event) => {
            console.log('New Message:', event.data);
            try {
                const data = JSON.parse(event.data);
                messages.value.push(data);
            } catch (e) {
                console.error('JSON Parse Error:', e);
                // messages.value.push(event.data); // Optional: push raw data if debug needed
            }
        };

        eventSource.onerror = (err) => {
            // This usually happens when server closes connection (timeout loop).
            // EventSource will automatically try to reconnect.
            console.log('SSE Reconnecting...', new Date().toLocaleTimeString());
            connectionStatus.value = 'connecting';
            // We don't necessarily set 'error' visible to user unless it persists
        };
    };

    const close = () => {
        if (eventSource) {
            eventSource.close();
            eventSource = null;
            connectionStatus.value = 'disconnected';
        }
    };

    onUnmounted(() => {
        close();
    });

    return {
        messages,
        connectionStatus,
        error,
        connect,
        close
    };
}
