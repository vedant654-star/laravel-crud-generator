import React from 'react';

export default function SelectField({ label, name, value, onChange, options = [], error, required = false, placeholder = 'Select...' }) {
    return (
        <div className="mb-3">
            {label && (
                <label htmlFor={name} className="form-label fw-medium">
                    {label} {required && <span className="text-danger">*</span>}
                </label>
            )}
            <select
                id={name}
                name={name}
                value={value ?? ''}
                onChange={onChange}
                className={`form-select ${error ? 'is-invalid' : ''}`}
            >
                <option value="">{placeholder}</option>
                {options.map(opt => (
                    <option key={opt.value} value={opt.value}>{opt.label}</option>
                ))}
            </select>
            {error && <div className="invalid-feedback">{error}</div>}
        </div>
    );
}
