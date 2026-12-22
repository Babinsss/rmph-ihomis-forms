import { useState } from 'react';
import { Head, router, useForm, usePage } from '@inertiajs/react';
import AppTopbar from '../../Components/AppTopbar';
import { AlertCircleIcon, CheckCircleIcon, PlusIcon } from '../../Components/Icons';

export default function Staff({ staff = [], defaultPassword = 'rmph2026' }) {
    const { auth, flash } = usePage().props;
    const currentUserId = auth?.user?.id;

    const [showCreate, setShowCreate] = useState(false);
    const [editing, setEditing] = useState(null);

    const createForm = useForm({
        name: '',
        username: '',
        email: '',
        role: 'clerk',
        password: '',
    });

    const editForm = useForm({
        name: '',
        username: '',
        email: '',
        role: 'clerk',
    });

    const openEdit = (member) => {
        setEditing(member);
        editForm.setData({
            name: member.name || '',
            username: member.username || '',
            email: member.email || '',
            role: member.role || 'clerk',
        });
        editForm.clearErrors();
    };

    const handleCreate = (e) => {
        e.preventDefault();
        createForm.post('/admin/staff', {
            preserveScroll: true,
            onSuccess: () => {
                createForm.reset();
                setShowCreate(false);
            },
        });
    };

    const handleEdit = (e) => {
        e.preventDefault();
        if (!editing) return;
        editForm.put(`/admin/staff/${editing.id}`, {
            preserveScroll: true,
            onSuccess: () => setEditing(null),
        });
    };

    const handleResetPassword = (member) => {
        if (
            !window.confirm(
                `Reset password for ${member.name} (@${member.username}) back to "${defaultPassword}"?`,
            )
        ) {
            return;
        }
        router.post(`/admin/staff/${member.id}/reset-password`, {}, { preserveScroll: true });
    };

    const handleToggleActive = (member) => {
        const verb = member.is_active ? 'deactivate' : 'reactivate';
        if (!window.confirm(`${verb.charAt(0).toUpperCase() + verb.slice(1)} ${member.name}?`)) {
            return;
        }
        router.patch(`/admin/staff/${member.id}/toggle-active`, {}, { preserveScroll: true });
    };

    return (
        <>
            <Head title="Staff Accounts" />
            <AppTopbar active="staff" subtitle="Administrator · Manage admitting staff accounts" />

            <main className="page-shell">
                <div className="page-heading-row">
                    <div>
                        <h2>Staff Accounts</h2>
                        <p>
                            Add, edit, reset passwords, or deactivate admitting staff accounts.
                            Default password for new or reset accounts is{' '}
                            <code className="inline-code">{defaultPassword}</code>.
                        </p>
                    </div>
                    <button
                        type="button"
                        className="btn btn-primary"
                        onClick={() => setShowCreate((prev) => !prev)}
                    >
                        <PlusIcon size={15} />
                        <span>{showCreate ? 'Close Form' : 'Add Staff Account'}</span>
                    </button>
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

                {showCreate && (
                    <section className="surface-card" style={{ marginBottom: '18px' }}>
                        <h3>New Staff Account</h3>
                        <p className="card-desc">
                            Leave the password field blank to use the default password (
                            <code className="inline-code">{defaultPassword}</code>).
                        </p>
                        <form className="inline-admin-grid" onSubmit={handleCreate}>
                            <div>
                                <label htmlFor="new-name">Official Full Name</label>
                                <input
                                    id="new-name"
                                    type="text"
                                    placeholder="e.g. JUAN S. DELA CRUZ"
                                    value={createForm.data.name}
                                    onChange={(e) => createForm.setData('name', e.target.value)}
                                />
                                {createForm.errors.name && (
                                    <p className="field-error">{createForm.errors.name}</p>
                                )}
                            </div>
                            <div>
                                <label htmlFor="new-username">Username</label>
                                <input
                                    id="new-username"
                                    type="text"
                                    placeholder="e.g. jdelacruz"
                                    value={createForm.data.username}
                                    onChange={(e) => createForm.setData('username', e.target.value)}
                                />
                                {createForm.errors.username && (
                                    <p className="field-error">{createForm.errors.username}</p>
                                )}
                            </div>
                            <div>
                                <label htmlFor="new-email">Email (Optional)</label>
                                <input
                                    id="new-email"
                                    type="email"
                                    placeholder="Optional"
                                    value={createForm.data.email}
                                    onChange={(e) => createForm.setData('email', e.target.value)}
                                />
                                {createForm.errors.email && (
                                    <p className="field-error">{createForm.errors.email}</p>
                                )}
                            </div>
                            <div>
                                <label htmlFor="new-role">Role</label>
                                <select
                                    id="new-role"
                                    value={createForm.data.role}
                                    onChange={(e) => createForm.setData('role', e.target.value)}
                                >
                                    <option value="clerk">Admitting Clerk</option>
                                    <option value="admin">Administrator</option>
                                </select>
                            </div>
                            <div>
                                <label htmlFor="new-pw">Password (Optional)</label>
                                <input
                                    id="new-pw"
                                    type="password"
                                    placeholder={`Default: ${defaultPassword}`}
                                    value={createForm.data.password}
                                    onChange={(e) => createForm.setData('password', e.target.value)}
                                />
                                {createForm.errors.password && (
                                    <p className="field-error">{createForm.errors.password}</p>
                                )}
                            </div>
                            <div className="inline-admin-actions">
                                <button
                                    type="submit"
                                    className="btn btn-success"
                                    disabled={createForm.processing}
                                >
                                    {createForm.processing ? 'Creating...' : 'Create Account'}
                                </button>
                                <button
                                    type="button"
                                    className="btn btn-secondary"
                                    onClick={() => {
                                        createForm.reset();
                                        createForm.clearErrors();
                                        setShowCreate(false);
                                    }}
                                >
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </section>
                )}

                {editing && (
                    <div
                        className="modal-backdrop"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="edit-staff-title"
                    >
                        <div className="modal-card">
                            <h3 id="edit-staff-title">Edit Staff Account</h3>
                            <p className="card-desc">
                                Changes to the official name apply to future forms and exports.
                            </p>
                            <form className="stack-form" onSubmit={handleEdit}>
                                <div>
                                    <label htmlFor="edit-name">Official Full Name</label>
                                    <input
                                        id="edit-name"
                                        type="text"
                                        value={editForm.data.name}
                                        onChange={(e) => editForm.setData('name', e.target.value)}
                                    />
                                    {editForm.errors.name && (
                                        <p className="field-error">{editForm.errors.name}</p>
                                    )}
                                </div>
                                <div>
                                    <label htmlFor="edit-username">Username</label>
                                    <input
                                        id="edit-username"
                                        type="text"
                                        value={editForm.data.username}
                                        onChange={(e) =>
                                            editForm.setData('username', e.target.value)
                                        }
                                    />
                                    {editForm.errors.username && (
                                        <p className="field-error">{editForm.errors.username}</p>
                                    )}
                                </div>
                                <div>
                                    <label htmlFor="edit-email">Email (Optional)</label>
                                    <input
                                        id="edit-email"
                                        type="email"
                                        value={editForm.data.email}
                                        onChange={(e) => editForm.setData('email', e.target.value)}
                                    />
                                    {editForm.errors.email && (
                                        <p className="field-error">{editForm.errors.email}</p>
                                    )}
                                </div>
                                <div>
                                    <label htmlFor="edit-role">Role</label>
                                    <select
                                        id="edit-role"
                                        value={editForm.data.role}
                                        onChange={(e) => editForm.setData('role', e.target.value)}
                                    >
                                        <option value="clerk">Admitting Clerk</option>
                                        <option value="admin">Administrator</option>
                                    </select>
                                    {editForm.errors.role && (
                                        <p className="field-error">{editForm.errors.role}</p>
                                    )}
                                </div>
                                <div className="modal-actions">
                                    <button
                                        type="button"
                                        className="btn btn-secondary"
                                        onClick={() => setEditing(null)}
                                    >
                                        Cancel
                                    </button>
                                    <button
                                        type="submit"
                                        className="btn btn-primary"
                                        disabled={editForm.processing}
                                    >
                                        {editForm.processing ? 'Saving...' : 'Save Changes'}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                )}

                <section className="surface-card table-card">
                    <div className="table-scroll">
                        <table className="data-table">
                            <thead>
                                <tr>
                                    <th>Official Name</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th style={{ textAlign: 'right' }}>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {staff.length === 0 ? (
                                    <tr>
                                        <td colSpan={6} className="table-empty">
                                            No staff accounts found.
                                        </td>
                                    </tr>
                                ) : (
                                    staff.map((member) => (
                                        <tr
                                            key={member.id}
                                            className={member.is_active ? '' : 'row-inactive'}
                                        >
                                            <td className="cell-strong">
                                                {member.name}
                                                {member.id === currentUserId && (
                                                    <span className="you-tag">You</span>
                                                )}
                                            </td>
                                            <td className="tabular">@{member.username}</td>
                                            <td>{member.email || '—'}</td>
                                            <td>
                                                <span className={`role-badge ${member.role}`}>
                                                    {member.role === 'admin' ? 'Admin' : 'Clerk'}
                                                </span>
                                            </td>
                                            <td>
                                                <span
                                                    className={`state-badge ${member.is_active ? 'active' : 'inactive'}`}
                                                >
                                                    {member.is_active ? 'Active' : 'Inactive'}
                                                </span>
                                            </td>
                                            <td>
                                                <div className="row-actions">
                                                    <button
                                                        type="button"
                                                        className="btn-xs"
                                                        onClick={() => openEdit(member)}
                                                    >
                                                        Edit
                                                    </button>
                                                    <button
                                                        type="button"
                                                        className="btn-xs"
                                                        onClick={() => handleResetPassword(member)}
                                                    >
                                                        Reset PW
                                                    </button>
                                                    <button
                                                        type="button"
                                                        className={`btn-xs${member.is_active ? ' danger' : ' success'}`}
                                                        disabled={member.id === currentUserId}
                                                        onClick={() => handleToggleActive(member)}
                                                    >
                                                        {member.is_active
                                                            ? 'Deactivate'
                                                            : 'Activate'}
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>
                </section>
            </main>
        </>
    );
}
