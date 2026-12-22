export default function FormGeneralConsent({
    patient,
    desk,
    f01Manual,
    visible,
}) {
    return (
        <article
            className={`form-sheet admission-form gc-sheet${visible ? '' : ' hidden-tab'}`}
            data-form="GENERAL_CONSENT"
        >
            {/* Institutional Header + Title */}
            <div className="gc-top-group">
                <header className="gc-header">
                    <img src="/assets/logo_capiz.jpg" alt="Province of Capiz" className="gc-logo" />
                    <div className="gc-header-text">
                        <div className="gc-rep">Republic of the Philippines</div>
                        <div className="gc-prov">Province of Capiz</div>
                        <div className="gc-gov">Capiz Provincial Government</div>
                        <div className="gc-hosp">ROXAS MEMORIAL PROVINCIAL HOSPITAL</div>
                    </div>
                    <img src="/assets/logo_rmph.jpg" alt="RMPH" className="gc-logo" />
                </header>

                <h2 className="gc-title">INFORMATION REGISTRATION AND GENERAL CONSENT</h2>
            </div>

            <p className="gc-intro">
                <strong>TO THE PATIENT/REQUESTOR:</strong> You have the right to be informed about
                your personal data which will be entered into our system and the purpose(s) for
                which they will be processed. Kindly read all the information on this form before
                accomplishing and signing it. If you have question(s) or concern(s), please feel
                free to ask any of our staff.{' '}
                <strong>
                    <em>
                        PWEDE IKAW MAKAPAMANGKOT SA KLERK O EMPLEYADO SANG ROXAS MEMORIAL PROVINCIAL
                        HOSPITAL KUNG MAY-ARA KA WALA NAINTINDIHAN SA SINI NGA DOKUMENTO.
                    </em>
                </strong>
            </p>

            {/* Patient Information Table */}
            <table className="gc-table">
                <tbody>
                    <tr>
                        <td className="gc-td-lbl" style={{ width: '17%' }}>
                            Date Today
                            <div className="gc-sub">(MM/DD/YYYY)</div>
                        </td>
                        <td className="gc-td-val" colSpan={2} style={{ width: '33%' }} />
                        <td className="gc-td-lbl" style={{ width: '17%' }}>
                            ID Presented
                        </td>
                        <td className="gc-td-val" colSpan={2} style={{ width: '33%' }}>
                            {f01Manual.idPresented}
                        </td>
                    </tr>
                    <tr>
                        <td className="gc-td-lbl">Patient Name</td>
                        <td colSpan={5} className="gc-td-name">
                            <div className="gc-name-grid">
                                <div>
                                    <div className="gc-name-val">{patient.lastName}</div>
                                    <div className="gc-name-sub">Last Name</div>
                                </div>
                                <div>
                                    <div className="gc-name-val">{patient.firstName}</div>
                                    <div className="gc-name-sub">First Name</div>
                                </div>
                                <div>
                                    <div className="gc-name-val">{patient.middleName}</div>
                                    <div className="gc-name-sub">Middle Name</div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td className="gc-td-lbl">
                            Birthday
                            <div className="gc-sub">(MM/DD/YYYY)</div>
                        </td>
                        <td className="gc-td-val" style={{ width: '21%' }}>
                            {patient.birthDateSlash}
                        </td>
                        <td className="gc-td-lbl" style={{ width: '8%' }}>
                            Sex
                        </td>
                        <td className="gc-td-val" style={{ width: '12%' }}>
                            {patient.sex}
                        </td>
                        <td className="gc-td-lbl" style={{ width: '17%' }}>
                            Contact Number
                        </td>
                        <td className="gc-td-val" style={{ width: '25%' }}>
                            {f01Manual.contactNumber}
                        </td>
                    </tr>
                </tbody>
            </table>

            {/* Acknowledgement Body */}
            <section className="gc-ack-section">
                <div className="gc-ack-heading">ACKNOWLEDGEMENT</div>
                <div className="gc-sub-heading">
                    I. Consent for Information Registration and Other Data Processing:
                </div>

                <ol className="gc-list">
                <li>I certify that the information above are true and correct.</li>
                <li>
                    In the course of my treatment or availment of other healthcare services, I
                    consent to the processing (collection, recording, retrieval, use, retention and
                    disposal/ destruction) of my personal data, as provided under applicable laws,
                    regulations and the Hospital’s policies and guidelines. Such personal data are
                    those relevant to purpose of my diagnoses, treatment, availment of healthcare
                    services and processing of hospital bills, claims, and quality improvement
                    activities for enhancement of patient care.
                </li>
                <li>
                    I consent in making my information available to healthcare team members who are
                    involved in the management of my care including hospital’s service providers and
                    partners, and to other applicable parties such as regulatory authorities, like
                    Department of Health, PhilHealth; my employer, and/or insurance/financial
                    assistance provider for the payment of my hospital bills.
                </li>
                <li>
                    I am aware that the hospital is equipped with CCTV cameras to ensure safety and
                    security of the patients, the employees and the establishment.
                </li>
                <li>
                    I am aware of my rights in relation to the Personal Data that may be collected
                    from me and my next of kin/legal representative, including right to access,
                    correction, and to object to the processing of the same. I may visit{' '}
                    <span className="gc-link">https://www.privacy.gov.ph/know-your-rights</span>{' '}
                    for more details of my rights on data privacy.
                </li>
                <li>
                    I am aware that I may direct my complaints or questions, to the hospital’s Data
                    Privacy Officer through{' '}
                    <span className="gc-link">rmphdataprivacy2024@gmail.com</span>, or call (036)
                    6210-030 local 228. If my concerns are not acted upon, I may consult RMPH’s
                    Quality Management and Customer Relations Unit at{' '}
                    <span className="gc-link">rmphqmcru@gmail.com</span> or may call at (036)
                    6210-030 local 226.
                </li>
                <li>
                    In case the hospital is unable to address my concerns, I have the right to lodge
                    a complaint before the National Privacy Commission at{' '}
                    <span className="gc-link">https://privacy.gov.ph</span> for any privacy concern
                    regarding my personal data.
                </li>
            </ol>
            </section>

            <p className="gc-closing">
                I acknowledge that I have read/was explained to me this “Information Registration
                and General Consent” in a language/dialect that I understand, and I can clarify
                with any hospital staff any question. I can also refer to the hospital’s General
                Privacy Statement poster for more details on the hospital’s Data Privacy Notice.
            </p>

            {/* Patient / Legal Representative Signature Block */}
            <div className="gc-sig-group">
                <div className="gc-sig-row1">
                    <div className="gc-sig-col gc-sig-wide">
                        <div className="gc-sig-line" />
                        <div className="gc-sig-lbl">
                            Signature above Printed Name of Patient/ Legal Representative
                        </div>
                        <div className="gc-sig-hint">(Thumbmark if unable to sign)</div>
                    </div>
                    <div className="gc-sig-col">
                        <div className="gc-sig-line" />
                        <div className="gc-sig-lbl">Date</div>
                    </div>
                    <div className="gc-sig-col">
                        <div className="gc-sig-line" />
                        <div className="gc-sig-lbl">Time</div>
                    </div>
                </div>

                <div className="gc-sig-row2">
                    <div className="gc-sig-col">
                        <div className="gc-sig-line" />
                        <div className="gc-sig-lbl">Relationship to patient</div>
                        <div className="gc-sig-hint">
                            (If patient is a minor or incapable to give consent)
                        </div>
                    </div>
                    <div className="gc-sig-col">
                        <div className="gc-sig-line" />
                        <div className="gc-sig-lbl">Reason why patient cannot sign</div>
                    </div>
                </div>
            </div>

            {/* Staff Acknowledgement Box */}
            <div className="gc-staff-box">
                <div className="gc-staff-box-title">ACKNOWLEDGEMENT</div>
                <p className="gc-staff-box-text">
                    The individual who has given his/her consent appears to be of sound mind and
                    under no threat, fraud or undue influence.
                </p>
                <div className="gc-staff-sig-grid">
                    <div className="gc-sig-col gc-sig-staff-name">
                        <div className="gc-sig-line">{desk.admittingStaff}</div>
                        <div className="gc-sig-lbl">Signature above Printed Name</div>
                    </div>
                    <div className="gc-sig-col">
                        <div className="gc-sig-line" />
                        <div className="gc-sig-lbl">Designation</div>
                    </div>
                    <div className="gc-sig-col">
                        <div className="gc-sig-line" />
                        <div className="gc-sig-lbl">Date</div>
                    </div>
                    <div className="gc-sig-col">
                        <div className="gc-sig-line" />
                        <div className="gc-sig-lbl">Time</div>
                    </div>
                </div>
            </div>
        </article>
    );
}
