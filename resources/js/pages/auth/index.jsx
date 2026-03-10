import React, { useEffect, useState } from 'react';

export default function RootAuthIndex() {
    const pageTitle = 'Login - HRIS';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [saving, setSaving] = useState(false);
    const [error, setError] = useState('');
    const [form, setForm] = useState({
        username: '',
        password: '',
        remember: false,
    });

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    const onChange = (e) => {
        const { name, value, type, checked } = e.target;
        setForm((prev) => ({ ...prev, [name]: type === 'checkbox' ? checked : value }));
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        setError('');

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('username', form.username || '');
        payload.append('password', form.password || '');
        if (form.remember) payload.append('remember', '1');

        try {
            const res = await fetch('/login', {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (res.ok) {
                window.location.href = '/dashboard';
                return;
            }

            setError('The provided credentials do not match our records.');
        } catch (err) {
            console.error(err);
            setError('Unable to sign in right now.');
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="bg-light min-vh-100 d-flex align-items-center">
            <div className="container">
                <div className="row justify-content-center">
                    <div className="col-md-5">
                        <div className="card shadow border-0 rounded-3 overflow-hidden">
                            <div className="card-body p-5">
                                <div className="text-center mb-4">
                                    <img
                                        src="/images/logo.png"
                                        alt="HRIS"
                                        className="login-logo mb-2"
                                        onError={(e) => {
                                            e.currentTarget.style.display = 'none';
                                        }}
                                    />
                                    <h4 className="mt-1">Human Resource Information System</h4>
                                    <p className="text-muted">Sign in to your account</p>
                                </div>

                                {error ? <div className="alert alert-danger">{error}</div> : null}

                                <form method="POST" action="/login" onSubmit={onSubmit}>
                                    <input type="hidden" name="_token" value={csrfToken} />
                                    <div className="mb-3">
                                        <label className="form-label" htmlFor="username">Username</label>
                                        <input
                                            id="username"
                                            type="text"
                                            name="username"
                                            className="form-control form-control-lg"
                                            value={form.username}
                                            onChange={onChange}
                                            required
                                            autoFocus
                                        />
                                    </div>
                                    <div className="mb-4">
                                        <label className="form-label" htmlFor="password">Password</label>
                                        <input
                                            id="password"
                                            type="password"
                                            name="password"
                                            className="form-control form-control-lg"
                                            value={form.password}
                                            onChange={onChange}
                                            required
                                        />
                                    </div>
                                    <div className="mb-3 form-check">
                                        <input
                                            type="checkbox"
                                            name="remember"
                                            className="form-check-input"
                                            id="remember"
                                            checked={form.remember}
                                            onChange={onChange}
                                        />
                                        <label className="form-check-label" htmlFor="remember">Remember me</label>
                                    </div>
                                    <button type="submit" className="btn btn-primary btn-lg w-100" disabled={saving}>
                                        {saving ? 'Signing in...' : 'Sign In'}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}
