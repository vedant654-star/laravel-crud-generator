import { configureStore } from '@reduxjs/toolkit';
import crudReducer from './crudSlice';

export const store = configureStore({
    reducer: {
        crud: crudReducer,
    },
    middleware: (getDefaultMiddleware) =>
        getDefaultMiddleware({
            serializableCheck: false,
        }),
});

export default store;
