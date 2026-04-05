import { createSlice, createAsyncThunk } from '@reduxjs/toolkit';
import { createCrudApi } from '@api/crudApi';

/**
 * Generic CRUD slice factory.
 * Usage: const { reducer, actions } = createCrudSlice('posts', '/posts');
 */
export function createCrudSlice(name, endpoint) {
    const api = createCrudApi(endpoint);

    const fetchAll   = createAsyncThunk(`${name}/fetchAll`,   async (params) => (await api.index(params)).data);
    const fetchOne   = createAsyncThunk(`${name}/fetchOne`,   async (id)     => (await api.show(id)).data);
    const createItem = createAsyncThunk(`${name}/create`,     async (data)   => (await api.store(data)).data);
    const updateItem = createAsyncThunk(`${name}/update`,     async ({ id, data }) => (await api.update(id, data)).data);
    const deleteItem = createAsyncThunk(`${name}/delete`,     async (id)     => { await api.destroy(id); return id; });

    const slice = createSlice({
        name,
        initialState: {
            items:    [],
            current:  null,
            meta:     null,
            loading:  false,
            error:    null,
        },
        reducers: {
            clearCurrent: (state) => { state.current = null; },
            clearError:   (state) => { state.error   = null; },
        },
        extraReducers: (builder) => {
            const pending  = (state) => { state.loading = true;  state.error = null; };
            const rejected = (state, action) => { state.loading = false; state.error = action.error.message; };

            builder
                .addCase(fetchAll.pending,   pending)
                .addCase(fetchAll.fulfilled,  (state, { payload }) => {
                    state.loading = false;
                    state.items   = payload.data?.data ?? payload.data ?? payload;
                    state.meta    = payload.data?.meta ?? null;
                })
                .addCase(fetchAll.rejected,  rejected)

                .addCase(fetchOne.pending,   pending)
                .addCase(fetchOne.fulfilled,  (state, { payload }) => {
                    state.loading = false;
                    state.current = payload.data ?? payload;
                })
                .addCase(fetchOne.rejected,  rejected)

                .addCase(createItem.pending,  pending)
                .addCase(createItem.fulfilled, (state, { payload }) => {
                    state.loading = false;
                    state.items.unshift(payload.data ?? payload);
                })
                .addCase(createItem.rejected, rejected)

                .addCase(updateItem.pending,  pending)
                .addCase(updateItem.fulfilled, (state, { payload }) => {
                    state.loading = false;
                    const updated = payload.data ?? payload;
                    const idx     = state.items.findIndex(i => i.id === updated.id);
                    if (idx !== -1) state.items[idx] = updated;
                    state.current = updated;
                })
                .addCase(updateItem.rejected, rejected)

                .addCase(deleteItem.pending,  pending)
                .addCase(deleteItem.fulfilled, (state, { payload: id }) => {
                    state.loading = false;
                    state.items   = state.items.filter(i => i.id !== id);
                })
                .addCase(deleteItem.rejected, rejected);
        },
    });

    return {
        reducer:  slice.reducer,
        actions:  { ...slice.actions, fetchAll, fetchOne, createItem, updateItem, deleteItem },
    };
}

// Default generic slice — override per-resource as needed
const { reducer, actions } = createCrudSlice('crud', '/api/resources');

export { actions };
export default reducer;
