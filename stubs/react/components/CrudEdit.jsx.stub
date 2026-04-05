import React, { useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useCrud } from '@hooks/useCrud';
import { useForm } from '@hooks/useForm';
import FormWrapper from '@components/Form/FormWrapper';
import { createCrudApi } from '@api/crudApi';

/**
 * Auto-generated Edit page for {{ modelName }}.
 * Endpoint : {{ apiEndpoint }}
 */
export default function {{ modelName }}Edit() {

    const { id }    = useParams();
    const navigate  = useNavigate();
    const api       = createCrudApi('{{ apiEndpoint }}');
    const { update, loading: saving } = useCrud('{{ apiEndpoint }}', false);

    const {
        formData, errors, loading, handleChange,
        populateForm, handleServerErrors
    } = useForm({});

    // Load existing record
    useEffect(() => {
        api.show(id).then(res => {
            const record = res.data?.data ?? res.data;
            populateForm(record);
        });
    }, [id]);

    async function handleSubmit(e) {
        e.preventDefault();
        try {
            await update(id, formData);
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
                    <h4 className="fw-bold mb-0">Edit {{ modelName }}</h4>
                    <small className="text-muted">Update the record below</small>
                </div>
                <a href="/{{ routePrefix }}" className="btn btn-secondary">
                    <i className="fas fa-arrow-left me-2" />Back
                </a>
            </div>

            <FormWrapper
                title="Edit {{ modelName }}"
                onSubmit={handleSubmit}
                loading={saving}
                submitLabel="Update {{ modelName }}"
                cancelHref="/{{ routePrefix }}"
            >
{{ formFields }}
            </FormWrapper>

        </div>
    );
}
