import React, { useState } from 'react';
import { Outlet } from 'react-router-dom';
import Navbar from './Navbar';
import Sidebar from './Sidebar';

export default function AppLayout() {
    const [sidebarOpen, setSidebarOpen] = useState(true);

    return (
        <div className="d-flex" style={{ minHeight: '100vh' }}>

            {/* Sidebar */}
            <Sidebar open={sidebarOpen} onClose={() => setSidebarOpen(false)} />

            {/* Main */}
            <div className="flex-grow-1 d-flex flex-column"
                 style={{ marginLeft: sidebarOpen ? '260px' : '70px', transition: 'margin-left 250ms ease' }}>

                {/* Navbar */}
                <Navbar onToggleSidebar={() => setSidebarOpen(prev => !prev)} />

                {/* Page Content */}
                <main className="p-4 flex-grow-1" style={{ paddingTop: '76px' }}>
                    <Outlet />
                </main>

            </div>

        </div>
    );
}
