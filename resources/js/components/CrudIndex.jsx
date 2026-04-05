import React, { useState } from 'react';
import { Link } from 'react-router-dom';
import { useCrud } from '@hooks/useCrud';
import DataTable from '@components/DataTable';

/**
 * Auto-generated Index page for {{ modelName }}.
 * Endpoint : {{ apiEndpoint }}
 */
export default function {{ modelName }}Index() {

    const [page, setPage] = useState(1);
    const { data, meta, loading, error, remove, refresh } = useCrud('{{ apiEndpoint }}');

    const columns = [
        {{ fieldList }}.map(field => ({ key: field, label: field.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase()) })),
        { key: 'created_at', label: 'Created At', render: (val) => val ? new Date(val).toLocaleDateString() : '—' },
    ].flat();

    function handlePage(p) {
        setPage(p);
        refresh({ page: p });
    }

    return (
        <div>

            {/* Page Header */}
            <div className="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 className="fw-bold mb-0">{{ modelName }}s</h4>
                    <small className="text-muted">Manage all {{ modelName }} records</small>
                </div>
                <Link to="{{ routePrefix }}/create" className="btn btn-primary">
                    <i className="fas fa-plus me-2" />Add New
                </Link>
            </div>

            {/* Error */}
            {error && (
                <div className="alert alert-danger alert-dismissible">
                    {error}
                    <button type="button" className="btn-close" onClick={() => {}} />
                </div>
            )}

            {/* Table */}
            <DataTable
                columns={columns}
                data={data}
                loading={loading}
                meta={meta}
                onPage={handlePage}
                onEdit={(row) => window.location.href = `/{{ routePrefix }}/${row.id}/edit`}
                onShow={(row) => window.location.href = `/{{ routePrefix }}/${row.id}`}
                onDelete={remove}
            />

        </div>
    );
}
