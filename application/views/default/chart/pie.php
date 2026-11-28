<?= $this->template->get_view('elements/page-nav.php'); ?>
<?= $this->template->get_view('elements/timeline/header', ['date_element' => 'header_ymd']); ?>

<div class="container">
    <div class="well well-sm">
        <?= form_open($url['subForm'], ['method' => 'get', 'id' => 'subForm', 'class' => 'form-horizon']); ?>
            <div class="row">
                <div class="col-xs-6">
                    <label>Loại</label>
                    <?= form_dropdown(
                        'inout_type',
                        $select['inout_types'],
                        $inout_type_id,
                        [
                            'class' => 'form-control submit-on-change',
                        ]
                    ); ?>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12">
                    <label class="mt-3 mb-0">
                        <input type="hidden" value="0" name="<?= $field_name = 'only_show_temp_inout'; ?>">
                        <?= form_checkbox(
                            [
                                'name' => $field_name,
                                'value' => '1',
                                'checked' => (bool) $only_show_temp_inout,
                                'class' => 'submit-on-change',
                            ]
                        ); ?>
                        Chỉ hiện dữ liệu Danh nghĩa
                    </label>
                </div>
            </div>
        </form>
    </div>

    <?php if (count(array_filter($list, function ($item) {
        return $item['total'] > 0;
    }))) { ?>
        <div id="chart-box" class="well">
            <div id="pie-chart-area"><canvas></canvas></div>
            <div id="chart-legend"></div>
        </div>

        <style>
            #chart-box {
                width: 100%;
                display: flex;
                flex-direction: column;
                align-items: center;
            }
            #pie-chart-area {
                width: 320px;
                max-width: 100%;
                height: 320px;
                flex: none;
            }
            #chart-legend {
                width: 100%;
                display: grid;
                grid-template-columns: minmax(0, 1fr);
                gap: 0px 28px;
            }
            #chart-legend button {
                display: flex;
                align-items: center;
                gap: 6px;
                width: 100%;
                padding: 4px;
                border: 0;
                background: transparent;
                cursor: pointer;
            }
            #chart-legend button .legend-amount {
                margin-left: auto;
                white-space: nowrap;
            }
            #chart-legend button.is-hidden {
                opacity: 0.45;
                text-decoration: line-through;
            }
            @media (min-width: 768px) {
                #chart-legend {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }
            @media (min-width: 1200px) {
                #chart-legend {
                    grid-template-columns: repeat(3, minmax(0, 1fr));
                }
            }
            @media (min-width: 1600px) {
                #chart-legend {
                    grid-template-columns: repeat(4, minmax(0, 1fr));
                }
            }
        </style>

        <!-- Resources -->
        <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/chart.js@4.6.2/dist/chart.umd.min.js"></script>

        <!-- Chart code -->
        <script type="text/javascript">
            (function(){
                const chartData = <?= json_encode($list); ?>;
                const primaryColor = '#c8c8c8';
                const chartColors = [
                    '#2DD4BF', '#FB7185', '#60A5FA', '#FBBF24', '#A78BFA',
                    '#34D399', '#F472B6', '#38BDF8', '#F87171', '#A3E635',
                    '#E63737', '#27C6CE', '#F46152', '#2EC7E0', '#F18B74',
                    '#37BEE6', '#CE5627', '#52BFF4', '#E0712E', '#74BDF1',
                    '#E68937', '#2778CE', '#F4AD52', '#2E74E0', '#F1C674',
                    '#376CE6', '#CEA327', '#5274F4', '#E0C32E', '#7482F1',
                    '#272BCE', '#3B2EE0', '#5437E6', '#7C52F4', '#A074F1',
                    '#7127CE', '#8E2EE0', '#A637E6', '#5DCE27', '#C752F4',
                    '#DA74F1', '#4FE637', '#BF27CE', '#E02EDF', '#74F17A',
                    '#E637D5', '#27CE3F', '#F452D5', '#2EE058', '#F174CE'
                ];
                const total = chartData.reduce(function(sum, item) {
                    return sum + (parseFloat(item.total) || 0);
                }, 0);

                const centerText = {
                    id: 'centerText',
                    afterDatasetsDraw: function(chart) {
                        const ctx = chart.ctx;
                        const center = chart.getDatasetMeta(0).data[0];
                        if (!center) return;

                        ctx.save();
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        ctx.fillStyle = primaryColor;
                        ctx.font = 'bold 14px Arial';
                        ctx.fillText('Tổng', center.x, center.y - 12);
                        ctx.font = '12px Arial';
                        ctx.fillText(total.toLocaleString(), center.x, center.y + 12);
                        ctx.restore();
                    }
                };

                const htmlLegend = {
                    id: 'htmlLegend',
                    afterUpdate: function(chart) {
                        const legend = document.getElementById('chart-legend');
                        legend.replaceChildren();

                        chart.data.labels.forEach(function(label, index) {
                            const button = document.createElement('button');
                            const color = document.createElement('span');
                            const text = document.createElement('span');
                            const amount = document.createElement('span');
                            const isVisible = chart.getDataVisibility(index);

                            button.type = 'button';
                            button.className = isVisible ? '' : 'is-hidden';
                            button.setAttribute('aria-pressed', String(isVisible));
                            color.style.cssText = 'width: 10px; height: 10px; border-radius: 50%; background-color: '
                                + chart.data.datasets[0].backgroundColor[index];
                            text.textContent = label;
                            amount.className = 'legend-amount';
                            amount.textContent = chart.data.datasets[0].data[index].toLocaleString();
                            button.appendChild(color);
                            button.appendChild(text);
                            button.appendChild(amount);
                            button.addEventListener('click', function() {
                                chart.toggleDataVisibility(index);
                                chart.update();
                            });
                            legend.appendChild(button);
                        });
                    }
                };

                new Chart(document.querySelector('#pie-chart-area canvas').getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: chartData.map(function(item) { return item.category_name; }),
                        datasets: [{
                            data: chartData.map(function(item) { return parseFloat(item.total) || 0; }),
                            backgroundColor: chartColors,
                            borderWidth: 0,
                            hoverOffset: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '35%',
                        layout: { padding: 10 },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.95)',
                                callbacks: {
                                    label: function(context) {
                                        return ` ${context.label}: ${context.raw.toLocaleString()}`;
                                    }
                                }
                            }
                        }
                    },
                    plugins: [centerText, htmlLegend]
                });
            })();
        </script>
    <?php } else { ?>
        <div class="panel panel-default">
            <div class="panel-body">
                <?= settings('err_not_found'); ?>
            </div>
        </div>
    <?php } ?>
</div>
