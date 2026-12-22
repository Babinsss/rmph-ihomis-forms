import { useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import AppTopbar from '../../Components/AppTopbar';

function formatDateTime(iso) {
    if (!iso) return '—';
    const d = new Date(iso);
    if (Number.isNaN(d.getTime())) return iso;
    return d.toLocaleString('en-PH', {
        year: 'numeric',
        month: 'short',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
    });
}

function actionBadgeClass(action) {
    if (action === 'login_failed') return 'err';
    if (action === 'export_xlsx' || action === 'print_packet' || action === 'print_single') {
        return 'teal';
    }
    if (action.startsWith('staff_')) return 'amber';
    if (action === 'login' || action === 'logout') return 'primary';
    return 'neutral';
}

export default function AuditLogs({ logs, filters = {}, staffList = [], actions = {} }) {
    const [form, setForm] = useState({
        action: filters.action || '',
        user_id: filters.user_id || '',
        hospital_number: filters.hospital_number || '',
        date_from: filters.date_from || '',
        date_to: filters.date_to || '',
    });

    const applyFilters = (e) => {
        e.preventDefault();
        const params = {};
        Object.entries(form).forEach(([k, v]) => {
            if (String(v || '').trim()) params[k] = String(v).trim();
        });
        router.get('/admin/audit-logs', params, { preserveState: true, preserveScroll: true });
    };

    const resetFilters = () => {
        const empty = { action: '', user_id: '', hospital_number: '', date_from: '', date_to: '' };
        setForm(empty);
        router.get('/admin/audit-logs', {}, { preserveState: false });
    };

    const rows = logs?.data || [];

    return (
        <>
            <Head title="Audit Log" />
            <AppTopbar
                active="audit"
                subtitle="Administrator · Track logins, lookups, prints, and exports"
            />

            <main className="page-shell">
                <div className="page-heading-row">
                    <div>
                        <h2>Audit Log</h2>
                        <p>
                            Activity history stored in the separate application MySQL database.
                            Showing {logs?.total ?? rows.length} matching{' '}
                            {(logs?.total ?? rows.length) === 1 ? 'record' : 'records'}.
                        </p>
                    </div>
                </div>

                <section className="surface-card" style={{ marginBottom: '16px' }}>
                    <form className="filter-bar" onSubmit={applyFilters}>
                        <div>
                            <label htmlFor="flt-action">Action</label>
                            <select
                                id="flt-action"
                                value={form.action}
                                onChange={(e) => setForm((p) => ({ ...p, action: e.target.value }))}
                            >
                                <option value="">All actions</option>
                                {Object.entries(actions).map(([key, label]) => (
                                    <option key={key} value={key}>
                                        {label}
                                    </option>
                                ))}
                            </select>
                        </div>

                        <div>
                            <label htmlFor="flt-staff">Staff Member</label>
                            <select
                                id="flt-staff"
                                value={form.user_id}
                                onChange={(e) =>
                                    setForm((p) => ({ ...p, user_id: e.target.value }))
                                }
                            >
                                <option value="">All staff</option>
                                {staffList.map((s) => (
                                    <option key={s.id} value={s.id}>
                                        {s.name} (@{s.username})
                                    </option>
                                ))}
                            </select>
                        </div>

                        <div>
                            <label htmlFor="flt-hosp">Hospital No.</label>
                            <input
                                id="flt-hosp"
                                type="text"
                                className="tabular"
                                placeholder="e.g. 131506"
                                value={form.hospital_number}
                                onChange={(e) =>
                                    setForm((p) => ({ ...p, hospital_number: e.target.value }))
                                }
                            />
                        </div>

                        <div>
                            <label htmlFor="flt-from">From</label>
                            <input
                                id="flt-from"
                                type="date"
                                className="tabular"
                                value={form.date_from}
                                onChange={(e) =>
                                    setForm((p) => ({ ...p, date_from: e.target.value }))
                                }
                            />
                        </div>

                        <div>
                            <label htmlFor="flt-to">To</label>
                            <input
                                id="flt-to"
                                type="date"
                                className="tabular"
                                value={form.date_to}
                                onChange={(e) =>
                                    setForm((p) => ({ ...p, date_to: e.target.value }))
                                }
                            />
                        </div>

                        <div className="filter-actions">
                            <button type="submit" className="btn btn-primary">
                                Filter
                            </button>
                            <button
                                type="button"
                                className="btn btn-secondary"
                                onClick={resetFilters}
                            >
                                Reset
                            </button>
                        </div>
                    </form>
                </section>

                <section className="surface-card table-card">
                    <div className="table-scroll">
                        <table className="data-table">
                            <thead>
                                <tr>
                                    <th>Date &amp; Time</th>
                                    <th>Staff</th>
                                    <th>Action</th>
                                    <th>Hospital No.</th>
                                    <th>Patient</th>
                                    <th>Details</th>
                                    <th>IP</th>
                                </tr>
                            </thead>
                            <tbody>
                                {rows.length === 0 ? (
                                    <tr>
                                        <td colSpan={7} className="table-empty">
                                            No audit events match the selected filters.
                                        </td>
                                    </tr>
                                ) : (
                                    rows.map((row) => (
                                        <tr key={row.id}>
                                            <td className="tabular cell-nowrap">
                                                {formatDateTime(row.created_at)}
                                            </td>
                                            <td>
                                                <div className="cell-strong">{row.staff_name}</div>
                                                {row.username && (
                                                    <div className="cell-sub tabular">
                                                        @{row.username}
                                                    </div>
                                                )}
                                            </td>
                                            <td>
                                                <span
                                                    className={`action-badge ${actionBadgeClass(row.action)}`}
                                                >
                                                    {actions[row.action] || row.action}
                                                </span>
                                            </td>
                                            <td className="tabular">{row.hospital_number || '—'}</td>
                                            <td>{row.patient_name || '—'}</td>
                                            <td className="cell-details">{row.details || '—'}</td>
                                            <td className="tabular cell-sub">
                                                {row.ip_address || '—'}
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>

                    {logs?.links && logs.links.length > 3 && (
                        <div className="pagination-bar">
                            <span className="cell-sub tabular">
                                Page {logs.current_page} of {logs.last_page}
                            </span>
                            <div className="pagination-links">
                                {logs.links.map((link, idx) =>
                                    link.url ? (
                                        <Link
                                            key={idx}
                                            href={link.url}
                                            preserveScroll
                                            className={`page-link${link.active ? ' active' : ''}`}
                                            dangerouslySetInnerHTML={{ __html: link.label }}
                                        />
                                    ) : (
                                        <span
                                            key={idx}
                                            className="page-link disabled"
                                            dangerouslySetInnerHTML={{ __html: link.label }}
                                        />
                                    ),
                                )}
                            </div>
                        </div>
                    )}
                </section>
            </main>
        </>
    );
}
