import FormHeader from '../FormHeader';

export default function FormF02({ patient, desk, dateParts, visible }) {
    const sex = patient.sex.trim().toUpperCase();
    const cs = patient.civilStatus.trim().toUpperCase();

    return (
        <article
            className={`form-sheet card-sheet${visible ? '' : ' hidden-tab'}`}
            data-form="F02"
        >
            <div className="hospital-card-box">
                <FormHeader
                    title="PATIENT'S HOSPITAL CARD"
                    docNo="RMH-ADS-F02"
                    revNo="1"
                    docPrefix="Document Number:"
                    compact
                />

                <div className="card-fields">
                    <div className="card-row">
                        <span className="card-lbl">Hospital Number:</span>
                        <span className="card-val-line">{patient.hospitalNumber}</span>
                    </div>
                    <div className="card-row">
                        <span className="card-lbl">Name:</span>
                        <span className="card-val-line">{patient.cardName}</span>
                    </div>
                    <div className="card-row">
                        <span className="card-lbl">Permanent Address:</span>
                        <span className="card-val-line">{patient.permanentAddress}</span>
                    </div>
                    <div className="card-row">
                        <span className="card-lbl">Birth Date:</span>
                        <span className="card-val-line">{patient.birthDateCard}</span>
                    </div>

                    <div className="card-check-row">
                        <span>Gender:</span>
                        <span className="cb-item">
                            Male <span className="cb-box">{sex === 'MALE' ? '✓' : ''}</span>
                        </span>
                        <span className="cb-item">
                            Female <span className="cb-box">{sex === 'FEMALE' ? '✓' : ''}</span>
                        </span>
                        <span style={{ marginLeft: '6px' }}>Civil Status:</span>
                        <span className="cb-item">
                            Single{' '}
                            <span className="cb-box">
                                {cs === 'SINGLE' || cs === 'CHILD' ? '✓' : ''}
                            </span>
                        </span>
                        <span className="cb-item">
                            Married <span className="cb-box">{cs === 'MARRIED' ? '✓' : ''}</span>
                        </span>
                        <span className="cb-item">
                            Divorce{' '}
                            <span className="cb-box">
                                {cs === 'DIVORCE' || cs === 'DIVORCED' ? '✓' : ''}
                            </span>
                        </span>
                        <span className="cb-item">
                            Widow{' '}
                            <span className="cb-box">
                                {cs === 'WIDOW' || cs === 'WIDOWED' ? '✓' : ''}
                            </span>
                        </span>
                    </div>

                    <div className="card-row">
                        <span className="card-lbl">Guardian:</span>
                        <span className="card-val-line">{desk.guardian}</span>
                    </div>
                    <div className="card-row" style={{ marginTop: '1mm' }}>
                        <span className="card-lbl">Date of Issuance:</span>
                        <span className="card-val-line">{dateParts.cardDate}</span>
                    </div>

                    <div className="card-clerk">
                        <div className="witness-line">{desk.admittingStaff}</div>
                        <div className="witness-label">Signature over Printed Name</div>
                        <div className="witness-label">
                            <em>Admitting Clerk</em>
                        </div>
                    </div>
                </div>
            </div>
        </article>
    );
}
