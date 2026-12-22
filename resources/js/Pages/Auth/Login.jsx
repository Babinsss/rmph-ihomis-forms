import { useState } from 'react';
import { Head, useForm } from '@inertiajs/react';
import { AlertCircleIcon, EyeIcon, EyeOffIcon, LockIcon } from '../../Components/Icons';

export default function Login() {
    const [showPassword, setShowPassword] = useState(false);
    const { data, setData, post, processing, errors, reset } = useForm({
        username: '',
        password: '',
        remember: false,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/login', {
            onFinish: () => reset('password'),
        });
    };

    const errorMessage = errors.username || errors.password;

    return (
        <>
            <Head title="Sign In" />
            <main className="auth-page">
                <section className="auth-card" aria-labelledby="login-heading">
                    <div className="auth-header">
                        <div className="auth-seals">
                            <img src="/assets/logo_capiz.jpg" alt="Province of Capiz" />
                            <img src="/assets/logo_rmph.jpg" alt="RMPH Official Seal" />
                        </div>
                        <h1 id="login-heading">RMPH Admitting Forms</h1>
                        <p>
                            Sign in with your admitting staff account to verify your identity on
                            all printed and exported admission forms.
                        </p>
                    </div>

                    <form className="auth-form" onSubmit={handleSubmit} noValidate>
                        {errorMessage && (
                            <div className="feedback-banner err" role="alert" style={{ marginTop: 0 }}>
                                <AlertCircleIcon size={15} />
                                <span>{errorMessage}</span>
                            </div>
                        )}

                        <div>
                            <label htmlFor="login-username">Username</label>
                            <input
                                id="login-username"
                                type="text"
                                autoComplete="username"
                                autoFocus
                                placeholder="e.g. malejaga"
                                value={data.username}
                                onChange={(e) => setData('username', e.target.value)}
                                required
                            />
                        </div>

                        <div>
                            <label htmlFor="login-password">Password</label>
                            <div className="password-wrap">
                                <input
                                    id="login-password"
                                    type={showPassword ? 'text' : 'password'}
                                    autoComplete="current-password"
                                    placeholder="Enter your password"
                                    value={data.password}
                                    onChange={(e) => setData('password', e.target.value)}
                                    required
                                />
                                <button
                                    type="button"
                                    className="password-toggle-btn"
                                    aria-label={showPassword ? 'Hide password' : 'Show password'}
                                    onClick={() => setShowPassword((prev) => !prev)}
                                >
                                    {showPassword ? <EyeOffIcon size={15} /> : <EyeIcon size={15} />}
                                </button>
                            </div>
                        </div>

                        <label className="checkbox-row">
                            <input
                                type="checkbox"
                                checked={data.remember}
                                onChange={(e) => setData('remember', e.target.checked)}
                            />
                            <span>Keep me signed in on this workstation</span>
                        </label>

                        <button
                            type="submit"
                            className="btn btn-primary auth-submit-btn"
                            disabled={processing}
                        >
                            <LockIcon size={14} />
                            <span>{processing ? 'Signing in...' : 'Sign In'}</span>
                        </button>
                    </form>

                    <footer className="auth-footer">
                        <span>Roxas Memorial Provincial Hospital</span>
                        <span>Read-only iHOMIS integration · Authorized staff only</span>
                    </footer>
                </section>
            </main>
        </>
    );
}
