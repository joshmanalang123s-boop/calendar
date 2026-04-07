<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Northwind Orders Calendar</title>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            min-height: 100vh;
        }
        header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 24px 32px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }
        header h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 300;
            letter-spacing: 2px;
        }
        .page-content {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 24px;
            padding: 24px;
            max-width: 1400px;
            margin: 0 auto;
        }
        .main-panel {
            display: grid;
            gap: 24px;
        }
        #calendar {
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            padding: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        #calendar:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }
        #chart-card {
            height: 360px;
            overflow: hidden;
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            padding: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        #chart-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }
        .chart-container {
            height: 360px;
            overflow: hidden;
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            padding: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .chart-container:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }
        #chart-card canvas,
        .chart-container canvas {
            width: 100% !important;
            height: 100% !important;
        }
        #reports-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 24px;
            margin-top: 24px;
        }
        .side-panel {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .panel-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            padding: 24px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .panel-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }
        .panel-card h2 {
            margin: 0 0 16px;
            font-size: 1.2rem;
            color: #2c3e50;
            font-weight: 600;
        }
        .panel-card p {
            margin: 10px 0;
            line-height: 1.6;
            color: #555;
        }
        .panel-card label {
            display: block;
            margin-bottom: 10px;
            font-size: 1rem;
            color: #2c3e50;
            font-weight: 500;
        }
        .panel-card input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e1e8ed;
            border-radius: 12px;
            font-size: 1rem;
            box-sizing: border-box;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .panel-card input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .filter-row {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 16px;
        }
        .button-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .button-row button {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .button-row button:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(102, 126, 234, 0.3);
        }
        .button-row button.secondary {
            background: linear-gradient(135deg, #95a5a6 0%, #7f8c8d 100%);
        }
        .button-row button.secondary:hover {
            box-shadow: 0 4px 16px rgba(127, 140, 141, 0.3);
        }
        .loading {
            text-align: center;
            padding: 48px 0;
            color: #666;
            font-style: italic;
        }
        .event-title {
            font-weight: 700;
            margin-bottom: 12px;
            color: #2c3e50;
            font-size: 1.1rem;
        }
        @media (max-width: 768px) {
            .page-content {
                grid-template-columns: 1fr;
                padding: 16px;
            }
            #reports-grid {
                grid-template-columns: 1fr;
            }
            header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>📅 Northwind Orders Dashboard</h1>
    </header>
    <div class="page-content">
        <div class="main-panel">
            <div id="calendar"></div>
            <div class="panel-card" id="chart-card">
                <h2>Order volume</h2>
                <canvas id="ordersChart" width="400" height="240"></canvas>
            </div>
            <div id="reports-grid">
                <div class="panel-card chart-container">
                    <h2>Annual Revenue</h2>
                    <canvas id="annualRevenueChart"></canvas>
                </div>
                <div class="panel-card chart-container">
                    <h2>Top 10 Customers</h2>
                    <canvas id="topCustomersChart"></canvas>
                </div>
                <div class="panel-card chart-container">
                    <h2>Best-Selling Products</h2>
                    <canvas id="bestSellingChart"></canvas>
                </div>
                <div class="panel-card chart-container">
                    <h2>Revenue by Product</h2>
                    <canvas id="revenueByProductChart"></canvas>
                </div>
            </div>
        </div>
        <div class="side-panel">
            <div class="panel-card">
                <h2>Filter orders</h2>
                <div class="filter-row">
                    <label for="search-input">Search order, customer, or ship name</label>
                    <input id="search-input" type="text" placeholder="Search term..." />
                </div>
                <div class="filter-row">
                    <label for="start-date">Start date</label>
                    <input id="start-date" type="date" />
                </div>
                <div class="filter-row">
                    <label for="end-date">End date</label>
                    <input id="end-date" type="date" />
                </div>
                <div class="button-row">
                    <button id="filter-button">Apply filter</button>
                    <button id="reset-button" type="button" class="secondary">Reset</button>
                </div>
            </div>
            <div class="panel-card">
                <h2>Event Details</h2>
                <div id="event-details">
                    <p>Select an order on the calendar to see details.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const calendarEl = document.getElementById('calendar');
            const detailsEl = document.getElementById('event-details');
            const searchInput = document.getElementById('search-input');
            const startDateInput = document.getElementById('start-date');
            const endDateInput = document.getElementById('end-date');
            const filterButton = document.getElementById('filter-button');
            const resetButton = document.getElementById('reset-button');

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                height: 'auto',
                eventDisplay: 'block',
                eventColor: '#667eea',
                eventTextColor: '#fff',
                events: [],
                eventClick: function(info) {
                    const event = info.event;
                    const props = event.extendedProps;
                    detailsEl.innerHTML = `
                        <div class="event-title">${event.title}</div>
                        <p><strong>Customer:</strong> ${props.customerId || 'N/A'}</p>
                        <p><strong>Employee:</strong> ${props.employeeId || 'N/A'}</p>
                        <p><strong>Order Date:</strong> ${props.orderDate || event.startStr}</p>
                        <p><strong>Required Date:</strong> ${props.requiredDate || 'N/A'}</p>
                        <p><strong>Ship Date:</strong> ${props.shippedDate || 'Pending'}</p>
                        <p><strong>Ship Name:</strong> ${props.shipName || 'N/A'}</p>
                    `;
                }
            });

            calendar.render();

            const chartCtx = document.getElementById('ordersChart').getContext('2d');
            const annualCtx = document.getElementById('annualRevenueChart').getContext('2d');
            const topCustomersCtx = document.getElementById('topCustomersChart').getContext('2d');
            const bestSellingCtx = document.getElementById('bestSellingChart').getContext('2d');
            const revenueByProductCtx = document.getElementById('revenueByProductChart').getContext('2d');

            let orderChart = null;
            let annualChart = null;
            let topCustomersChart = null;
            let bestSellingChart = null;
            let revenueByProductChart = null;

            const formatMonthLabel = (key) => {
                const [year, month] = key.split('-').map(Number);
                const date = new Date(year, month - 1, 1);
                return date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
            };

            const createBarChart = (ctx, existingChart, labels, data, label, color, xLabel = 'Category') => {
                const chartData = {
                    labels,
                    datasets: [{
                        label,
                        data,
                        backgroundColor: color,
                        borderColor: '#163f6e',
                        borderWidth: 1,
                        borderRadius: 6,
                        maxBarThickness: 48
                    }]
                };

                const chartConfig = {
                    type: 'bar',
                    data: chartData,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { mode: 'index', intersect: false }
                        },
                        scales: {
                            x: { title: { display: true, text: xLabel } },
                            y: {
                                beginAtZero: true,
                                title: { display: true, text: label }
                            }
                        }
                    }
                };

                if (existingChart) {
                    existingChart.destroy();
                }

                return new Chart(ctx, chartConfig);
            };

            const updateChart = (events) => {
                const counts = {};

                events.forEach((event) => {
                    const date = event.start;
                    if (!date) return;
                    const d = new Date(date);
                    if (Number.isNaN(d.getTime())) return;
                    const key = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}`;
                    counts[key] = (counts[key] || 0) + 1;
                });

                const labels = Object.keys(counts).sort();
                const data = labels.map((label) => counts[label]);

                orderChart = createBarChart(
                    chartCtx,
                    orderChart,
                    labels.map(formatMonthLabel),
                    data,
                    'Order count',
                    '#667eea',
                    'Month'
                );
            };

            const loadReports = () => {
                const query = buildQuery();
                const url = query ? `fetch_reports.php?${query}` : 'fetch_reports.php';

                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        if (!data || !Array.isArray(data.annualRevenue)) {
                            throw new Error('Invalid report data');
                        }

                        annualChart = createBarChart(
                            annualCtx,
                            annualChart,
                            data.annualRevenue.map(item => item.year),
                            data.annualRevenue.map(item => Number(item.revenue)),
                            'Revenue',
                            '#764ba2'
                        );

                        bestSellingChart = createBarChart(
                            bestSellingCtx,
                            bestSellingChart,
                            data.bestSellingProducts.map(item => item.productName),
                            data.bestSellingProducts.map(item => Number(item.totalQuantity)),
                            'Units sold',
                            '#667eea'
                        );

                        revenueByProductChart = createBarChart(
                            revenueByProductCtx,
                            revenueByProductChart,
                            data.revenueByProduct.map(item => item.productName),
                            data.revenueByProduct.map(item => Number(item.revenue)),
                            'Revenue',
                            '#2d8f5f'
                        );

                        topCustomersChart = createBarChart(
                            topCustomersCtx,
                            topCustomersChart,
                            data.topCustomers.map(item => item.customerName),
                            data.topCustomers.map(item => Number(item.spent)),
                            'Amount spent',
                            '#c95f3f'
                        );
                    })
                    .catch(error => {
                        console.error('Report load error:', error);
                    });
            };

            const buildQuery = () => {
                const params = new URLSearchParams();
                const search = searchInput.value.trim();
                const startDate = startDateInput.value;
                const endDate = endDateInput.value;

                if (search) {
                    params.set('search', search);
                }
                if (startDate) {
                    params.set('startDate', startDate);
                }
                if (endDate) {
                    params.set('endDate', endDate);
                }

                return params.toString();
            };

            const loadEvents = () => {
                detailsEl.innerHTML = '<div class="loading">Loading orders...</div>';
                const query = buildQuery();
                const url = query ? `fetch_orders.php?${query}` : 'fetch_orders.php';

                fetch(url)
                    .then(response => response.json())
                    .then(events => {
                        if (!Array.isArray(events)) {
                            throw new Error('Invalid event data');
                        }

                        calendar.removeAllEventSources();
                        calendar.removeAllEvents();
                        calendar.addEventSource(events);
                        updateChart(events);
                        loadReports();

                        if (events.length > 0) {
                            calendar.gotoDate(events[0].start);
                            detailsEl.innerHTML = '<p>Select an order on the calendar to see details.</p>';
                        } else {
                            detailsEl.innerHTML = '<div class="loading">No orders match the filter.</div>';
                        }
                    })
                    .catch(error => {
                        detailsEl.innerHTML = '<div class="loading">Unable to load order events.</div>';
                        console.error('Calendar load error:', error);
                    });
            };

            filterButton.addEventListener('click', loadEvents);
            resetButton.addEventListener('click', function () {
                searchInput.value = '';
                startDateInput.value = '';
                endDateInput.value = '';
                loadEvents();
            });

            loadEvents();
        });
    </script>
</body>
</html>
