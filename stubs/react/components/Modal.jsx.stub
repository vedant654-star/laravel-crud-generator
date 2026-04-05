import React, { useEffect, useRef } from 'react';

/**
 * Bootstrap 5 Modal wrapper.
 *
 * Props:
 *   open      : bool
 *   onClose   : () => void
 *   title     : string
 *   children  : ReactNode
 *   footer    : ReactNode (optional)
 *   size      : 'sm' | 'lg' | 'xl' | '' (default)
 */
export default function Modal({ open, onClose, title, children, footer, size = '' }) {
    const modalRef = useRef(null);
    const bsModal  = useRef(null);

    useEffect(() => {
        if (modalRef.current && window.bootstrap?.Modal) {
            bsModal.current = new window.bootstrap.Modal(modalRef.current, { backdrop: 'static' });

            modalRef.current.addEventListener('hidden.bs.modal', () => onClose?.());
        }
        return () => bsModal.current?.dispose();
    }, []);

    useEffect(() => {
        if (! bsModal.current) return;
        open ? bsModal.current.show() : bsModal.current.hide();
    }, [open]);

    return (
        <div className="modal fade" ref={modalRef} tabIndex="-1" aria-modal="true" role="dialog">
            <div className={`modal-dialog modal-dialog-centered ${size ? `modal-${size}` : ''}`}>
                <div className="modal-content shadow">

                    {/* Header */}
                    <div className="modal-header border-bottom py-3">
                        <h5 className="modal-title fw-semibold">{title}</h5>
                        <button type="button" className="btn-close" onClick={onClose} aria-label="Close" />
                    </div>

                    {/* Body */}
                    <div className="modal-body">
                        {children}
                    </div>

                    {/* Footer */}
                    {footer && (
                        <div className="modal-footer border-top py-2">
                            {footer}
                        </div>
                    )}

                </div>
            </div>
        </div>
    );
}
