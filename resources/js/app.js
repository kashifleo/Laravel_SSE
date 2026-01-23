import './bootstrap';
import { createApp } from 'vue';
import SSEDemo from './components/SSEDemo.vue';

const app = createApp({});

app.component('sse-demo', SSEDemo);

app.mount('#app');
