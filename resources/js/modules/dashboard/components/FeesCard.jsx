import { CheckCircleOutlined, ClockCircleOutlined } from "@ant-design/icons";
import { Card, Table, Tag } from "antd";
import formatDate from "../../../utils/formatDate";
import { fees } from "../data";

const STATUS = {
    Paid: { color: "success", icon: <CheckCircleOutlined /> },
    Unpaid: { color: "warning", icon: <ClockCircleOutlined /> },
};

const columns = [
    { title: "Month", dataIndex: "month" },
    { title: "Amount", dataIndex: "amount", render: (amount) => `Rs ${amount.toLocaleString("en")}` },
    { title: "Due date", dataIndex: "dueDate", render: formatDate, responsive: ["md"] },
    {
        title: "Status",
        dataIndex: "status",
        render: (status) => <Tag {...STATUS[status]}>{status}</Tag>,
    },
];

export default function FeesCard({ className }) {
    return (
        <Card title="My fees" className={className} classNames={{ body: "p-0" }}>
            <Table
                rowKey="month"
                columns={columns}
                dataSource={fees}
                pagination={false}
                scroll={{ x: "max-content" }}
            />
        </Card>
    );
}
