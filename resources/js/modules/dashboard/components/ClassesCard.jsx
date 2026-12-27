import { Card } from "antd";
import { classesToday } from "../data";

export default function ClassesCard({ className }) {
    return (
        <Card title="Today's classes" className={className} classNames={{ body: "px-6 py-2" }}>
            <ul className="m-0 list-none divide-y divide-divider p-0">
                {classesToday.map(({ time, subject, teacher, room }) => (
                    <li key={time} className="flex items-center gap-4 py-2.5">
                        <span className="flex-none rounded-app bg-primary/10 px-2.5 py-1 font-semibold text-ink tabular-nums">
                            {time}
                        </span>
                        <span className="min-w-0 flex-1">
                            <span className="block truncate font-semibold">{subject}</span>
                            <span className="block truncate text-xs text-muted">{teacher}</span>
                        </span>
                        <span className="flex-none text-muted">{room}</span>
                    </li>
                ))}
            </ul>
        </Card>
    );
}
