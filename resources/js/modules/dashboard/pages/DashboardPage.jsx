import { CheckCircleOutlined, ReadOutlined, TrophyOutlined, WalletOutlined } from "@ant-design/icons";
import { Tag } from "antd";
import { useUser } from "../../../hooks/useAuth";
import PageHeader from "../../../components/PageHeader";
import StatCard from "../../../components/StatCard";
import AttendanceCard from "../components/AttendanceCard";
import ClassesCard from "../components/ClassesCard";
import FeesCard from "../components/FeesCard";
import ResultsCard from "../components/ResultsCard";
import { attendance, classesToday, fees, lastExam } from "../data";
import { percent, sum } from "../utils";

const stats = [
    {
        title: "My attendance",
        value: percent(sum(attendance, "present"), sum(attendance, "total")),
        suffix: "%",
        icon: <CheckCircleOutlined />,
    },
    {
        title: "Fee to pay",
        value: sum(fees.filter(({ status }) => status === "Unpaid"), "amount"),
        prefix: "Rs",
        icon: <WalletOutlined />,
        tone: "bg-amber-500/10 text-amber-500",
    },
    {
        title: lastExam.name,
        value: percent(sum(lastExam.results, "marks"), sum(lastExam.results, "total")),
        suffix: "%",
        icon: <TrophyOutlined />,
        tone: "bg-green-500/10 text-green-500",
    },
    {
        title: "Classes today",
        value: classesToday.length,
        icon: <ReadOutlined />,
        tone: "bg-purple-500/10 text-purple-500",
    },
];

export default function DashboardPage() {
    const { name } = useUser();

    return (
        <div className="grid gap-4">
            <PageHeader
                title={`Welcome, ${name}`}
                subtitle="Your attendance, classes, results and fees at a glance."
                titleExtra={<Tag color="warning">Sample data</Tag>}
            />
            <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                {stats.map((stat) => (
                    <StatCard key={stat.title} {...stat} />
                ))}
            </div>
            <div className="grid gap-4 xl:grid-cols-5">
                <AttendanceCard className="min-w-0 xl:col-span-3" />
                <ClassesCard className="min-w-0 xl:col-span-2" />
            </div>
            <div className="grid gap-4 xl:grid-cols-2">
                <ResultsCard className="min-w-0" />
                <FeesCard className="min-w-0" />
            </div>
        </div>
    );
}
