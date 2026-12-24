import ApexCharts from 'apexcharts';

const isDark = () => document.documentElement.classList.contains('dark');

/**
 * Renders a monthly bar chart from
 * `<div data-admin-chart="monthly-sales" data-config='{"categories":[],"data":[],"seriesName":""}'>`
 * and rebuilds it whenever the light / dark theme is toggled.
 */
function monthlySales(el) {
    const { categories, data, seriesName } = JSON.parse(el.dataset.config || '{}');

    const build = (dark) => ({
        series: [{ name: seriesName, data }],
        colors: ['#465FFF'],
        chart: { fontFamily: 'Outfit, sans-serif', type: 'bar', height: 280, toolbar: { show: false }, background: 'transparent' },
        plotOptions: { bar: { columnWidth: '42%', borderRadius: 8, borderRadiusApplication: 'end' } },
        dataLabels: { enabled: false },
        stroke: { show: false },
        xaxis: {
            categories,
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: { style: { colors: dark ? '#94A3B8' : '#475467', fontFamily: 'Outfit, sans-serif' } },
        },
        yaxis: {
            labels: {
                style: { colors: dark ? '#94A3B8' : '#475467', fontFamily: 'Outfit, sans-serif' },
                formatter: (val) => `$${Number(val).toLocaleString()}`,
            },
        },
        grid: { borderColor: dark ? '#1E2640' : '#F2F4F7', yaxis: { lines: { show: true } }, xaxis: { lines: { show: false } } },
        legend: { show: false },
        theme: { mode: dark ? 'dark' : 'light' },
        tooltip: { y: { formatter: (val) => `$${Number(val).toLocaleString(undefined, { minimumFractionDigits: 2 })}` } },
    });

    const chart = new ApexCharts(el, build(isDark()));
    chart.render();
    new MutationObserver(() => chart.updateOptions(build(isDark()))).observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['class'],
    });
}

const charts = { 'monthly-sales': monthlySales };

export function initCharts() {
    document.querySelectorAll('[data-admin-chart]').forEach((el) => charts[el.dataset.adminChart]?.(el));
}
