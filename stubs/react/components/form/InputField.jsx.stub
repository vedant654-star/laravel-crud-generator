import React from 'react';

export default function InputField({ label, name, type = 'text', value, onChange, error, required = false, placeholder = '' }) {
    return (
        <div className="mb-3">
            {label && (
                <label htmlFor={name} className="form-label fw-medium">
                    {label} {required && <span className="text-danger">*</span>}
                </label>
            )}
            <input
                type={type}
                id={name}
                name={name}
                value={value ?? ''}
                onChange={onChange}
                placeholder={placeholder}
                className={`form-control ${error ? 'is-invalid' : ''}`}
            />
            {error && <div className="invalid-feedback">{error}</div>}
        </div>
    );
}
