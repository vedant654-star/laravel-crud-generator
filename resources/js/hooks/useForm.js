import { useState, useCallback } from 'react';

/**
 * Generic form hook with validation error handling.
 * const { formData, errors, handleChange, setFormData, resetForm, setErrors } = useForm({ title: '', body: '' });
 */
export function useForm(initialValues = {}) {
    const [formData, setFormData] = useState(initialValues);
    const [errors,   setErrors]   = useState({});

    const handleChange = useCallback((e) => {
        const { name, value, type, checked, files } = e.target;

        setFormData(prev => ({
            ...prev,
            [name]: type === 'checkbox' ? checked
                  : type === 'file'     ? files[0]
                  : value,
        }));

        // Clear error on change
        if (errors[name]) {
            setErrors(prev => {
                const next = { ...prev };
                delete next[name];
                return next;
            });
        }
    }, [errors]);

    const resetForm = useCallback(() => {
        setFormData(initialValues);
        setErrors({});
    }, [initialValues]);

    const populateForm = useCallback((data) => {
        setFormData(prev => ({ ...prev, ...data }));
    }, []);

    /**
     * Parse Laravel validation error response into { field: message } map.
     */
    const handleServerErrors = useCallback((err) => {
        const serverErrors = err?.response?.data?.errors;
        if (serverErrors) {
            const flat = {};
            Object.entries(serverErrors).forEach(([key, messages]) => {
                flat[key] = Array.isArray(messages) ? messages[0] : messages;
            });
            setErrors(flat);
        }
    }, []);

    return {
        formData,
        errors,
        handleChange,
        setFormData,
        setErrors,
        resetForm,
        populateForm,
        handleServerErrors,
    };
}

export default useForm;
