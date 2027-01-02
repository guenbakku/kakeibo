<?= $this->template->get_view('elements/page-nav.php'); ?>
<?= $this->template->get_view('elements/timeline/header', ['date_element' => 'header_ym']); ?>

<div class="container">
    <div id="chartdiv" class="well"><canvas></canvas></div>

    <style>
        #chartdiv {
            width: 100%;
            min-height: 300px;
        }
    </style>

    <!-- Resources -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/chart.js@4.6.2/dist/chart.umd.min.js"></script>

    <!-- Chart code -->
    <script type="text/javascript">
        (function(){
            const chartData = <?= json_encode($list); ?>;
            const dateFormatType = <?= json_encode($dateFormatType); ?>;
            const primaryColor = '#c8c8c8';

            // Store the maximum formatted string length across income, expense, and balance per date label.
            const maxValueLengths = Object.fromEntries(
                chartData.map((item) => {
                    const maxLength = Math.max(
                        0,
                        ...['thu', 'chi', 'chenh_lech'].map((key) => {
                            const numericValue = Number.parseFloat(item[key]);
                            const safeValue = Number.isNaN(numericValue) ? 0 : numericValue;
                            return safeValue.toLocaleString().length;
                        })
                    );

                    return [item.transaction_date, maxLength];
                })
            );

            new Chart(document.querySelector('#chartdiv canvas').getContext('2d'), {
                data: {
                    labels: chartData.map(function(item) { return item.transaction_date; }),
                    datasets: [
                        {
                            type: 'line',
                            label: 'Chênh lệch lũy kế',
                            data: chartData.map(function(item) { return parseFloat(item.chenh_lech) || 0; }),
                            borderColor: '#F8FAFC',
                            backgroundColor: '#F8FAFC',
                            borderWidth: 3,
                            pointRadius: 0,
                            tension: 0.1
                        },
                        {
                            type: 'bar',
                            label: 'Thu',
                            data: chartData.map(function(item) { return parseFloat(item.thu) || 0; }),
                            backgroundColor: '#2DD4BF',
                            grouped: false,
                            borderWidth: 0
                        },
                        {
                            type: 'bar',
                            label: 'Chi',
                            data: chartData.map(function(item) { return parseFloat(item.chi) || 0; }),
                            backgroundColor: '#FB7185',
                            grouped: false,
                            borderWidth: 0
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    scales: {
                        x: {
                            stacked: false,
                            border: { color: primaryColor },
                            grid: { display: false },
                            ticks: {
                                color: primaryColor,
                                callback: function(value) {
                                    const label = this.getLabelForValue(value);
                                    switch (dateFormatType) {
                                        case 'ym':
                                            return label.slice(8, 10);
                                        case 'y':
                                            return label.slice(5, 7);
                                        default:
                                            return label.slice(0, 4);
                                    }
                                }
                            }
                        },
                        y: {
                            display: false,
                            beginAtZero: true,

                        }
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            align: 'middle',
                            labels: { color: primaryColor }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.95)',
                            bodyFont: { family: 'monospace' },
                            callbacks: {
                                label: function(context) {
                                    const tooltipLabel = context.dataset.label.padEnd(18);
                                    const chartLabel = context.chart.data.labels[context.dataIndex];
                                    const value = context.raw.toLocaleString().padStart(maxValueLengths[chartLabel] || 0);
                                    return ` ${tooltipLabel}${value}`;
                                }
                            }
                        }
                    }
                }
            });
        })();
    </script>
</div>
