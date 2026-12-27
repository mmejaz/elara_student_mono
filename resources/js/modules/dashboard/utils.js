export const percent = (part, total) => Math.round((part / total) * 100);

export const sum = (rows, key) => rows.reduce((total, row) => total + row[key], 0);
