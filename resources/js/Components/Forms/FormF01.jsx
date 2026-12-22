import FormHeader from '../FormHeader';

export default function FormF01({ patient, desk, f01Manual, visible }) {
    const insurance = f01Manual.healthInsurance;

    return (
        <article
            className={`form-sheet admission-form f01-sheet${visible ? '' : ' hidden-tab'}`}
            data-form="F01"
        >
            <FormHeader title="PATIENT INFORMATION SHEET" docNo="RMH-ADS-F01" revNo="01" />

            <table className="f01-table">
                <tbody>
                    {/* Black Banner + Hospital No + Case No */}
                    <tr>
                        <td colSpan={2} className="f01-banner-cell">
                            PATIENT INFORMATION SHEET
                        </td>
                        <td colSpan={2} className="f01-top-id-cell">
                            <span className="f01-lbl">Hospital No:</span>{' '}
                            <span className="f01-val">{patient.hospitalNumber}</span>
                        </td>
                        <td colSpan={2} className="f01-top-id-cell">
                            <span className="f01-lbl">Case No:</span>
                        </td>
                    </tr>

                    {/* Patient Name */}
                    <tr>
                        <td colSpan={6}>
                            <div className="f01-lbl">PATIENT NAME:</div>
                            <div className="f01-name-grid">
                                <div>
                                    <div className="f01-grid-val">{patient.lastName}</div>
                                    <div className="f01-grid-sub">Last Name</div>
                                </div>
                                <div>
                                    <div className="f01-grid-val">{patient.firstName}</div>
                                    <div className="f01-grid-sub">First Name</div>
                                </div>
                                <div>
                                    <div className="f01-grid-val">{patient.middleName}</div>
                                    <div className="f01-grid-sub">Middle Name</div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    {/* Permanent Address */}
                    <tr>
                        <td colSpan={6}>
                            <div className="f01-lbl">PERMANENT ADDRESS:</div>
                            <div className="f01-addr-grid">
                                <div>
                                    <div className="f01-grid-val">{patient.addressStreet}</div>
                                    <div className="f01-grid-sub">Street</div>
                                </div>
                                <div>
                                    <div className="f01-grid-val">{patient.addressBarangay}</div>
                                    <div className="f01-grid-sub">Barangay</div>
                                </div>
                                <div>
                                    <div className="f01-grid-val">{patient.addressCity}</div>
                                    <div className="f01-grid-sub">City/ Municipality</div>
                                </div>
                                <div>
                                    <div className="f01-grid-val">{patient.addressProvince}</div>
                                    <div className="f01-grid-sub">Province</div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    {/* Contact Number | Sex | Civil Status | Spouse if Married */}
                    <tr>
                        <td style={{ width: '21%' }}>
                            <div className="f01-lbl">Contact Number:</div>
                            <div className="f01-cell-val">{f01Manual.contactNumber}</div>
                        </td>
                        <td style={{ width: '10%' }}>
                            <div className="f01-lbl">Sex:</div>
                            <div className="f01-cell-val">{patient.sex}</div>
                        </td>
                        <td colSpan={2} style={{ width: '27%' }}>
                            <div className="f01-lbl">Civil Status:</div>
                            <div className="f01-cell-val">{patient.civilStatus}</div>
                        </td>
                        <td colSpan={2} style={{ width: '42%' }}>
                            <div className="f01-lbl">Spouse if Married:</div>
                            <div className="f01-cell-val">{patient.spouseName}</div>
                        </td>
                    </tr>

                    {/* Birth Date | Age | Birth Place | Nationality | Religion | Occupation */}
                    <tr>
                        <td style={{ width: '21%' }}>
                            <div className="f01-lbl">Birth Date:</div>
                            <div className="f01-cell-val">{patient.birthDateCard}</div>
                        </td>
                        <td style={{ width: '10%' }}>
                            <div className="f01-lbl">Age:</div>
                            <div className="f01-cell-val">{patient.age}</div>
                        </td>
                        <td style={{ width: '16%' }}>
                            <div className="f01-lbl">Birth Place:</div>
                            <div className="f01-cell-val">{patient.birthPlace}</div>
                        </td>
                        <td style={{ width: '14%' }}>
                            <div className="f01-lbl">Nationality:</div>
                            <div className="f01-cell-val">{patient.nationality}</div>
                        </td>
                        <td style={{ width: '21%' }}>
                            <div className="f01-lbl">Religion:</div>
                            <div className="f01-cell-val">{patient.religion}</div>
                        </td>
                        <td style={{ width: '18%' }}>
                            <div className="f01-lbl">Occupation:</div>
                            <div className="f01-cell-val">{f01Manual.occupation}</div>
                        </td>
                    </tr>

                    {/* Employer */}
                    <tr>
                        <td colSpan={2}>
                            <div className="f01-lbl">Employer:</div>
                            <div className="f01-cell-val">{f01Manual.employerName}</div>
                        </td>
                        <td colSpan={3}>
                            <div className="f01-lbl">Address:</div>
                            <div className="f01-cell-val">{f01Manual.employerAddress}</div>
                        </td>
                        <td>
                            <div className="f01-lbl">Contact No.:</div>
                            <div className="f01-cell-val">{f01Manual.employerContact}</div>
                        </td>
                    </tr>

                    {/* Father */}
                    <tr>
                        <td colSpan={2}>
                            <div className="f01-lbl">Father&apos;s Name:</div>
                            <div className="f01-cell-val">{patient.fatherName}</div>
                        </td>
                        <td colSpan={3}>
                            <div className="f01-lbl">Address:</div>
                            <div className="f01-cell-val">{patient.fatherAddress}</div>
                        </td>
                        <td>
                            <div className="f01-lbl">Occupation:</div>
                            <div className="f01-cell-val">{f01Manual.fatherOccupation}</div>
                        </td>
                    </tr>

                    {/* Mother */}
                    <tr>
                        <td colSpan={2}>
                            <div className="f01-lbl">Mother&apos;s Maiden Name:</div>
                            <div className="f01-cell-val">{patient.motherName}</div>
                        </td>
                        <td colSpan={3}>
                            <div className="f01-lbl">Address:</div>
                            <div className="f01-cell-val">{patient.motherAddress}</div>
                        </td>
                        <td>
                            <div className="f01-lbl">Occupation:</div>
                            <div className="f01-cell-val">{f01Manual.motherOccupation}</div>
                        </td>
                    </tr>

                    {/* Health Insurance */}
                    <tr>
                        <td colSpan={6} className="f01-insurance-cell">
                            <span className="f01-lbl">Health Insurance:</span>
                            <span className="f01-ins-opt">
                                ({insurance === 'PHILHEALTH' ? '✓' : '\u00a0\u00a0'}) Philhealth
                            </span>
                            <span className="f01-ins-opt">
                                ({insurance === 'NON-PHILHEALTH' ? '✓' : '\u00a0\u00a0'}) Non-
                                Philhealth
                            </span>
                        </td>
                    </tr>

                    {/* Data Furnished by */}
                    <tr>
                        <td colSpan={6} className="f01-informant-cell">
                            <div className="f01-lbl">Data Furnished by:</div>
                            <div className="f01-informant-row">
                                <div className="f01-inf-col">
                                    <div className="f01-inf-line">{f01Manual.informantName}</div>
                                    <div className="f01-grid-sub">Informant</div>
                                </div>
                                <div className="f01-inf-col">
                                    <div className="f01-inf-line">
                                        {f01Manual.informantRelation}
                                    </div>
                                    <div className="f01-grid-sub">Relation to Patient</div>
                                </div>
                                <div className="f01-inf-col" style={{ flex: 1.35 }}>
                                    <div className="f01-inf-line">{f01Manual.informantAddress}</div>
                                    <div className="f01-grid-sub">Address</div>
                                </div>
                                <div className="f01-inf-col">
                                    <div className="f01-inf-line" />
                                    <div className="f01-grid-sub">Signature</div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    {/* Patient Information Verified and Updated by */}
                    <tr>
                        <td colSpan={6} className="f01-verified-cell">
                            <div className="f01-lbl">
                                Patient Information Verified and Updated (if necessary) by:
                            </div>
                            <div className="f01-verified-row">
                                <div className="f01-ver-col f01-ver-clerk">
                                    <div className="f01-ver-role" aria-hidden="true" />
                                    <div className="f01-inf-line">{desk.admittingStaff}</div>
                                    <div className="f01-grid-sub">Signature over Printed Name</div>
                                </div>
                                <div className="f01-ver-col f01-ver-datetime">
                                    <div className="f01-inf-line" />
                                    <div className="f01-grid-sub">Date and Time</div>
                                </div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            {/* FOR ADMISSION (Manual Section) */}
            <section className="f01-admission-box" aria-label="For Admission">
                <div className="f01-adm-title">FOR ADMISSION:</div>

                <div className="f01-adm-row f01-adm-two-col">
                    <div className="f01-adm-field">
                        <span className="f01-adm-lbl">Date of Admission:</span>
                        <span className="f01-adm-line">{f01Manual.forAdmissionDate}</span>
                    </div>
                    <div className="f01-adm-field">
                        <span className="f01-adm-lbl">Time of Admission:</span>
                        <span className="f01-adm-line">{f01Manual.forAdmissionTime}</span>
                    </div>
                </div>

                <div className="f01-adm-row">
                    <div className="f01-adm-field">
                        <span className="f01-adm-lbl">Ward/Room:</span>
                        <span className="f01-adm-line">{f01Manual.forAdmissionWard}</span>
                    </div>
                </div>

                <div className="f01-adm-row">
                    <div className="f01-adm-field">
                        <span className="f01-adm-lbl">Admitting Remarks:</span>
                        <span className="f01-adm-line">{f01Manual.forAdmissionRemarks}</span>
                    </div>
                </div>

                <div className="f01-adm-diag-block">
                    {(() => {
                        const diagLines = (f01Manual.forAdmissionDiagnosis || '').split(/\r?\n/);
                        return (
                            <>
                                <div className="f01-adm-field">
                                    <span className="f01-adm-lbl">Admitting Diagnosis:</span>
                                    <span className="f01-adm-line">{diagLines[0] || ''}</span>
                                </div>
                                <div className="f01-adm-blank-line">{diagLines[1] || ''}</div>
                                <div className="f01-adm-blank-line">{diagLines[2] || ''}</div>
                                <div className="f01-adm-blank-line">{diagLines[3] || ''}</div>
                                <div className="f01-adm-blank-line">{diagLines[4] || ''}</div>
                                <div className="f01-adm-blank-line">{diagLines[5] || ''}</div>
                            </>
                        );
                    })()}
                </div>

                <div className="f01-adm-row">
                    <div className="f01-adm-field">
                        <span className="f01-adm-lbl">Admitting ROD:</span>
                        <span className="f01-adm-line">{f01Manual.forAdmissionRod}</span>
                    </div>
                </div>

                <div className="f01-adm-row">
                    <div className="f01-adm-field">
                        <span className="f01-adm-lbl">Consultant on Deck:</span>
                        <span className="f01-adm-line">{f01Manual.forAdmissionConsultant}</span>
                    </div>
                </div>

                <div className="f01-adm-nurse-wrap">
                    <div className="f01-adm-nurse-col">
                        <div className="f01-adm-nurse-lbl">ER Nurse on Duty:</div>
                        <div className="f01-adm-nurse-line">{f01Manual.forAdmissionErNurse}</div>
                        <div className="f01-adm-nurse-sub">Signature over Printed Name</div>
                    </div>
                </div>
            </section>
        </article>
    );
}
