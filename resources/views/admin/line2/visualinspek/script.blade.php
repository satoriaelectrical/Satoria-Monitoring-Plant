@vite(['resources/js/app.js'])

{{-- Data table render --}}
<script type="text/javascript">
    $(document).ready(function () {
        const hourlyChartsConfig = [{
            elementId: 'lineChart1',
            title: 'Speed Conveyor A/jam',
            data: [60, 80, 70, 90, 85, 95, 100, 110, 105, 120, 130, 140, 150, 160, 170],
            color: '#FFA500'
        },
            {
                elementId: 'lineChart3',
                title: 'Speed Conveyor B/jam',
                data: [50, 70, 65, 80, 75, 85, 90, 100, 95, 110, 120, 130, 140, 150, 160],
                color: '#3357FF'
            },
            {
                elementId: 'lineChart6',
                title: 'Speed Conveyor ATV Before/Jam',
                data: [80, 100, 90, 110, 105, 115, 120, 130, 125, 140, 150, 160, 170, 180, 190],
                color: '#900C3F'
            }
        ];

        const dailyChartsConfig = [{
            elementId: 'lineChart2',
            title: 'Qty Botol Perday Conveyor A',
            data: [200, 220, 210, 230, 240, 250, 260, 270, 280, 290, 300, 310, 320, 330, 340],
            color: '#33FF57'
        },
            {
                elementId: 'lineChart4',
                title: 'Qty Botol Perday Conveyor B',
                data: [180, 200, 190, 210, 220, 230, 240, 250, 260, 270, 280, 290, 300, 310, 320],
                color: '#F4C542'
            },
            {
                elementId: 'lineChart5',
                title: 'Qty Botol Perday Data Jam 06',
                data: [70, 90, 85, 100, 95, 105, 110, 120, 115, 130, 140, 150, 160, 170, 180],
                color: '#C70039'
            },
            {
                elementId: 'lineChart7',
                title: 'Qty Conveyor ATV Before/Day',
                data: [220, 240, 230, 250, 260, 270, 280, 290, 300, 310, 320, 330, 340, 350, 360],
                color: '#DAF7A6'
            }
        ];

        // Function to generate hours from 00:00 to 23:00
        function generateHourlyCategories() {
            return Array.from({ length: 24 }, (_, i) => `${i < 10 ? '0' : ''}${i}:00`);
        }

        // Function to initialize an hourly chart
        function initializeHourlyChart(config) {
            const chartEl = document.querySelector(`#${config.elementId}`);
            if (chartEl) {
                const chart = new ApexCharts(chartEl, {
                    chart: {
                        type: 'line',
                        height: 400
                    },
                    series: [{
                        name: config.title,
                        data: config.data
                    }],
                    xaxis: {
                        categories: generateHourlyCategories()
                    },
                    yaxis: {
                        min: 1000,
                        max: 8000,
                        labels: {
                            formatter: val => `${val} botol`
                        }
                    },
                    stroke: {
                        width: 2
                    },
                    markers: {
                        size: 5
                    },
                    tooltip: {
                        y: {
                            formatter: val => `${val} botol`
                        }
                    },
                    annotations: {
                        yaxis: [{
                            y: 5000,
                            borderColor: '#FF0000',
                            label: {
                                text: 'Target 5000 botol',
                                style: {
                                    color: '#FF0000',
                                    background: '#FFF'
                                }
                            }
                        }]
                    }
                });
                chart.render();
                return chart;
            }
        }

        // Function to initialize a daily chart
        function initializeDailyChart(config) {
            const chartEl = document.querySelector(`#${config.elementId}`);
            if (chartEl) {
                const chart = new ApexCharts(chartEl, {
                    chart: {
                        type: 'line',
                        height: 400
                    },
                    series: [{
                        name: config.title,
                        data: config.data
                    }],
                    xaxis: {
                        categories: ['07/12', '08/12', '09/12', '10/12', '11/12', '12/12', '13/12', '14/12', '15/12', '16/12', '17/12', '18/12', '19/12', '20/12', '21/12']
                    },
                    yaxis: {
                        min: 50000,
                        max: 250000,
                        labels: {
                            formatter: val => `${val} botol`
                        }
                    },
                    stroke: {
                        width: 2
                    },
                    markers: {
                        size: 5
                    },
                    tooltip: {
                        y: {
                            formatter: val => `${val} botol`
                        }
                    }
                });
                chart.render();
                return chart;
            }
        }

        // Initialize all hourly charts
        const hourlyCharts = hourlyChartsConfig.map(config => ({
            ...config,
            chart: initializeHourlyChart(config)
        }));

        // Initialize all daily charts
        const dailyCharts = dailyChartsConfig.map(config => ({
            ...config,
            chart: initializeDailyChart(config)
        }));

        // Function to update chart data and x-axis categories
        function updateChart(chartId, newData, newCategories,isHourly = true,min =  50000,max = 250000) {
            const chartConfig = isHourly
                ? hourlyCharts.find(chart => chart.elementId === chartId)
                : dailyCharts.find(chart => chart.elementId === chartId);

            if (chartConfig && chartConfig.chart) {
                chartConfig.chart.updateSeries([{
                    data: newData
                }]);

                chartConfig.chart.updateOptions({
                    xaxis: {
                        categories: newCategories
                    },yaxis: {
                        min: min,
                        max: max,
                    },
                });
            }
        }

        window.Echo.channel('visual-chart-day')
            .listen('visualInspectL2BC', (e) => {
                // console.log(e.messages)
                updateChart('lineChart7', e.messages.dataDay.bottle, e.messages.timeDay, false, e.messages.bottleDay.min, e.messages.bottleDay.max);
                updateChart('lineChart5', e.messages.dataDay.total, e.messages.timeDay, false, e.messages.totalDay.min, e.messages.totalDay.max);
                updateChart('lineChart4', e.messages.dataDay.bottleb, e.messages.timeDay, false, e.messages.bottlebDay.min, e.messages.bottlebDay.max);
                updateChart('lineChart2', e.messages.dataDay.bottlea, e.messages.timeDay, false, e.messages.bottleaDay.min, e.messages.bottleaDay.max);
                updateChart('lineChart6', e.messages.dataHours.sb, e.messages.timeHours, true, e.messages.sb.min, e.messages.sb.max);
                updateChart('lineChart1', e.messages.dataHours.sba, e.messages.timeHours, true, e.messages.sba.min, e.messages.sba.max);
                updateChart('lineChart3', e.messages.dataHours.sbb, e.messages.timeHours, true, e.messages.sbb.min, e.messages.sbb.max);
                // Update elements with the broadcast da
            });

    })

    function setDate() {
        // Get the current date and time
        var date = new Date();

        // Extract the date components
        var day = date.getDate();
        var month = date.getMonth() + 1; // Month is zero-based, so add 1
        var year = date.getFullYear();

        // Extract the time components
        var hours = date.getHours();
        var minutes = date.getMinutes();
        var seconds = date.getSeconds();

        // Pad single digit values with leading zeros
        day = (day < 10) ? '0' + day : day;
        month = (month < 10) ? '0' + month : month;
        hours = (hours < 10) ? '0' + hours : hours;
        minutes = (minutes < 10) ? '0' + minutes : minutes;
        seconds = (seconds < 10) ? '0' + seconds : seconds;

        // Construct the formatted date string
        var formattedDate = day + ':' + month + ':' + year + ' ' + hours + ':' + minutes + ':' + seconds;

        // Update the element with id 'dateCounter' with the formatted date string
        $('#dateCounter').text(formattedDate);
    }

    $(document).ready(function () {
        // window.Echo.
        // console.log(window.Echo)
        window.Echo.channel('visual-inspect-l2')
            .listen('visualInspectL2BC', (e) => {
                // console.log(e)
                // Update elements with the broadcast data
                $('#bottleCounter').text(e.messages.bottle !== null ? e.messages.bottle + " Bottle" : 'N/A');
                $('#bottleCounterChart').text(e.messages.bottle !== null ? e.messages.bottle : 'N/A');
                $('#bottleCounterReject').text(e.messages.reject !== null ? e.messages.reject + " Bottle" : 'N/A');
                $('#bottleCounterTotal').text(e.messages.total !== null ? e.messages.total + " Bottle" : 'N/A');
                $('#bottleCounterTotalChart').text(e.messages.total !== null ? e.messages.total : 0);
                $('#speedCounter').text(e.messages.speedbottle !== null ? e.messages.speedbottle + " Bottle/Hrs" : 'N/A');
                $('#bottleCounterA').text(e.messages.bottlea !== null ? e.messages.bottlea + " Bottle" : 'N/A');
                $('#bottleCounterB').text(e.messages.bottleb !== null ? e.messages.bottleb + " Bottle" : 'N/A');
                $('#speedbottlea').text(e.messages.speedbottlea !== null ? e.messages.speedbottlea + " Bottle/Hrs" : 'N/A');
                $('#speedbottleb').text(e.messages.speedbottleb !== null ? e.messages.speedbottleb + " Bottle/Hrs" : 'N/A');
                $('#dateCounter').text(e.date !== null ? e.date : 'N/A');
            });
    })
</script>
