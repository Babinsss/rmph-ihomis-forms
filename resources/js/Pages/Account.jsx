import { Head, useForm, usePage } from '@inertiajs/react';
import AppTopbar from '../Components/AppTopbar';
import { AlertCircleIcon, CheckCircleIcon, LockIcon } from '../Components/Icons';

export default function Account() {
    const { auth, flash } = usePage().props;
    const user = auth?.user || {};

    const profileForm = useForm({
        username: user.username || '',
        email: user.email || '',
    });

    const passwordForm = useForm({
        current_password: '',
        password: '',
        password_confirmation: '',
    });

    const handleProfileSubmit = (e) => {
        e.preventDefault();
        profileForm.put('/account', {
            preserveScroll: true,
        });
    };

    const handlePasswordSubmit = (e) => {
        e.preventDefault();
        passwordForm.put('/account/password', {
            preserveScroll: true,
            onSuccess: () => passwordForm.reset(),
        });
    };

    return (
        <>
            <Head title="My Account" />
            <AppTopbar active="account" subtitle="Manage your login credentials and password" />

            <main className="page-shell">
                <div className="page-heading-row">
                    <div>
                        <h2>My Account</h2>
                        <p>
                            Update your username, email, or password. Your official printed name is
                            managed by the administrator so admission forms always reflect the
                            account on duty.
                        </p>
                    </div>
                </div>

                {flash?.success && (
                    <div className="feedback-banner ok page-banner" role="status">
                        <CheckCircleIcon size={15} />
                        <span>{flash.success}</span>
                    </div>
                )}
                {flash?.error && (
                    <div className="feedback-banner err page-banner" role="alert">
                        <AlertCircleIcon size={15} />
                        <span>{flash.error}</span>
                    </div>
                )}

                <div className="account-grid">
                    <section className="surface-card">
                        <h3>Account Details</h3>
                        <p className="card-desc">
                            Your username is used to sign in to the admitting console.
                        </p>

                        <div className="locked-identity-box">
                            <div className="locked-identity-top">
                                <LockIcon size={14} />
                                <span>Official Printed Name (Locked)</span>
                            </div>
                            <div className="locked-identity-name">{user.name}</div>
                            <div className="locked-identity-meta">
                                <span className={`role-badge ${user.role}`}>
                                    {user.role === 'admin' ? 'Administrator' : 'Admitting Clerk'}
                                </span>
                                <span>Contact an administrator to correct your legal name.</span>
                            </div>
                        </div>

                        <form className="stack-form" onSubmit={handleProfileSubmit}>
                            <div>
                                <label htmlFor="acct-username">Username</label>
                                <input
                                    id="acct-username"
                                    type="text"
                                    autoComplete="username"
                                    value={profileForm.data.username}
                                    onChange={(e) => profileForm.setData('username', e.target.value)}
                                />
                                {profileForm.errors.username && (
                                    <p className="field-error">{profileForm.errors.username}</p>
                                )}
                            </div>

                            <div>
                                <label htmlFor="acct-email">Email (Optional)</label>
                                <input
                                    id="acct-email"
                                    type="email"
                                    autoComplete="email"
                                    placeholder="name@hospital.gov.ph"
                                    value={profileForm.data.email}
                                    onChange={(e) => profileForm.setData('email', e.target.value)}
                                />
                                {profileForm.errors.email && (
                                    <p className="field-error">{profileForm.errors.email}</p>
                                )}
                            </div>

                            <div>
                                <button
                                    type="submit"
                                    className="btn btn-primary"
                                    disabled={profileForm.processing}
                                >
                                    {profileForm.processing ? 'Saving...' : 'Save Account Details'}
                                </button>
                            </div>
                        </form>
                    </section>

                    <section className="surface-card">
                        <h3>Change Password</h3>
                        <p className="card-desc">
                            Choose a personal password (minimum 6 characters) to replace the default
                            password.
                        </p>

                        <form className="stack-form" onSubmit={handlePasswordSubmit}>
                            <div>
                                <label htmlFor="acct-current-pw">Current Password</label>
                                <input
                                    id="acct-current-pw"
                                    type="password"
                                    autoComplete="current-password"
                                    value={passwordForm.data.current_password}
                                    onChange={(e) =>
                                        passwordForm.setData('current_password', e.target.value)
                                    }
                                />
                                {passwordForm.errors.current_password && (
                                    <p className="field-error">
                                        {passwordForm.errors.current_password}
                                    </p>
                                )}
                            </div>

                            <div>
                                <label htmlFor="acct-new-pw">New Password</label>
                                <input
                                    id="acct-new-pw"
                                    type="password"
                                    autoComplete="new-password"
                                    value={passwordForm.data.password}
                                    onChange={(e) =>
                                        passwordForm.setData('password', e.target.value)
                                    }
                                />
                                {passwordForm.errors.password && (
                                    <p className="field-error">{passwordForm.errors.password}</p>
                                )}
                            </div>

                            <div>
                                <label htmlFor="acct-confirm-pw">Confirm New Password</label>
                                <input
                                    id="acct-confirm-pw"
                                    type="password"
                                    autoComplete="new-password"
                                    value={passwordForm.data.password_confirmation}
                                    onChange={(e) =>
                                        passwordForm.setData(
                                            'password_confirmation',
                                            e.target.value,
                                        )
                                    }
                                />
                            </div>

                            <div>
                                <button
                                    type="submit"
                                    className="btn btn-primary"
                                    disabled={passwordForm.processing}
                                >
                                    {passwordForm.processing ? 'Updating...' : 'Update Password'}
                                </button>
                            </div>
                        </form>
                    </section>
                </div>
            </main>
        </>
    );
}
