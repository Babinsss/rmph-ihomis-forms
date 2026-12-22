import { Link, router, usePage } from '@inertiajs/react';
import { ClipboardListIcon, LogOutIcon, ShieldIcon, UserIcon } from './Icons';

export default function AppTopbar({ active = 'console', subtitle, rightSlot = null }) {
    const { auth } = usePage().props;
    const user = auth?.user;
    const isAdmin = user?.role === 'admin';

    const handleLogout = () => {
        router.post('/logout');
    };

    return (
        <header className="topbar no-print">
            <div className="topbar-inner">
                <Link href="/" className="topbar-brand topbar-brand-link">
                    <div className="topbar-seal-wrap">
                        <img src="/assets/logo_rmph.jpg" alt="RMPH Official Seal" />
                    </div>
                    <div>
                        <h1>Roxas Memorial Provincial Hospital</h1>
                        <p>
                            {subtitle ||
                                'Admitting Forms System · Read-Only iHOMIS Auto-Fill (RMH-ADS-F01, F02, F04–F07, F11)'}
                        </p>
                    </div>
                </Link>

                <div className="topbar-meta">
                    {rightSlot}
                    <nav className="topbar-nav" aria-label="Primary navigation">
                        <Link
                            href="/"
                            className={`nav-pill${active === 'console' ? ' active' : ''}`}
                        >
                            Console
                        </Link>
                        {isAdmin && (
                            <>
                                <Link
                                    href="/admin/staff"
                                    className={`nav-pill${active === 'staff' ? ' active' : ''}`}
                                >
                                    <ShieldIcon size={13} />
                                    <span>Staff</span>
                                </Link>
                                <Link
                                    href="/admin/audit-logs"
                                    className={`nav-pill${active === 'audit' ? ' active' : ''}`}
                                >
                                    <ClipboardListIcon size={13} />
                                    <span>Audit Log</span>
                                </Link>
                            </>
                        )}
                        <Link
                            href="/account"
                            className={`nav-pill${active === 'account' ? ' active' : ''}`}
                            title={user ? `${user.name} (@${user.username})` : 'My Account'}
                        >
                            <UserIcon size={13} />
                            <span>Account</span>
                        </Link>
                        <button
                            type="button"
                            className="nav-pill nav-pill-logout"
                            onClick={handleLogout}
                        >
                            <LogOutIcon size={13} />
                            <span>Sign Out</span>
                        </button>
                    </nav>
                </div>
            </div>
        </header>
    );
}
