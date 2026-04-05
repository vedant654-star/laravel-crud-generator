import React from 'react';

export default function TextareaField({ label, name, value, onChange, error, required = false, rows = 4, placeholder = '' }) {
    return (
        <div className="mb-3">
            {label && (
                <label htmlFor={name} className="form-label fw-medium">
                    {label} {required && <span className="text-danger">*</span>}
                </label>
            )}
            <textarea
                id={name}
                name={name}
                value={value ?? ''}
                onChange={onChange}
                rows={rows}
                placeholder={placeholder}
                className={`form-control ${error ? 'is-invalid' : ''}`}
            />
            {error && <div className="invalid-feedback">{error}</div>}
        </div>
    );
}
