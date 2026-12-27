import { Card, Progress, Table, theme } from "antd";
import { lastExam } from "../data";
import { percent } from "../utils";

function Percentage({ value }) {
    const { token } = theme.useToken();
    return <Progress percent={value} size="small" status="normal" strokeColor={token.colorPrimary} className="m-0 min-w-28" />;
}

const columns = [
    { title: "Subject", dataIndex: "subject" },
    { title: "Marks", key: "marks", render: (_, { marks, total }) => `${marks} / ${total}` },
    {
        title: "Percentage",
        key: "percentage",
        render: (_, { marks, total }) => <Percentage value={percent(marks, total)} />,
    },
];

export default function ResultsCard({ className }) {
    return (
        <Card title={`My results: ${lastExam.name}`} className={className} classNames={{ body: "p-0" }}>
            <Table
                rowKey="subject"
                columns={columns}
                dataSource={lastExam.results}
                pagination={false}
                scroll={{ x: "max-content" }}
            />
        </Card>
    );
}
