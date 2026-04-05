import { useState, useEffect, useCallback } from 'react';
import { createCrudApi } from '@api/crudApi';

/**
 * Generic CRUD hook.
 * const { data, loading, error, create, update, remove, refresh } = useCrud('/posts');
 */
export function useCrud(endpoint, autoFetch = true) {
    const api = createCrudApi(endpoint);

    const [data,    setData]    = useState([]);
    const [meta,    setMeta]    = useState(null);
    const [loading, setLoading] = useState(false);
    const [error,   setError]   = useState(null);

    const fetch = useCallback(async (params = {}) => {
        setLoading(true);
        setError(null);
        try {
            const res = await api.index(params);
            setData(res.data.data?.data ?? res.data.data ?? res.data);
            setMeta(res.data.data?.meta ?? null);
        } catch (err) {
            setError(err.response?.data?.message ?? 'Failed to load data.');
        } finally {
            setLoading(false);
        }
    }, [endpoint]);

    const create = useCallback(async (payload) => {
        setLoading(true);
        setError(null);
        try {
            const res = await api.store(payload);
            await fetch();
            return res.data;
        } catch (err) {
            setError(err.response?.data?.message ?? 'Failed to create record.');
            throw err;
        } finally {
            setLoading(false);
        }
    }, [endpoint]);

    const update = useCallback(async (id, payload) => {
        setLoading(true);
        setError(null);
        try {
            const res = await api.update(id, payload);
            await fetch();
            return res.data;
        } catch (err) {
            setError(err.response?.data?.message ?? 'Failed to update record.');
            throw err;
        } finally {
            setLoading(false);
        }
    }, [endpoint]);

    const remove = useCallback(async (id) => {
        setLoading(true);
        setError(null);
        try {
            await api.destroy(id);
            setData(prev => prev.filter(item => item.id !== id));
        } catch (err) {
            setError(err.response?.data?.message ?? 'Failed to delete record.');
            throw err;
        } finally {
            setLoading(false);
        }
    }, [endpoint]);

    useEffect(() => {
        if (autoFetch) fetch();
    }, [autoFetch]);

    return { data, meta, loading, error, fetch, create, update, remove, refresh: fetch };
}

export default useCrud;
