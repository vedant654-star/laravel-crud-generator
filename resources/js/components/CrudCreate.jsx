import React from 'react';
import { useNavigate } from 'react-router-dom';
import { useCrud } from '@hooks/useCrud';
import { useForm } from '@hooks/useForm';
import FormWrapper from '@components/Form/FormWrapper';

/**
 * Auto-generated Create page for {{ modelName }}.
 * Endpoint : {{ apiEndpoint }}
 */
export default function {{ modelName }}Create() {

    const navigate  = useNavigate();
    const { create, loading } = useCrud('{{ apiEndpoint }}', false);
    const { formData, errors, handleChange, handleServerErrors } = useForm({
        {{ fieldList }}.reduce((acc, f) => ({ ...acc, [f]: '' }), {})
    });

    async function handleSubmit(e) {
        e.preventDefault();
        try {
            await create(formData);
            navigate('/{{ routePrefix }}');
        } catch (err) {
            handleServerErrors(err);
        }
    }

    return (
        <div>

            {/* Page Header */}
            <div className="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 className="fw-bold mb-0">Create {{ modelName }}</h4>
                    <small className="text-muted">Fill in the form below</small>
                </div>
                <a href="/{{ routePrefix }}" className="btn btn-secondary">
                    <i className="fas fa-arrow-left me-2" />Back
                </a>
            </div>

            <FormWrapper
                title="New {{ modelName }}"
                onSubmit={handleSubmit}
                loading={loading}
                submitLabel="Create {{ modelName }}"
                cancelHref="/{{ routePrefix }}"
            >
{{ formFields }}
            </FormWrapper>

        </div>
    );
}
