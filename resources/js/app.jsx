import React from 'react';
import { createRoot } from 'react-dom/client';
import { Provider } from 'react-redux';
import { BrowserRouter } from 'react-router-dom';
import { store } from '@store/store';
import AppRoutes from '@routes/AppRoutes';
import '../css/app.css';

const container = document.getElementById('react-root');

if (container) {
    createRoot(container).render(
        <React.StrictMode>
            <Provider store={store}>
                <BrowserRouter>
                    <AppRoutes />
                </BrowserRouter>
            </Provider>
        </React.StrictMode>
    );
}
