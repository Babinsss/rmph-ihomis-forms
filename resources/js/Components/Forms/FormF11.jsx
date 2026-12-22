import FormHeader from '../FormHeader';
import PatientBox from '../PatientBox';
import WitnessRow from '../WitnessRow';

export default function FormF11({ patient, desk, dateParts, visible }) {
    return (
        <article
            className={`form-sheet admission-form${visible ? '' : ' hidden-tab'}`}
            data-form="F11"
        >
            <FormHeader title="KASUGTANAN SA PAGDULOG" docNo="RMH-ADS-F11" revNo="00" />
            <PatientBox patient={patient} />

            <div className="hil-body">
                <p>
                    Ako si{' '}
                    <span className="nowrap-punct">
                        ✓ <span className="inline-fill blank-name" />,
                    </span>{' '}
                    <span className="nowrap-punct">
                        ✓ <span className="inline-fill short" />
                    </span>{' '}
                    nga anyos, nagapuyo sa{' '}
                    <span className="nowrap-punct">
                        ✓ <span className="inline-fill blank-addr" />,
                    </span>
                </p>
                <p>
                    Napaathagan ako sang mga doktor kag nurse nga sa tion nga may ara na sang order
                    ang doktor nga puwede na ako o ang akon pasyente nga si{' '}
                    <span className="inline-fill wide">{patient.inlineName}</span> makapauli,
                    nagapasugot ako nga magdulog sa iban nga pasyente nga gintugutan naman
                    makapauli. Ini pagaubrahon sa tiun nga magakinahanglan na ang ospital sang katre
                    para sa masulod nga pasyente kag wala na sang bakante nga katre sa ward.
                </p>
                <p>
                    Akon naintidihan ang rason pati na ang risgo sa sini nga desisyon suno sang
                    pagpaathag sa akon.
                </p>
                <p>
                    Bilang pamatuod, mapirma ako / magabutang sang tuo nga “thumb mark” sa sini nga
                    kasugtanan subong nga{' '}
                    <span className="nowrap-punct">
                        ika <span className="inline-fill short">{dateParts.dayOrdinal}</span> sang{' '}
                        <span className="inline-fill med">{dateParts.month}</span>{' '}
                        <span className="inline-fill short">{dateParts.year}</span>.
                    </span>
                </p>
            </div>

            <div className="thumbmark-block">
                <span className="check-mark">✓</span>
                <div className="thumbmark-line" />
                <div className="thumbmark-caption">
                    Pirma o tuo nga “thumbmark” sang pasyente o sang tawo nga nagahatag sang
                    pagpahanugot
                </div>
            </div>

            <p className="hil-sign-lead">Ginpaintindi kag ginpirmahan sa atubang ni:</p>
            <WitnessRow
                leftValue={desk.admittingStaff}
                rightValue={desk.hospitalAddress}
                leftLabel="WITNESS"
                rightLabel="PULOY-AN"
                style={{ marginTop: '24px' }}
            />
        </article>
    );
}
