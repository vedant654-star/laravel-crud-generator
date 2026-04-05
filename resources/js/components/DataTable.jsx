import React, { useState } from 'react';

/**
 * Reusable DataTable component.
 *
 * Props:
 *   columns  : [{ key, label, render? }]
 *   data     : array of row objects
 *   loading  : bool
 *   onDelete : (id) => void
 *   onEdit   : (row) => void   (optional — pass null to hide button)
 *   onShow   : (row) => void   (optional)
 *   meta     : Laravel pagination meta object
 *   onPage   : (page) => void
 */
export default function DataTable({ columns = [], data = [], loading = false, onDelete, onEdit, onShow, meta, onPage }) {

    const [deletingId, setDeletingId] = useState(null);

    async function handleDelete(id) {
        if (! window.confirm('Are you sure you want to delete this record?')) return;
        setDeletingId(id);
        try {
            await onDelete(id);
        } finally {
            setDeletingId(null);
        }
    }

    return (
        <div className="card shadow-sm">
            <div className="card-body p-0">

                {/* Loading overlay */}
                {loading && (
                    <div className="text-center py-4">
                        <div className="spinner-border text-primary" role="status">
                            <span className="visually-hidden">Loading...</span>
                        </div>
                    </div>
                )}

                {! loading && (
                    <div className="table-responsive">
                        <table className="table table-hover align-middle mb-0">
                            <thead className="table-light">
                                <tr>
                                    {columns.map(col => (
                                        <th key={col.key} className="text-uppercase small fw-semibold text-muted"
                                            style={{ letterSpacing: '0.04em' }}>
                                            {col.label}
                                        </th>
                                    ))}
                                    <th className="text-end text-uppercase small fw-semibold text-muted"
                                        style={{ letterSpacing: '0.04em' }}>
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                {data.length === 0 ? (
                                    <tr>
                                        <td colSpan={columns.length + 1} className="text-center py-5 text-muted">
                                            <i className="fas fa-inbox fa-2x mb-2 d-block opacity-25" />
                                            No records found.
                                        </td>
                                    </tr>
                                ) : data.map(row => (
                                    <tr key={row.id}>
                                        {columns.map(col => (
                                            <td key={col.key}>
                                                {col.render ? col.render(row[col.key], row) : row[col.key]}
                                            </td>
                                        ))}
                                        <td className="text-end">
                                            <div className="d-flex gap-1 justify-content-end">
                                                {onShow && (
                                                    <button className="btn btn-sm btn-info" onClick={() => onShow(row)}
                                                            title="View">
                                                        <i className="fas fa-eye" />
                                                    </button>
                                                )}
                                                {onEdit && (
                                                    <button className="btn btn-sm btn-warning" onClick={() => onEdit(row)}
                                                            title="Edit">
                                                        <i className="fas fa-edit" />
                                                    </button>
                                                )}
                                                {onDelete && (
                                                    <button
                                                        className="btn btn-sm btn-danger"
                                                        onClick={() => handleDelete(row.id)}
                                                        disabled={deletingId === row.id}
                                                        title="Delete"
                                                    >
                                                        {deletingId === row.id
                                                            ? <span className="spinner-border spinner-border-sm" />
                                                            : <i className="fas fa-trash" />
                                                        }
                                                    </button>
                                                )}
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}
            </div>

            {/* Pagination */}
            {meta && meta.last_page > 1 && (
                <div className="card-footer bg-white d-flex justify-content-between align-items-center py-2">
                    <small className="text-muted">
                        Showing {meta.from}–{meta.to} of {meta.total} records
                    </small>
                    <nav>
                        <ul className="pagination pagination-sm mb-0">
                            {Array.from({ length: meta.last_page }, (_, i) => i + 1).map(page => (
                                <li key={page} className={`page-item ${meta.current_page === page ? 'active' : ''}`}>
                                    <button className="page-link" onClick={() => onPage?.(page)}>{page}</button>
                                </li>
                            ))}
                        </ul>
                    </nav>
                </div>
            )}
        </div>
    );
}
