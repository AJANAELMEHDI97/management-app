import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
  server: {
    host: true, // Allow external access (not just localhost)
    port: 5173, // You can change to 5174 if needed
    strictPort: true, // Don't fallback to random ports
    watch: {
      usePolling: true, // Required for Vagrant, VirtualBox, Docker, etc.
    },
    allowedHosts: [
      "nassima-management-app.com" // Important to access via domain
    ]
  },
  plugins: [
    laravel({
      input: [
        'resources/css/app.css',
        'resources/js/app.js',
      ],
      refresh: true,
    }),
  ],
});
