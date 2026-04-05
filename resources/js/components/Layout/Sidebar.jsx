import React from 'react';
import { NavLink } from 'react-router-dom';

const navItems = [
    { label: 'Dashboard', to: '/dashboard', icon: 'fas fa-tachometer-alt' },
    // Add your resource nav items here:
    // { label: 'Posts', to: '/posts', icon: 'fas fa-file-alt' },
    // { label: 'Users', to: '/users', icon: 'fas fa-users' },
];

export default function Sidebar({ open }) {
    const width = open ? '260px' : '70px';

    return (
        <div className="d-flex flex-column position-fixed top-0 bottom-0 bg-dark text-white overflow-hidden"
             style={{ width, transition: 'width 250ms ease', zIndex: 100, paddingTop: '60px' }}>

            {/* Brand */}
            <div className="px-3 py-3 border-bottom border-secondary d-flex align-items-center gap-2">
                <i className="fas fa-th-large text-primary"></i>
                {open && <span className="fw-semibold text-truncate">Menu</span>}
            </div>

            {/* Nav Items */}
            <nav className="flex-grow-1 py-2 overflow-y-auto">
                {open && (
                    <small className="text-uppercase text-secondary px-3 d-block mb-1 mt-2"
                           style={{ fontSize: '0.7rem', letterSpacing: '0.08em' }}>
                        Management
                    </small>
                )}
                {navItems.map(({ label, to, icon }) => (
                    <NavLink
                        key={to}
                        to={to}
                        className={({ isActive }) =>
                            `d-flex align-items-center gap-2 px-3 py-2 text-decoration-none transition
                             ${isActive ? 'bg-primary text-white' : 'text-secondary'}`
                        }
                        style={{ fontSize: '0.9rem', whiteSpace: 'nowrap', overflow: 'hidden' }}
                    >
                        <i className={`${icon}`} style={{ width: 20, textAlign: 'center' }}></i>
                        {open && <span>{label}</span>}
                    </NavLink>
                ))}
            </nav>

            {/* Footer */}
            {open && (
                <div className="px-3 py-2 border-top border-secondary">
                    <small className="text-secondary opacity-50">Laravel &copy; {{ year }}</small>
                </div>
            )}
        </div>
    );
}
