import FormHeader from '../FormHeader';
import PatientBox from '../PatientBox';
import WitnessRow from '../WitnessRow';

export default function FormF04({ patient, desk, dateParts, visible }) {
    return (
        <article
            className={`form-sheet admission-form${visible ? '' : ' hidden-tab'}`}
            data-form="F04"
        >
            <FormHeader title="CONSENT FOR ADMISSION" docNo="RMH-ADS-F04" revNo="00" />
            <PatientBox patient={patient} />

            <p className="consent-p">
                Permission is hereby given to the medical, nursing and other paramedical staff members
                of Roxas Memorial Provincial Hospital to perform diagnostic procedures, administer
                medication and treatment as deemed necessary and advised by the physician of this
                hospital for{' '}
                <span className="labeled-blank">
                    <span className="inline-fill wide">{patient.inlineName}</span>
                    <span className="sub-caption">(Myself or Patient&apos;s Name)</span>
                </span>{' '}
                during this confinement.
            </p>
            <p className="consent-p">
                Fully conscious that all information gathered by the physician, nurses and other
                paramedical staff regardless as to whether they are reflected in the clinical record
                or not are considered confidential or privileged, however, disclosure is allowed of
                such information to the representative of insurance or other social security agencies
                wherein may be a potential beneficiary; employer or his authorized representative and
                attending physician.
            </p>
            <p className="consent-p">
                Interviews by the representative of the press or law enforcement agencies shall be
                refused, except when the interest of justice demands otherwise and national security
                is involved, in which case, it must be with prior approval of the attending physician
                and head of the hospital.
            </p>
            <p className="consent-p">
                Made aware of the price lists of all hospital commodities that are posted at the
                service areas and the benefits of the No Balance Billing (NBB) policy of PhilHealth
                on Basic Accommodation.
            </p>
            <p className="consent-p">
                Visitors are allowed at the place of the patient&apos;s confinement provided that they
                comply with the existing rules and regulations prescribed by the hospital. In view of
                the hospital&apos;s Infection Control Policy however, visitors are restricted in the
                patient&apos;s confinement should there be an emerging or reemerging infectious
                disease as declared by the Department of Health.
            </p>
            <p className="consent-p">
                The undersigned certifies that he/she has read the foregoing statements and is the
                patient or the duly authorized relative of the patient to execute the same. I hereby
                affix my signature / right thumb mark{' '}
                <span className="date-phrase-nowrap">
                    this <span className="inline-fill short">{dateParts.dayOrdinal}</span> day of{' '}
                    <span className="inline-fill med">{dateParts.month}</span>{' '}
                    <span className="inline-fill short">{dateParts.year}</span>.
                </span>
            </p>

            <table className="sig-grid-f04">
                <tbody>
                    <tr>
                        <td className="sig-space">
                            <span className="sig-check-left">✓</span>
                        </td>
                        <td className="sig-space">
                            <span>{patient.inlineName}</span>
                        </td>
                    </tr>
                    <tr>
                        <td className="sig-caption">
                            Signature over Printed Name of Authorized Relative
                            <br />
                            giving consent or his/her right thumb mark
                        </td>
                        <td className="sig-caption">
                            Signature over Printed Name of Patient
                            <br />
                            or his/her right thumb mark
                        </td>
                    </tr>
                </tbody>
            </table>

            <WitnessRow
                leftValue={desk.admittingStaff}
                rightValue={desk.hospitalAddress}
                leftLabel="WITNESS"
                rightLabel="ADDRESS"
            />
        </article>
    );
}
