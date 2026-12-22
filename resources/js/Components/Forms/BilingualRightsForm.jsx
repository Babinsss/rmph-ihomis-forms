import FormHeader from '../FormHeader';
import PatientBox from '../PatientBox';
import WitnessRow from '../WitnessRow';

export default function BilingualRightsForm({
    formKey,
    title,
    docNo,
    heading,
    italicHeading = false,
    items,
    closingNote,
    patient,
    desk,
    dateParts,
    visible,
}) {
    return (
        <article
            className={`form-sheet admission-form${visible ? '' : ' hidden-tab'}`}
            data-form={formKey}
        >
            <FormHeader title={title} docNo={docNo} revNo="00" />
            <PatientBox patient={patient} />

            <div className="section-heading">
                {italicHeading ? <em>{heading}</em> : heading}
            </div>
            <div className="rights-list">
                {items.map((item, idx) => (
                    <div className="rights-item" key={idx}>
                        <span className="eng">{item.eng}</span>
                        <span className="hil">{item.hil}</span>
                    </div>
                ))}
            </div>

            <div className="closing-note">{closingNote}</div>

            <div className="check-sig-row">
                <div className="check-sig-col">
                    <span className="check-mark">✓</span>
                    <div className="witness-line" />
                    <div className="witness-label">
                        Signature over Printed Name of Patient/Representative
                    </div>
                </div>
                <div className="check-sig-col">
                    <span className="check-mark">✓</span>
                    <div className="witness-line" />
                    <div className="witness-label">Relationship to Patient</div>
                </div>
            </div>

            <WitnessRow
                leftValue={desk.admittingStaff}
                rightValue={dateParts.mmddyyyy}
                leftLabel="WITNESS"
                rightLabel="DATE"
            />
        </article>
    );
}
