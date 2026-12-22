import { useMemo, useState } from 'react';
import { Head } from '@inertiajs/react';
import BilingualRightsForm from '../Components/Forms/BilingualRightsForm';
import FormF01 from '../Components/Forms/FormF01';
import FormF02 from '../Components/Forms/FormF02';
import FormF04 from '../Components/Forms/FormF04';
import FormF07 from '../Components/Forms/FormF07';
import FormF11 from '../Components/Forms/FormF11';
import FormGeneralConsent from '../Components/Forms/FormGeneralConsent';
import {
    AlertCircleIcon,
    CheckCircleIcon,
    ClearIcon,
    FileSpreadsheetIcon,
    PrinterIcon,
    SearchIcon,
    UserCheckIcon,
} from '../Components/Icons';
import { F05_ITEMS, F06_ITEMS } from '../data/bilingualForms';
import {
    buildInlineName,
    formatLastNameWithSuffix,
    formatSlashDate,
    parseDateParts,
} from '../utils/formatters';

const TABS = [
    { key: 'ALL', label: 'All Forms (8)', desc: 'All 8 RMH-ADS Sheets' },
    { key: 'F01', label: 'F01 Info Sheet', desc: 'RMH-ADS-F01 · Patient Information Sheet' },
    {
        key: 'GENERAL_CONSENT',
        label: 'General Consent',
        desc: 'Information Registration & General Consent',
    },
    { key: 'F04', label: 'F04 Consent', desc: 'RMH-ADS-F04 · Consent for Admission' },
    { key: 'F05', label: "F05 Patient's Right", desc: "RMH-ADS-F05 · Patient's Right" },
    { key: 'F06', label: 'F06 Responsibilities', desc: "RMH-ADS-F06 · Patient's Responsibilities" },
    { key: 'F07', label: 'F07 Alternatibo', desc: 'RMH-ADS-F07 · Alternatibo nga Akomodasyon' },
    { key: 'F11', label: 'F11 Pagdulog', desc: 'RMH-ADS-F11 · Kasugtanan sa Pagdulog' },
    { key: 'F02', label: 'F02 Hospital Card', desc: "RMH-ADS-F02 · Patient's Hospital Card" },
];

const EMPTY_PATIENT = {
    hospitalNumber: '',
    caseNumber: '',
    lastName: '',
    firstName: '',
    middleName: '',
    suffix: '',
    cardName: '',
    age: '',
    sex: '',
    civilStatus: '',
    wardRoom: '',
    birthDate: '',
    birthDateCard: '',
    birthPlace: '',
    nationality: '',
    religion: '',
    spouseName: '',
    fatherName: '',
    fatherAddress: '',
    motherName: '',
    motherAddress: '',
    addressStreet: '',
    addressBarangay: '',
    addressCity: '',
    addressProvince: '',
    permanentAddress: '',
};

const EMPTY_F01_MANUAL = {
    contactNumber: '',
    idPresented: '',
    occupation: '',
    employerName: '',
    employerAddress: '',
    employerContact: '',
    fatherOccupation: '',
    motherOccupation: '',
    healthInsurance: '',
    informantName: '',
    informantRelation: '',
    informantAddress: '',
    forAdmissionDate: '',
    forAdmissionTime: '',
    forAdmissionWard: '',
    forAdmissionRemarks: '',
    forAdmissionDiagnosis: '',
    forAdmissionRod: '',
    forAdmissionConsultant: '',
    forAdmissionErNurse: '',
};

const ADMITTING_STAFF_OPTIONS = [
    { value: 'MARY ROSE A. ALEJAGA', label: 'MARY ROSE A. ALEJAGA' },
    { value: 'ROGIE R. BABELA', label: 'ROGIE R. BABELA' },
    { value: 'LIGAYA G. ALBALADEJO', label: 'LIGAYA G. ALBALADEJO' },
    { value: 'DIOSA V. ALEJANDRO', label: 'DIOSA V. ALEJANDRO' },
    { value: 'PRENCEES L. DALIVA', label: 'PRENCEES L. DALIVA' },
    { value: 'JULIO A. MEDINA JR.', label: 'JULIO A. MEDINA JR. (REG)' },
];

