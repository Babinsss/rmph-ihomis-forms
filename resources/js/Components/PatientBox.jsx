export default function PatientBox({ patient }) {
    return (
        <table className="patient-box">
            <tbody>
                <tr>
                    <td colSpan={3} style={{ width: '72%' }}>
                        <div className="pbox-label">NAME OF PATIENT:</div>
                        <div className="pbox-name-grid">
                            <div>
                                <div className="pbox-val">{patient.lastName}</div>
                                <div className="pbox-sub">Last Name</div>
                            </div>
                            <div>
                                <div className="pbox-val">{patient.firstName}</div>
                                <div className="pbox-sub">First Name</div>
                            </div>
                            <div>
                                <div className="pbox-val">{patient.middleName}</div>
                                <div className="pbox-sub">Middle Name</div>
                            </div>
                        </div>
                    </td>
                    <td style={{ width: '28%' }}>
                        <div className="pbox-label">WARD/ROOM:</div>
                        <div className="pbox-center-val">{patient.wardRoom}</div>
                    </td>
                </tr>
                <tr>
                    <td style={{ width: '17%' }}>
                        <div className="pbox-label">AGE:</div>
                        <div className="pbox-center-val">{patient.age}</div>
                    </td>
                    <td style={{ width: '18%' }}>
                        <div className="pbox-label">SEX:</div>
                        <div className="pbox-center-val">{patient.sex}</div>
                    </td>
                    <td style={{ width: '37%' }}>
                        <div className="pbox-label">CIVIL STATUS:</div>
                        <div className="pbox-center-val">{patient.civilStatus}</div>
                    </td>
                    <td style={{ width: '28%' }}>
                        <div className="pbox-label">HOSPITAL NUMBER:</div>
                        <div className="pbox-center-val">{patient.hospitalNumber}</div>
                    </td>
                </tr>
            </tbody>
        </table>
    );
}
