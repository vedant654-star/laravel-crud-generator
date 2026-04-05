import React from 'react';

export default function FormWrapper({ title, onSubmit, loading, children, submitLabel = 'Save', cancelHref = null }) {
    return (
        <div className="card shadow-sm">
            {title && (
                <div className="card-header bg-white py-3">
                    <h5 className="mb-0 fw-semibold">{title}</h5>
                </div>
            )}
            <div className="card-body">

                {/* Error alert slot */}
                <div id="form-error-slot"></div>

                <form onSubmit={onSubmit} noValidate>
                    {children}

                    <div className="d-flex gap-2 mt-4">
                        <button
                            type="submit"
                            className="btn btn-primary"
                            disabled={loading}
                        >
                            {loading
                                ? <><span className="spinner-border spinner-border-sm me-2" role="status" />Saving...</>
                                : <><i className="fas fa-save me-2" />{submitLabel}</>
                            }
                        </button>

                        {cancelHref && (
                            <a href={cancelHref} className="btn btn-light">
                                Cancel
                            </a>
                        )}
                    </div>
                </form>

            </div>
        </div>
    );
}
