import React from 'react';

export default function Navbar({ onToggleSidebar }) {
    return (
        <nav className="navbar navbar-expand-lg shadow-sm fixed-top bg-primary px-4"
             style={{ height: '60px' }}>

            <button className="btn btn-link text-white p-0 me-3" onClick={onToggleSidebar}>
                <i className="fas fa-bars fs-5"></i>
            </button>

            <span className="navbar-brand text-white fw-bold mb-0">Laravel</span>

            <div className="ms-auto d-flex align-items-center gap-3">

                {/* Notifications */}
                <button className="btn btn-link text-white p-0 position-relative">
                    <i className="fas fa-bell fs-5"></i>
                    <span className="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                          style={{ fontSize: '0.6rem' }}>3</span>
                </button>

                {/* User Menu */}
                <div className="dropdown">
                    <button className="btn btn-link text-white p-0 d-flex align-items-center gap-2"
                            data-bs-toggle="dropdown">
                        <div className="rounded-circle bg-white bg-opacity-25 d-flex align-items-center
                                        justify-content-center text-white fw-bold"
                             style={{ width: 34, height: 34, fontSize: '0.85rem' }}>
                            A
                        </div>
                        <i className="fas fa-chevron-down small"></i>
                    </button>
                    <ul className="dropdown-menu dropdown-menu-end shadow">
                        <li><h6 className="dropdown-header">My Account</h6></li>
                        <li><hr className="dropdown-divider" /></li>
                        <li><a className="dropdown-item" href="#">Profile</a></li>
                        <li><a className="dropdown-item" href="#">Settings</a></li>
                        <li><hr className="dropdown-divider" /></li>
                        <li>
                            <form method="POST" action="/logout">
                                <input type="hidden" name="_token"
                                       value={document.querySelector('meta[name="csrf-token"]')?.content} />
                                <button type="submit" className="dropdown-item text-danger">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>

            </div>
        </nav>
    );
}
