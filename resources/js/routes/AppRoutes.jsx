import React, { Suspense, lazy } from 'react';
import { Routes, Route, Navigate } from 'react-router-dom';
import AppLayout from '@components/Layout/AppLayout';

// Lazy-load pages for code splitting
const Dashboard = lazy(() => import('@pages/Dashboard'));

// ── Add your resource routes below ───────────────────────────
// Example:
// const PostIndex  = lazy(() => import('@pages/Post/Index'));
// const PostCreate = lazy(() => import('@pages/Post/Create'));
// const PostEdit   = lazy(() => import('@pages/Post/Edit'));
// const PostShow   = lazy(() => import('@pages/Post/Show'));

function LoadingFallback() {
    return (
        <div className="flex items-center justify-content-center min-h-screen">
            <div className="text-center">
                <div className="spinner-border text-primary" role="status">
                    <span className="visually-hidden">Loading...</span>
                </div>
                <p className="mt-2 text-muted small">Loading...</p>
            </div>
        </div>
    );
}

export default function AppRoutes() {
    return (
        <Suspense fallback={<LoadingFallback />}>
            <Routes>
                <Route path="/" element={<AppLayout />}>
                    <Route index element={<Navigate to="/dashboard" replace />} />
                    <Route path="dashboard" element={<Dashboard />} />

                    {/* ── Resource routes ─────────────────────────── */}
                    {/* Example:
                    <Route path="posts">
                        <Route index        element={<PostIndex />} />
                        <Route path="create" element={<PostCreate />} />
                        <Route path=":id"    element={<PostShow />} />
                        <Route path=":id/edit" element={<PostEdit />} />
                    </Route>
                    */}
                </Route>

                {/* 404 */}
                <Route path="*" element={
                    <div className="text-center py-5">
                        <h1 className="display-1 text-primary opacity-25">404</h1>
                        <h4>Page Not Found</h4>
                        <a href="/" className="btn btn-primary mt-3">Go Home</a>
                    </div>
                } />
            </Routes>
        </Suspense>
    );
}
