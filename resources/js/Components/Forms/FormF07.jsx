import FormHeader from '../FormHeader';
import PatientBox from '../PatientBox';
import WitnessRow from '../WitnessRow';

export default function FormF07({ patient, desk, dateParts, visible }) {
    return (
        <article
            className={`form-sheet admission-form${visible ? '' : ' hidden-tab'}`}
            data-form="F07"
        >
            <FormHeader
                title="PAGSUGOT SA ALTERNATIBO NGA AKOMODASYON"
                docNo="RMH-ADS-F07"
                revNo="00"
            />
            <PatientBox patient={patient} />

            <div className="hil-body">
                <p>
                    Ako si{' '}
                    <span className="nowrap-punct">
                        ✓{' '}
                        <span className="labeled-blank">
                            <span className="inline-fill blank-name" />
                            <span className="sub-caption">(Name/Pangalan)</span>
                        </span>
                        ,
                    </span>{' '}
                    <span className="nowrap-punct">
                        ✓{' '}
                        <span className="labeled-blank">
                            <span className="inline-fill short" />
                            <span className="sub-caption">(Age/Edad)</span>
                        </span>
                    </span>{' '}
                    nga anyos, nagapuyo sa{' '}
                    <span className="nowrap-punct">
                        ✓{' '}
                        <span className="labeled-blank">
                            <span className="inline-fill blank-addr" />
                            <span className="sub-caption">(Address/Puloy-an)</span>
                        </span>
                        ,
                    </span>
                </p>
                <p>
                    nagapahibalo nga ginpaintindi ako sang doktor nga kinahanglan nga paga-admiton
                    ako / ang akon pasyente nga si{' '}
                    <span className="labeled-blank">
                        <span className="inline-fill blank-name">{patient.inlineName}</span>
                        <span className="sub-caption">(Ngalan sang pasyente)</span>
                    </span>{' '}
                    <span className="labeled-blank">
                        <span className="inline-fill med">{patient.wardRoom}</span>
                        <span className="sub-caption">(Ward/Kwarto)</span>
                    </span>{' '}
                    Apang wala sang bakante nga katre/incubator sa{' '}
                    <span className="labeled-blank">
                        <span className="inline-fill med">{patient.wardRoom}</span>
                        <span className="sub-caption">(Ward/Kwarto)</span>
                    </span>
                </p>
                <p>
                    Wala ako luyag nga magsaylo sa iban nga ospital tungod sa pinansyal nga rason.
                    Luyag ko nga maghulat guid sang bakante nga katre kag ibutang lang anay ako /
                    ang akon pasyente sa lain nga katre sa{' '}
                    <span className="nowrap-punct">
                        <span className="inline-fill wide">{desk.stretcherLocation}</span>.
                    </span>
                </p>
                <p>
                    Akon naintindihan ang mga risgo sa sini nga desisyon suno sa pagpaathag sa
                    akon. Wala sang salabton ang ini nga ospital kung may mahitabo nga komplikasyon
                    sa akon / sa akon pasyente bangud sa sini nga desisyon.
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
