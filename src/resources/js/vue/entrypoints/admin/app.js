import { createApp } from 'vue';
import AdminParts from '@/components/admin/parts/AdminParts.vue';

const app = createApp(AdminParts); // <- монтируем сразу компонент
app.mount('#app');
