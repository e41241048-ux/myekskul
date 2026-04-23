export const initChartDonut = () => {
    const chartElement = document.querySelector('#chartDonut');
    if (!chartElement) return;

    const dashboardChartDonut = window?.dashboardChartDonut;
    const series = Array.isArray(dashboardChartDonut?.series)
        ? dashboardChartDonut.series
        : [40, 30, 20, 10];
    const labels = Array.isArray(dashboardChartDonut?.labels)
        ? dashboardChartDonut.labels
        : ['Downloads', 'Apps', 'Documents', 'Media'];
    const totalValue = Number.isFinite(Number(dashboardChartDonut?.total))
        ? Number(dashboardChartDonut.total)
        : series.reduce((sum, val) => sum + Number(val || 0), 0);

    const totalLabelText = typeof dashboardChartDonut?.totalLabel === 'string'
        ? dashboardChartDonut.totalLabel
        : 'Total';

    const colors = Array.isArray(dashboardChartDonut?.colors)
        ? dashboardChartDonut.colors
        : ['#7C7CF8', '#FF8A3D', '#F4B740', '#2FD47C', '#60A5FA'];

    const chartOptions = {
        series,
        labels,
        colors,
        chart: {
            fontFamily: 'Outfit, sans-serif',
            type: 'donut',
            height: 300,
        },
        stroke: {
            width: 0,
        },
        dataLabels: {
            enabled: false,
        },
        legend: {
            show: true,
            position: 'bottom',
            fontSize: '14px',
            fontWeight: 500,
            markers: {
                size: 10,
                shape: 'circle',
                radius: 99,
            },
            itemMargin: {
                horizontal: 10,
                vertical: 6,
            },
        },
        plotOptions: {
            pie: {
                    donut: {
                    size: '70%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: totalLabelText,
                            fontSize: '14px',
                            fontWeight: 600,
                            formatter: () => 'Rp ' + totalValue.toLocaleString('id-ID'),
                        },
                        value: {
                            fontSize: '22px',
                            fontWeight: 700,
                            color: '#111827',
                        },
                    },
                },
            },
        },
        tooltip: {
            y: {
                formatter: (val) => `Rp ${Number(val || 0).toLocaleString('id-ID')}`,
            },
        },
    };

    const chart = new ApexCharts(chartElement, chartOptions);
    chart.render();
    return chart;
};

export default initChartDonut;
