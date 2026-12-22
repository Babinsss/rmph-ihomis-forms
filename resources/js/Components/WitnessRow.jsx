export default function WitnessRow({
    leftValue,
    rightValue,
    leftLabel,
    rightLabel,
    style,
}) {
    return (
        <div className="witness-row" style={style}>
            <div className="witness-col">
                <div className="witness-line">{leftValue}</div>
                <div className="witness-label">{leftLabel}</div>
            </div>
            <div className="witness-col">
                <div className="witness-line">{rightValue}</div>
                <div className="witness-label">{rightLabel}</div>
            </div>
        </div>
    );
}
