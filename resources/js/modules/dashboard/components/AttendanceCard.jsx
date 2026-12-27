import { useMemo } from "react";
import { Column } from "@ant-design/charts";
import { Card, theme } from "antd";
import useChartTheme from "../../../hooks/useChartTheme";
import { attendance } from "../data";
import { percent } from "../utils";

const months = attendance.map((month) => ({ ...month, share: percent(month.present, month.total) }));

export default function AttendanceCard({ className }) {
    const { token } = theme.useToken();
    const chartTheme = useChartTheme();

    const chart = useMemo(
        () => ({
            data: months,
            xField: "month",
            yField: "share",
            height: 270,
            scale: { y: { domain: [0, 100] } },
            style: { fill: token.colorPrimary, radiusTopLeft: 4, radiusTopRight: 4, maxWidth: 32 },
            axis: {
                x: { title: false },
                y: { title: false, labelFormatter: (share) => `${share}%` },
            },
            tooltip: {
                title: "month",
                items: [
                    { field: "share", name: "Attendance", valueFormatter: (share) => `${share}%` },
                    { field: "present", name: "Days present" },
                    { field: "total", name: "College days" },
                ],
            },
            theme: chartTheme,
        }),
        [token.colorPrimary, chartTheme]
    );

    return (
        <Card title="My attendance" className={className}>
            <Column {...chart} />
        </Card>
    );
}
