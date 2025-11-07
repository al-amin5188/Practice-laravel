import React from 'react';
import { Inertia } from '@inertiajs/inertia';

export default function Dashboard({ user }) {
    const handleLogout = () => {
        Inertia.post('/logout');
    }

    return (
        <div>
            <h1>Dashboard</h1>
            <p>Welcome, {user.name}</p>
            <button onClick={handleLogout}>Logout</button>
        </div>
    );
}
