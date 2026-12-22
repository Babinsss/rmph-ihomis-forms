const MONTHS_FULL = [
    'JANUARY', 'FEBRUARY', 'MARCH', 'APRIL', 'MAY', 'JUNE',
    'JULY', 'AUGUST', 'SEPTEMBER', 'OCTOBER', 'NOVEMBER', 'DECEMBER',
];

const MONTHS_ABBR = [
    'Jan.', 'Feb.', 'Mar.', 'Apr.', 'May', 'Jun.',
    'Jul.', 'Aug.', 'Sep.', 'Oct.', 'Nov.', 'Dec.',
];

export function formatOrdinalDay(day) {
    if (day % 100 >= 11 && day % 100 <= 13) {
        return `${day}TH`;
    }
    const last = day % 10;
    if (last === 1) return `${day}ST`;
    if (last === 2) return `${day}ND`;
    if (last === 3) return `${day}RD`;
    return `${day}TH`;
}

export function parseDateParts(isoDate) {
    let d = new Date();
    if (isoDate) {
        const parts = isoDate.split('-');
        if (parts.length === 3) {
            d = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
        }
    }
    const day = d.getDate();
    const monthIdx = d.getMonth();
    const year = d.getFullYear();
    const mm = String(monthIdx + 1).padStart(2, '0');
    const dd = String(day).padStart(2, '0');

    return {
        month: MONTHS_FULL[monthIdx],
        dayOrdinal: formatOrdinalDay(day),
        year: String(year),
        mmddyyyy: `${mm}/${dd}/${year}`,
        cardDate: `${MONTHS_ABBR[monthIdx]} ${dd}, ${year}`,
    };
}

export function formatSlashDate(isoDate) {
    if (!isoDate) return '';
    const text = String(isoDate).trim().slice(0, 10);
    if (!text) return '';
    if (/^\d{4}-\d{2}-\d{2}$/.test(text)) {
        const [year, month, day] = text.split('-');
        return `${month}/${day}/${year}`;
    }
    if (/^\d{2}\/\d{2}\/\d{4}$/.test(text)) {
        return text;
    }
    return '';
}

export function formatLastNameWithSuffix(last, suffix = '') {
    const l = last?.trim().toUpperCase() || '';
    const s = suffix?.trim().toUpperCase() || '';
    if (l && s) return `${l}, ${s}`;
    return l || s;
}

export function buildInlineName(first, middle, last, suffix = '') {
    const parts = [];
    if (first?.trim()) parts.push(first.trim().toUpperCase());
    if (middle?.trim()) parts.push(`${middle.trim().charAt(0).toUpperCase()}.`);
    const lastPart = formatLastNameWithSuffix(last, suffix);
    if (lastPart) parts.push(lastPart);
    return parts.join(' ');
}
