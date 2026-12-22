export default function FormHeader({
    title,
    docNo,
    revNo = '00',
    docPrefix = 'Document No:',
    compact = false,
}) {
    return (
        <table className="rmph-header" style={compact ? { marginBottom: '4px' } : undefined}>
            <tbody>
                <tr>
                    <td className="logo-cell" style={compact ? { width: '54px' } : undefined}>
                        <img
                            src="/assets/logo_capiz.jpg"
                            alt="Province of Capiz"
                            style={compact ? { width: '44px', height: '44px' } : undefined}
                        />
                    </td>
                    <td className="title-cell">
                        <div className="title-top" style={compact ? { fontSize: '7.5pt' } : undefined}>
                            Document Title:
                        </div>
                        <div
                            className="title-main"
                            style={compact ? { fontSize: '10pt', padding: '3px' } : undefined}
                        >
                            {title}
                        </div>
                        <div className="title-docno" style={compact ? { fontSize: '8pt' } : undefined}>
                            {docPrefix}&nbsp;&nbsp;&nbsp;{docNo}
                        </div>
                    </td>
                    <td
                        className="rev-cell"
                        style={compact ? { width: '46px', fontSize: '8.5pt' } : undefined}
                    >
                        Rev No
                        <br />
                        {revNo}
                    </td>
                    <td className="philhealth-cell" style={compact ? { width: '62px' } : undefined}>
                        <img
                            src="/assets/logo_rmph.jpg"
                            alt="RMPH"
                            style={compact ? { width: '36px', height: '36px' } : undefined}
                        />
                        <div
                            className="philhealth-badge"
                            style={compact ? { fontSize: '5.8pt' } : undefined}
                        >
                            PHILHEALTH
                            <br />
                            ACCREDITED
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    );
}
