import React, { useEffect, useState } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import { createCrudApi } from '@api/crudApi';

/**
 * Auto-generated Show page for {{ modelName }}.
 * Endpoint : {{ apiEndpoint }}
 */
export default function {{ modelName }}Show() {

    const { id }    = useParams();
    const navigate  = useNavigate();
    const api       = createCrudApi('{{ apiEndpoint }}');

    const [record,  setRecord]  = useState(null);
    const [loading, setLoading] = useState(true);
    const [error,   setError]   = useState(null);
    const [deleting,setDeleting]= useState(false);

    useEffect(() => {
        api.show(id)
            .then(res  => setRecord(res.data?.data ?? res.data))
            .catch(()  => setError('Failed to load record.'))
            .finally(() => setLoading(false));
    }, [id]);

    async function handleDelete() {
        if (! window.confirm('Are you sure you want to delete this record?')) return;
        setDeleting(true);
        try {
            await api.destroy(id);
            navigate('/{{ routePrefix }}');
        } catch {
            setError('Failed to delete record.');
            setDeleting(false);
        }
    }

    if (loading) return (
        <div className="text-center py-5">
            <div className="spinner-border text-primary" role="status" />
        </div>
    );

    if (error) return (
        <div className="alert alert-danger">{error}</div>
    );

    return (
        <div>

            {/* Page Header */}
            <div className="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 className="fw-bold mb-0">{{ modelName }} Details</h4>
                    <small className="text-muted">Record #{id}</small>
                </div>
                <div className="d-flex gap-2">
                    <a href={`/{{ routePrefix }}/${id}/edit`} className="btn btn-warning">
                        <i className="fas fa-edit me-2" />Edit
                    </a>
                    <a href="/{{ routePrefix }}" className="btn btn-secondary">
                        <i className="fas fa-arrow-left me-2" />Back
                    </a>
                </div>
            </div>

            {/* Detail Card */}
            <div className="card shadow-sm">
                <div className="card-body">
                    {record && {{ fieldList }}.map(field => (
                        <div key={field} className="mb-3 pb-3 border-bottom">
                            <label className="text-uppercase fw-semibold text-muted small"
                                   style={{ letterSpacing: '0.06em', fontSize: '0.75rem' }}>
                                {field.replace(/_/g, ' ')}
                            </label>
                            <p className="mb-0 mt-1">{record[field] ?? <span className="text-muted">—</span>}</p>
                        </div>
                    ))}
                    <div className="mb-3 pb-3 border-bottom">
                        <label className="text-uppercase fw-semibold text-muted small"
                               style={{ letterSpacing: '0.06em', fontSize: '0.75rem' }}>Created At</label>
                        <p className="mb-0 mt-1">{record?.created_at ? new Date(record.created_at).toLocaleString() : '—'}</p>
                    </div>
                </div>
            </div>

            {/* Danger Zone */}
            <div className="card border-danger mt-4">
                <div className="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 className="text-danger mb-1">Delete {{ modelName }}</h6>
                        <small className="text-muted">This action cannot be undone.</small>
                    </div>
                    <button className="btn btn-danger" onClick={handleDelete} disabled={deleting}>
                        {deleting
                            ? <><span className="spinner-border spinner-border-sm me-2" />Deleting...</>
                            : <><i className="fas fa-trash me-2" />Delete</>
                        }
                    </button>
                </div>
            </div>

        </div>
    );
}
