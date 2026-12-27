// Sample figures of one student until Laravel has the dashboard's API. Then
// replace them with a TanStack Query hook and take the "Sample data" tags off.

// Days of this session.
export const attendance = [
    { month: "Aug", present: 20, total: 22 },
    { month: "Sep", present: 23, total: 25 },
    { month: "Oct", present: 21, total: 26 },
    { month: "Nov", present: 23, total: 24 },
    { month: "Dec", present: 18, total: 20 },
];

// Rupees.
export const fees = [
    { month: "December 2026", amount: 8500, dueDate: "2027-01-05", status: "Unpaid" },
    { month: "November 2026", amount: 8500, dueDate: "2026-11-10", status: "Paid" },
    { month: "October 2026", amount: 8500, dueDate: "2026-10-10", status: "Paid" },
    { month: "September 2026", amount: 8500, dueDate: "2026-09-10", status: "Paid" },
];

export const classesToday = [
    { time: "08:30", subject: "Mathematics", teacher: "Imran Yousaf", room: "Room 12" },
    { time: "09:20", subject: "Physics", teacher: "Sadia Malik", room: "Lab 2" },
    { time: "10:10", subject: "English", teacher: "Nadia Rauf", room: "Room 12" },
    { time: "11:30", subject: "Computer Science", teacher: "Kamran Shah", room: "Computer Lab" },
    { time: "12:20", subject: "Urdu", teacher: "Tahir Mehmood", room: "Room 8" },
];

export const lastExam = {
    name: "Mid-term exam",
    results: [
        { subject: "Mathematics", marks: 82, total: 100 },
        { subject: "Physics", marks: 61, total: 85 },
        { subject: "English", marks: 74, total: 100 },
        { subject: "Computer Science", marks: 68, total: 75 },
        { subject: "Urdu", marks: 77, total: 100 },
    ],
};