function mapPatientRecord(p) {
    if (!p) {
        return { ...EMPTY_PATIENT };
    }

    return {
        hospitalNumber: p.hospital_number || '',
        caseNumber: p.case_number || '',
        lastName: p.last_name || '',
        firstName: p.first_name || '',
        middleName: p.middle_name || '',
        suffix: p.suffix || '',
        cardName: p.card_name || '',
        age: p.age || '',
        sex: p.sex || '',
        civilStatus: p.civil_status || '',
        wardRoom: p.ward_room || '',
        birthDate: p.birth_date || '',
        birthDateCard: p.birth_date_card || '',
        birthPlace: p.birth_place || '',
        nationality: p.nationality || '',
        religion: p.religion || '',
        spouseName: p.spouse_name || '',
        fatherName: p.father_name || '',
        fatherAddress: p.father_address || '',
        motherName: p.mother_name || '',
        motherAddress: p.mother_address || '',
        addressStreet: p.address_street || '',
        addressBarangay: p.address_barangay || '',
        addressCity: p.address_city || '',
        addressProvince: p.address_province || '',
        permanentAddress: p.permanent_address || '',
    };
}

export default function Home({
    defaultAddress = 'RMPH',
    defaultStretcher = 'STRETCHER/BENCH',
    initialHealth,
    demoPatients = [],
}) {
    const [activeTab, setActiveTab] = useState('ALL');
    const [searchQuery, setSearchQuery] = useState('');
    const [feedback, setFeedback] = useState({ message: '', isError: false, visible: false });
    const [isSearching, setIsSearching] = useState(false);
    const [isExporting, setIsExporting] = useState(false);
    const [health] = useState(
        initialHealth || {
            status: 'ok',
            db_mode: 'demo',
            db_connected: true,
            message: 'Checking iHOMIS...',
        },
    );

    const [patient, setPatient] = useState(() => mapPatientRecord(demoPatients[0] || null));
    const [isCustomStaff, setIsCustomStaff] = useState(false);
    const [desk, setDesk] = useState(() => ({
        admittingStaff: ADMITTING_STAFF_OPTIONS[0].value,
        admissionDate: new Date().toISOString().slice(0, 10),
        hospitalAddress: defaultAddress,
        stretcherLocation: defaultStretcher,
        guardian: '',
    }));
    const [f01Manual, setF01Manual] = useState({ ...EMPTY_F01_MANUAL });

    const dateParts = useMemo(() => parseDateParts(desk.admissionDate), [desk.admissionDate]);

    const boundPatient = useMemo(() => {
        const last = patient.lastName.trim().toUpperCase();
        const first = patient.firstName.trim().toUpperCase();
        const middle = patient.middleName.trim().toUpperCase();
        const suffix = patient.suffix.trim().toUpperCase();
        const lastWithSuffix = formatLastNameWithSuffix(last, suffix);
        const inlineName = buildInlineName(first, middle, last, suffix);
        return {
            hospitalNumber: patient.hospitalNumber.trim(),
            caseNumber: patient.caseNumber.trim().toUpperCase(),
            lastName: lastWithSuffix,
            firstName: first,
            middleName: middle,
            suffix,
            wardRoom: patient.wardRoom.trim().toUpperCase(),
            age: patient.age.trim().toUpperCase(),
            sex: patient.sex.trim().toUpperCase(),
            civilStatus: patient.civilStatus.trim().toUpperCase(),
            birthDate: patient.birthDate.trim(),
            birthDateSlash: formatSlashDate(patient.birthDate),
            birthDateCard: patient.birthDateCard.trim(),
            birthPlace: patient.birthPlace.trim().toUpperCase(),
            nationality: patient.nationality.trim().toUpperCase(),
            religion: patient.religion.trim().toUpperCase(),
            spouseName: patient.spouseName.trim().toUpperCase(),
            fatherName: patient.fatherName.trim().toUpperCase(),
            fatherAddress: patient.fatherAddress.trim().toUpperCase(),
            motherName: patient.motherName.trim().toUpperCase(),
            motherAddress: patient.motherAddress.trim().toUpperCase(),
            addressStreet: patient.addressStreet.trim().toUpperCase(),
            addressBarangay: patient.addressBarangay.trim().toUpperCase(),
            addressCity: patient.addressCity.trim().toUpperCase(),
            addressProvince: patient.addressProvince.trim().toUpperCase(),
            permanentAddress: patient.permanentAddress.trim(),
            inlineName,
            cardName: patient.cardName || inlineName,
        };
    }, [patient]);

    const boundDesk = useMemo(
        () => ({
            admittingStaff: desk.admittingStaff.trim().toUpperCase(),
            hospitalAddress: desk.hospitalAddress.trim().toUpperCase(),
            stretcherLocation: desk.stretcherLocation.trim().toUpperCase(),
            guardian: desk.guardian.trim(),
        }),
        [desk],
    );

    const boundF01Manual = useMemo(
        () => ({
            contactNumber: f01Manual.contactNumber.trim(),
            idPresented: f01Manual.idPresented.trim().toUpperCase(),
            occupation: f01Manual.occupation.trim().toUpperCase(),
            employerName: f01Manual.employerName.trim().toUpperCase(),
            employerAddress: f01Manual.employerAddress.trim().toUpperCase(),
            employerContact: f01Manual.employerContact.trim(),
            fatherOccupation: f01Manual.fatherOccupation.trim().toUpperCase(),
            motherOccupation: f01Manual.motherOccupation.trim().toUpperCase(),
            healthInsurance: f01Manual.healthInsurance.trim().toUpperCase(),
            informantName: f01Manual.informantName.trim().toUpperCase(),
            informantRelation: f01Manual.informantRelation.trim().toUpperCase(),
            informantAddress: f01Manual.informantAddress.trim().toUpperCase(),
            forAdmissionDate: f01Manual.forAdmissionDate.trim().toUpperCase(),
            forAdmissionTime: f01Manual.forAdmissionTime.trim().toUpperCase(),
            forAdmissionWard: f01Manual.forAdmissionWard.trim().toUpperCase(),
            forAdmissionRemarks: f01Manual.forAdmissionRemarks.trim().toUpperCase(),
            forAdmissionDiagnosis: f01Manual.forAdmissionDiagnosis.trim().toUpperCase(),
            forAdmissionRod: f01Manual.forAdmissionRod.trim().toUpperCase(),
            forAdmissionConsultant: f01Manual.forAdmissionConsultant.trim().toUpperCase(),
            forAdmissionErNurse: f01Manual.forAdmissionErNurse.trim().toUpperCase(),
        }),
        [f01Manual],
    );

    const showFeedback = (message, isError = false) => {
        setFeedback({ message, isError, visible: true });
    };

    const lookupPatient = async (overrideQuery) => {
        const query = (overrideQuery ?? searchQuery).trim();
        if (!query) {
            showFeedback('Enter a Hospital Number before searching.', true);
            return;
        }
        setSearchQuery(query);
        setIsSearching(true);
        try {
            const res = await fetch(`/api/patients/${encodeURIComponent(query)}`);
            if (!res.ok) {
                const err = await res.json().catch(() => ({}));
                showFeedback(err.detail || 'No patient record matched that Hospital Number.', true);
                return;
            }
            const data = await res.json();
            setPatient(mapPatientRecord(data));
            setF01Manual({ ...EMPTY_F01_MANUAL });
            showFeedback(
                `Loaded ${data.full_name_inline} (${data.hospital_number}) via ${String(data.source || 'demo').toUpperCase()}.`,
            );
        } catch (err) {
            showFeedback(`Lookup error: ${err.message}`, true);
        } finally {
            setIsSearching(false);
        }
    };

    const handleClearPatient = () => {
        setSearchQuery('');
        setPatient({ ...EMPTY_PATIENT });
        setF01Manual({ ...EMPTY_F01_MANUAL });
        setFeedback({ message: '', isError: false, visible: false });
    };

    const handlePrintPacket = () => {
        document.body.classList.remove('print-single');
        document.body.classList.add('print-packet');
        window.print();
    };

    const handlePrintVisible = () => {
        document.body.classList.remove('print-packet');
        document.body.classList.add('print-single');
        window.print();
    };

    const handleDownloadExcel = async () => {
        const hospNo = patient.hospitalNumber.trim() || 'patient';
        const payload = {
            hospital_number: hospNo,
            case_number: patient.caseNumber.trim(),
            last_name: patient.lastName.trim(),
            first_name: patient.firstName.trim(),
            middle_name: patient.middleName.trim(),
            suffix: patient.suffix.trim(),
            age: patient.age.trim(),
            sex: patient.sex.trim(),
            civil_status: patient.civilStatus.trim(),
            ward_room: patient.wardRoom.trim(),
            birth_date: patient.birthDate.trim(),
            birth_date_card: patient.birthDateCard.trim(),
            birth_place: patient.birthPlace.trim(),
            nationality: patient.nationality.trim(),
            religion: patient.religion.trim(),
            spouse_name: patient.spouseName.trim(),
            father_name: patient.fatherName.trim(),
            father_address: patient.fatherAddress.trim(),
            father_occupation: f01Manual.fatherOccupation.trim(),
            mother_name: patient.motherName.trim(),
            mother_address: patient.motherAddress.trim(),
            mother_occupation: f01Manual.motherOccupation.trim(),
            address_street: patient.addressStreet.trim(),
            address_barangay: patient.addressBarangay.trim(),
            address_city: patient.addressCity.trim(),
            address_province: patient.addressProvince.trim(),
            permanent_address: patient.permanentAddress.trim(),
            contact_number: f01Manual.contactNumber.trim(),
            id_presented: f01Manual.idPresented.trim(),
            occupation: f01Manual.occupation.trim(),
            employer_name: f01Manual.employerName.trim(),
            employer_address: f01Manual.employerAddress.trim(),
            employer_contact: f01Manual.employerContact.trim(),
            health_insurance: f01Manual.healthInsurance.trim(),
            informant_name: f01Manual.informantName.trim(),
            informant_relation: f01Manual.informantRelation.trim(),
            informant_address: f01Manual.informantAddress.trim(),
            for_admission_date: f01Manual.forAdmissionDate.trim(),
            for_admission_time: f01Manual.forAdmissionTime.trim(),
            for_admission_ward: f01Manual.forAdmissionWard.trim(),
            for_admission_remarks: f01Manual.forAdmissionRemarks.trim(),
            for_admission_diagnosis: f01Manual.forAdmissionDiagnosis.trim(),
            for_admission_rod: f01Manual.forAdmissionRod.trim(),
            for_admission_consultant: f01Manual.forAdmissionConsultant.trim(),
            for_admission_er_nurse: f01Manual.forAdmissionErNurse.trim(),
            admitting_staff: desk.admittingStaff.trim(),
            admission_date: desk.admissionDate,
            stretcher_location: desk.stretcherLocation.trim(),
            hospital_address: desk.hospitalAddress.trim(),
            guardian: desk.guardian.trim(),
        };

        setIsExporting(true);
        try {
            const res = await fetch('/api/export/xlsx', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload),
            });
            if (!res.ok) {
                showFeedback('Unable to generate the Excel workbook.', true);
                return;
            }
            const blob = await res.blob();
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `RMPH_Forms_${hospNo.replace(/[^A-Za-z0-9_-]/g, '') || 'patient'}.xlsx`;
            document.body.appendChild(a);
            a.click();
            a.remove();
            URL.revokeObjectURL(url);
        } catch (err) {
            showFeedback(`Export error: ${err.message}`, true);
        } finally {
            setIsExporting(false);
        }
    };

    const healthPillText =
        health.db_mode === 'mysql'
            ? health.db_connected
                ? 'iHOMIS MySQL · Connected (Read-Only)'
                : 'iHOMIS MySQL · Disconnected'
            : 'Demo Mode · Sample Patients';

    const activeTabMeta = TABS.find((t) => t.key === activeTab) || TABS[0];
    const hasLoadedPatient = Boolean(boundPatient.hospitalNumber);
    const isVisible = (formKey) => activeTab === 'ALL' || activeTab === formKey;

    const updateManual = (field) => (e) =>
        setF01Manual((prev) => ({ ...prev, [field]: e.target.value }));

    return (
        <>
            <Head title="Admitting Forms Console" />

            <header className="topbar no-print">
                <div className="topbar-inner">
                    <div className="topbar-brand">
                        <div className="topbar-seal-wrap">
                            <img src="/assets/logo_rmph.jpg" alt="RMPH Official Seal" />
                        </div>
                        <div>
                            <h1>Roxas Memorial Provincial Hospital</h1>
                            <p>
                                Admitting Forms System · Read-Only iHOMIS Auto-Fill (RMH-ADS-F01,
                                F02, F04–F07, F11)
                            </p>
                        </div>
                    </div>
                    <div className="topbar-meta">
                        <div
                            id="db-status-pill"
                            className={`status-pill ${health.status === 'ok' ? 'ok' : 'degraded'}`}
                            title={health.message}
                        >
                            <span className="status-dot" aria-hidden="true" />
                            <span>{healthPillText}</span>
                        </div>
                    </div>
                </div>
            </header>

            <main className="workspace">
                <aside className="sidebar no-print" aria-label="Patient lookup and admitting controls">
                    <div className="sidebar-scroll">
                        <section className="panel-section">
                            <div className="section-header-row">
                                <h2>Patient Lookup</h2>
                            </div>
                            <form
                                className="search-form"
                                onSubmit={(e) => {
                                    e.preventDefault();
                                    lookupPatient();
                                }}
                            >
                                <div className="search-input-wrap">
                                    <span className="search-icon-lead">
                                        <SearchIcon size={15} />
                                    </span>
                                    <input
                                        id="search-hosp-no"
                                        type="text"
                                        className="tabular"
                                        aria-label="Hospital Number"
                                        placeholder="Hospital No. (e.g. 131578)"
                                        value={searchQuery}
                                        onChange={(e) => setSearchQuery(e.target.value)}
                                    />
                                    {searchQuery && (
                                        <button
                                            type="button"
                                            className="search-clear-btn"
                                            aria-label="Clear search"
                                            onClick={() => setSearchQuery('')}
                                        >
                                            <ClearIcon size={13} />
                                        </button>
                                    )}
                                </div>
                                <button
                                    id="btn-search"
                                    type="submit"
                                    className="btn btn-primary"
                                    disabled={isSearching}
                                >
                                    {isSearching ? 'Searching...' : 'Search'}
                                </button>
                            </form>
                            <p className="section-hint">
                                Enter Hospital Number with or without leading zeros.
                            </p>

                            {demoPatients.length > 0 && (
                                <div id="demo-chips" className="demo-chips">
                                    {demoPatients.map((p) => (
                                        <button
                                            key={p.hospital_number}
                                            type="button"
                                            className="chip tabular"
                                            onClick={() => lookupPatient(p.hospital_number)}
                                        >
                                            {p.hospital_number} — {p.last_name}
                                        </button>
                                    ))}
                                </div>
                            )}

                            {feedback.visible && (
                                <div
                                    id="lookup-feedback"
                                    role={feedback.isError ? 'alert' : 'status'}
                                    className={`feedback-banner ${feedback.isError ? 'err' : 'ok'}`}
                                >
                                    {feedback.isError ? (
                                        <AlertCircleIcon size={15} />
                                    ) : (
                                        <CheckCircleIcon size={15} />
                                    )}
                                    <span>{feedback.message}</span>
                                </div>
                            )}
                        </section>

                        <section className="panel-section">
                            <div className="section-header-row">
                                <h2>Patient Record</h2>
                                {hasLoadedPatient && (
                                    <button
                                        type="button"
                                        className="text-link-btn"
                                        onClick={handleClearPatient}
                                    >
                                        Clear
                                    </button>
                                )}
                            </div>

                            {hasLoadedPatient ? (
                                <div className="patient-card">
                                    <div className="patient-card-top">
                                        <div>
                                            <div className="patient-card-name">
                                                {boundPatient.lastName}, {boundPatient.firstName}{' '}
                                                {boundPatient.middleName}
                                            </div>
                                            <span className="patient-hosp-badge tabular">
                                                Hosp. No. {boundPatient.hospitalNumber}
                                            </span>
                                        </div>
                                    </div>

                                    <div className="patient-stats-row">
                                        <div>
                                            <div className="stat-cell-label">Age</div>
                                            <div className="stat-cell-val tabular">
                                                {boundPatient.age || '—'}
                                            </div>
                                        </div>
                                        <div>
                                            <div className="stat-cell-label">Sex</div>
                                            <div className="stat-cell-val">
                                                {boundPatient.sex || '—'}
                                            </div>
                                        </div>
                                        <div>
                                            <div className="stat-cell-label">Civil Status</div>
                                            <div className="stat-cell-val">
                                                {boundPatient.civilStatus || '—'}
                                            </div>
                                        </div>
                                    </div>

                                    <div className="patient-meta-list">
                                        <div className="patient-meta-item">
                                            <span>Birth Date</span>
                                            <span className="tabular">
                                                {boundPatient.birthDateCard || '—'}
                                            </span>
                                        </div>
                                        <div className="patient-meta-item">
                                            <span>Address</span>
                                            <span>{boundPatient.permanentAddress || '—'}</span>
                                        </div>
                                    </div>
                                </div>
                            ) : (
                                <div className="patient-empty-card" style={{ marginBottom: '10px' }}>
                                    <span className="patient-empty-icon">
                                        <UserCheckIcon size={17} />
                                    </span>
                                    <div>
                                        <strong>Ready for patient lookup</strong>
                                        Search a Hospital Number above to auto-fill all 7 RMPH
                                        admission forms from iHOMIS.
                                    </div>
                                </div>
                            )}

                            <div>
                                <label htmlFor="field-ward-room">Ward / Room (Editable)</label>
                                <input
                                    id="field-ward-room"
                                    type="text"
                                    placeholder="Auto-filled from iHOMIS or type e.g. PW"
                                    value={patient.wardRoom}
                                    onChange={(e) =>
                                        setPatient((prev) => ({
                                            ...prev,
                                            wardRoom: e.target.value,
                                        }))
                                    }
                                />
                            </div>
                        </section>

                        <section className="panel-section">
                            <div className="section-header-row">
                                <h2>Admitting Desk Details</h2>
                            </div>
                            <div className="field-grid">
                                <div className="field-full">
                                    <div
                                        style={{
                                            display: 'flex',
                                            alignItems: 'center',
                                            justifyContent: 'space-between',
                                        }}
                                    >
                                        <label htmlFor="field-staff">
                                            Admitting Staff / Witness
                                        </label>
                                        {isCustomStaff && (
                                            <button
                                                type="button"
                                                className="text-link-btn"
                                                onClick={() => {
                                                    setIsCustomStaff(false);
                                                    setDesk((prev) => ({
                                                        ...prev,
                                                        admittingStaff:
                                                            ADMITTING_STAFF_OPTIONS[0].value,
                                                    }));
                                                }}
                                            >
                                                Use list
                                            </button>
                                        )}
                                    </div>
                                    {isCustomStaff ? (
                                        <input
                                            id="field-staff"
                                            type="text"
                                            placeholder="Enter staff / witness full name"
                                            value={desk.admittingStaff}
                                            onChange={(e) =>
                                                setDesk((prev) => ({
                                                    ...prev,
                                                    admittingStaff: e.target.value,
                                                }))
                                            }
                                        />
                                    ) : (
                                        <select
                                            id="field-staff"
                                            value={desk.admittingStaff}
                                            onChange={(e) => {
                                                if (e.target.value === '__CUSTOM__') {
                                                    setIsCustomStaff(true);
                                                    setDesk((prev) => ({
                                                        ...prev,
                                                        admittingStaff: '',
                                                    }));
                                                } else {
                                                    setDesk((prev) => ({
                                                        ...prev,
                                                        admittingStaff: e.target.value,
                                                    }));
                                                }
                                            }}
                                        >
                                            {ADMITTING_STAFF_OPTIONS.map((staff) => (
                                                <option key={staff.value} value={staff.value}>
                                                    {staff.label}
                                                </option>
                                            ))}
                                            <option value="__CUSTOM__">
                                                Other (Type manually)...
                                            </option>
                                        </select>
                                    )}
                                </div>
                                <div>
                                    <label htmlFor="field-date">Admission Date</label>
                                    <input
                                        id="field-date"
                                        type="date"
                                        className="tabular"
                                        value={desk.admissionDate}
                                        onChange={(e) =>
                                            setDesk((prev) => ({
                                                ...prev,
                                                admissionDate: e.target.value,
                                            }))
                                        }
                                    />
                                </div>
                                <div>
                                    <label htmlFor="field-hosp-addr">Address / Puloy-an</label>
                                    <input
                                        id="field-hosp-addr"
                                        type="text"
                                        value={desk.hospitalAddress}
                                        onChange={(e) =>
                                            setDesk((prev) => ({
                                                ...prev,
                                                hospitalAddress: e.target.value,
                                            }))
                                        }
                                    />
                                </div>
                                <div>
                                    <label htmlFor="field-stretcher">
                                        Alt. Bed / Location (F07)
                                    </label>
                                    <input
                                        id="field-stretcher"
                                        type="text"
                                        value={desk.stretcherLocation}
                                        onChange={(e) =>
                                            setDesk((prev) => ({
                                                ...prev,
                                                stretcherLocation: e.target.value,
                                            }))
                                        }
                                    />
                                </div>
                                <div>
                                    <label htmlFor="field-guardian">Guardian (F02 Opt.)</label>
                                    <input
                                        id="field-guardian"
                                        type="text"
                                        placeholder="Optional"
                                        value={desk.guardian}
                                        onChange={(e) =>
                                            setDesk((prev) => ({
                                                ...prev,
                                                guardian: e.target.value,
                                            }))
                                        }
                                    />
                                </div>
                            </div>

                            <details className="f01-manual-drawer">
                                <summary>Optional Manual Fields (F01 / Consent)</summary>
                                <div className="field-grid">
                                    <div className="field-full">
                                        <label htmlFor="field-health-ins">
                                            Health Insurance (Manual)
                                        </label>
                                        <select
                                            id="field-health-ins"
                                            value={f01Manual.healthInsurance}
                                            onChange={updateManual('healthInsurance')}
                                        >
                                            <option value="">Leave Unchecked (Manual)</option>
                                            <option value="PHILHEALTH">Philhealth</option>
                                            <option value="NON-PHILHEALTH">Non-Philhealth</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label htmlFor="field-contact">Contact Number</label>
                                        <input
                                            id="field-contact"
                                            type="text"
                                            value={f01Manual.contactNumber}
                                            onChange={updateManual('contactNumber')}
                                        />
                                    </div>
                                    <div>
                                        <label htmlFor="field-id-presented">
                                            ID Presented (Consent)
                                        </label>
                                        <input
                                            id="field-id-presented"
                                            type="text"
                                            placeholder="Leave blank (manual)"
                                            value={f01Manual.idPresented}
                                            onChange={updateManual('idPresented')}
                                        />
                                    </div>
                                    <div>
                                        <label htmlFor="field-occupation">Occupation</label>
                                        <input
                                            id="field-occupation"
                                            type="text"
                                            value={f01Manual.occupation}
                                            onChange={updateManual('occupation')}
                                        />
                                    </div>
                                    <div>
                                        <label htmlFor="field-employer">Employer</label>
                                        <input
                                            id="field-employer"
                                            type="text"
                                            value={f01Manual.employerName}
                                            onChange={updateManual('employerName')}
                                        />
                                    </div>
                                    <div>
                                        <label htmlFor="field-employer-contact">
                                            Employer Contact
                                        </label>
                                        <input
                                            id="field-employer-contact"
                                            type="text"
                                            value={f01Manual.employerContact}
                                            onChange={updateManual('employerContact')}
                                        />
                                    </div>
                                    <div className="field-full">
                                        <label htmlFor="field-employer-addr">Employer Address</label>
                                        <input
                                            id="field-employer-addr"
                                            type="text"
                                            value={f01Manual.employerAddress}
                                            onChange={updateManual('employerAddress')}
                                        />
                                    </div>
                                    <div>
                                        <label htmlFor="field-father-occ">Father&apos;s Occ.</label>
                                        <input
                                            id="field-father-occ"
                                            type="text"
                                            value={f01Manual.fatherOccupation}
                                            onChange={updateManual('fatherOccupation')}
                                        />
                                    </div>
                                    <div>
                                        <label htmlFor="field-mother-occ">Mother&apos;s Occ.</label>
                                        <input
                                            id="field-mother-occ"
                                            type="text"
                                            value={f01Manual.motherOccupation}
                                            onChange={updateManual('motherOccupation')}
                                        />
                                    </div>
                                    <div>
                                        <label htmlFor="field-informant">Informant</label>
                                        <input
                                            id="field-informant"
                                            type="text"
                                            value={f01Manual.informantName}
                                            onChange={updateManual('informantName')}
                                        />
                                    </div>
                                    <div>
                                        <label htmlFor="field-inf-rel">Relation to Patient</label>
                                        <input
                                            id="field-inf-rel"
                                            type="text"
                                            value={f01Manual.informantRelation}
                                            onChange={updateManual('informantRelation')}
                                        />
                                    </div>
                                    <div className="field-full">
                                        <label htmlFor="field-inf-addr">Informant Address</label>
                                        <input
                                            id="field-inf-addr"
                                            type="text"
                                            value={f01Manual.informantAddress}
                                            onChange={updateManual('informantAddress')}
                                        />
                                    </div>
                                    <div>
                                        <label htmlFor="field-adm-date">Date of Admission</label>
                                        <input
                                            id="field-adm-date"
                                            type="text"
                                            placeholder="Optional"
                                            value={f01Manual.forAdmissionDate}
                                            onChange={updateManual('forAdmissionDate')}
                                        />
                                    </div>
                                    <div>
                                        <label htmlFor="field-adm-time">Time of Admission</label>
                                        <input
                                            id="field-adm-time"
                                            type="text"
                                            placeholder="Optional"
                                            value={f01Manual.forAdmissionTime}
                                            onChange={updateManual('forAdmissionTime')}
                                        />
                                    </div>
                                    <div className="field-full">
                                        <label htmlFor="field-adm-ward">
                                            Admission Ward/Room
                                        </label>
                                        <input
                                            id="field-adm-ward"
                                            type="text"
                                            placeholder="Optional"
                                            value={f01Manual.forAdmissionWard}
                                            onChange={updateManual('forAdmissionWard')}
                                        />
                                    </div>
                                    <div className="field-full">
                                        <label htmlFor="field-adm-remarks">Admitting Remarks</label>
                                        <input
                                            id="field-adm-remarks"
                                            type="text"
                                            placeholder="Optional"
                                            value={f01Manual.forAdmissionRemarks}
                                            onChange={updateManual('forAdmissionRemarks')}
                                        />
                                    </div>
                                    <div className="field-full">
                                        <label htmlFor="field-adm-diag">
                                            Admitting Diagnosis (up to 6 lines)
                                        </label>
                                        <textarea
                                            id="field-adm-diag"
                                            rows={3}
                                            placeholder="Optional (use Enter for new lines)"
                                            value={f01Manual.forAdmissionDiagnosis}
                                            onChange={updateManual('forAdmissionDiagnosis')}
                                        />
                                    </div>
                                    <div>
                                        <label htmlFor="field-adm-rod">Admitting ROD</label>
                                        <input
                                            id="field-adm-rod"
                                            type="text"
                                            placeholder="Optional"
                                            value={f01Manual.forAdmissionRod}
                                            onChange={updateManual('forAdmissionRod')}
                                        />
                                    </div>
                                    <div>
                                        <label htmlFor="field-adm-cons">Consultant on Deck</label>
                                        <input
                                            id="field-adm-cons"
                                            type="text"
                                            placeholder="Optional"
                                            value={f01Manual.forAdmissionConsultant}
                                            onChange={updateManual('forAdmissionConsultant')}
                                        />
                                    </div>
                                    <div className="field-full">
                                        <label htmlFor="field-adm-nurse">ER Nurse on Duty</label>
                                        <input
                                            id="field-adm-nurse"
                                            type="text"
                                            placeholder="Optional"
                                            value={f01Manual.forAdmissionErNurse}
                                            onChange={updateManual('forAdmissionErNurse')}
                                        />
                                    </div>
                                </div>
                            </details>
                        </section>
                    </div>

                    <div className="sidebar-footer">
                        <button
                            id="btn-print-packet"
                            type="button"
                            className="btn btn-primary"
                            onClick={handlePrintPacket}
                        >
                            <PrinterIcon size={16} />
                            <span>Print Admission Packet (F01, Consent, F04–F11)</span>
                        </button>
                        <div className="footer-action-row">
                            <button
                                id="btn-print-visible"
                                type="button"
                                className="btn btn-secondary"
                                onClick={handlePrintVisible}
                            >
                                <PrinterIcon size={15} />
                                <span>Print Tab / PDF</span>
                            </button>
                            <button
                                id="btn-download-xlsx"
                                type="button"
                                className="btn btn-success"
                                disabled={isExporting}
                                onClick={handleDownloadExcel}
                            >
                                <FileSpreadsheetIcon size={15} />
                                <span>{isExporting ? 'Exporting...' : 'Excel (.xlsx)'}</span>
                            </button>
                        </div>
                    </div>
                </aside>

                <section className="preview-area" aria-label="Admission form previews">
                    <div className="preview-toolbar no-print">
                        <div className="tabs-bar" role="tablist" aria-label="Form selector">
                            {TABS.map((tab) => (
                                <button
                                    key={tab.key}
                                    type="button"
                                    role="tab"
                                    aria-selected={activeTab === tab.key}
                                    className={`tab-btn${activeTab === tab.key ? ' active' : ''}`}
                                    onClick={() => setActiveTab(tab.key)}
                                >
                                    {tab.label}
                                </button>
                            ))}
                        </div>
                        <div className="preview-subbar">
                            <span>
                                Viewing: <strong>{activeTabMeta.desc}</strong>
                            </span>
                            <span className="tabular">
                                {hasLoadedPatient
                                    ? `Active Patient: ${boundPatient.inlineName} (${boundPatient.hospitalNumber})`
                                    : 'No patient selected'}
                            </span>
                        </div>
                    </div>

                    <div className="preview-scroll">
                        <div className="forms-container">
                            <FormF01
                                patient={boundPatient}
                                desk={boundDesk}
                                f01Manual={boundF01Manual}
                                visible={isVisible('F01')}
                            />
                            <FormGeneralConsent
                                patient={boundPatient}
                                desk={boundDesk}
                                f01Manual={boundF01Manual}
                                visible={isVisible('GENERAL_CONSENT')}
                            />
                            <FormF04
                                patient={boundPatient}
                                desk={boundDesk}
                                dateParts={dateParts}
                                visible={isVisible('F04')}
                            />
                            <BilingualRightsForm
                                formKey="F05"
                                title="PATIENT'S RIGHT"
                                docNo="RMH-ADS-F05"
                                heading="KINAMATARONG SANG PASYENTE"
                                items={F05_ITEMS}
                                closingNote="Being sound of mind, I fully understand the Patient's Rights translated and explained to me/ to my patient and a copy was provided for my reference."
                                patient={boundPatient}
                                desk={boundDesk}
                                dateParts={dateParts}
                                visible={isVisible('F05')}
                            />
                            <BilingualRightsForm
                                formKey="F06"
                                title="PATIENT'S RESPONSIBILITIES"
                                docNo="RMH-ADS-F06"
                                heading="MGA RESPONSIBILIDAD SANG PASYENTE UKON LEGAL NGA MANUGTATAP"
                                italicHeading
                                items={F06_ITEMS}
                                closingNote="Being sound of mind, I fully understand the Patient's Responsibilities translated and explained to me/ to my patient and a copy was provided for my reference."
                                patient={boundPatient}
                                desk={boundDesk}
                                dateParts={dateParts}
                                visible={isVisible('F06')}
                            />
                            <FormF07
                                patient={boundPatient}
                                desk={boundDesk}
                                dateParts={dateParts}
                                visible={isVisible('F07')}
                            />
                            <FormF11
                                patient={boundPatient}
                                desk={boundDesk}
                                dateParts={dateParts}
                                visible={isVisible('F11')}
                            />
                            <FormF02
                                patient={boundPatient}
                                desk={boundDesk}
                                dateParts={dateParts}
                                visible={isVisible('F02')}
                            />
                        </div>
                    </div>
                </section>
            </main>
        </>
    );
}
