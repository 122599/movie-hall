import './bootstrap';

import React from 'react';
import { createRoot } from 'react-dom/client';
import { BrowserRouter } from 'react-router-dom';
import AdminDashboard from './components/AdminDashboard';
import { Toaster } from 'react-hot-toast';

const adminContainer = document.getElementById('admin-app');
if (adminContainer) {
    const root = createRoot(adminContainer);
    root.render(
        <BrowserRouter>
            <AdminDashboard />
            <Toaster />
        </BrowserRouter>
    );
} else {
    // Fallback to Alpine if no React root
    import('alpinejs').then(Alpine => {
        window.Alpine = Alpine.default;
        Alpine.default.start();
    });
}