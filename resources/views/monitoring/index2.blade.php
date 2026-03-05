<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HydroPulse | Dark Monitoring</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass { 
            background: rgba(15, 23, 42, 0.6); 
            backdrop-filter: blur(16px); 
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08); 
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
        }
        .animate-pulse-subtle {
            animation: pulse-subtle 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes pulse-subtle {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: .7; transform: scale(1.05); }
        }
        .status-badge {
            transition: all 0.3s ease;
        }
        .gradient-bg {
            background: radial-gradient(circle at top right, #0f172a 0%, #020617 100%);
        }
        .card-hover:hover {
            transform: translateY(-4px);
            background: rgba(30, 41, 59, 0.7);
            border-color: rgba(255, 255, 255, 0.15);
        }
        .chart-container {
            position: relative;
            height: 350px;
            width: 100%;
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #020617; }
        ::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #334155; }
    </style>
</head>
<body class="gradient-bg text-slate-200 min-h-screen selection:bg-indigo-500/30">

<div class="max-w-7xl mx-auto px-4 py-8 md:py-12">
    
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
        <div>
            <div class="flex items-center gap-2 mb-3">
                <span class="px-3 py-1 bg-indigo-600 text-white text-[10px] font-bold uppercase tracking-widest rounded-full shadow-lg shadow-indigo-900/40">Dark Mode Active</span>
                <span id="sync-status" class="flex items-center gap-1.5 px-3 py-1 bg-slate-900/50 text-emerald-400 text-[10px] font-bold uppercase tracking-widest rounded-full border border-emerald-500/20">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                    Live Sync
                </span>
            </div>
            <h1 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight">
                Hydro<span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400">Pulse</span>
            </h1>
            <p class="text-slate-400 mt-2 font-medium">Advanced Water Quality Intelligence System</p>
        </div>
        <div class="flex gap-3">
            <button onclick="window.location.reload()" class="p-3 bg-slate-900/50 border border-slate-800 rounded-2xl text-slate-400 hover:text-white hover:border-slate-700 transition-all">
                <i data-lucide="refresh-cw" class="w-5 h-5"></i>
            </button>
            <div class="p-3 bg-slate-900/50 border border-slate-800 rounded-2xl flex items-center gap-3 shadow-sm">
                <div class="w-2 h-2 bg-indigo-500 rounded-full animate-ping"></div>
                <span class="text-xs font-semibold text-slate-300 tracking-wide" id="live-timer">Telemetry Streaming</span>
            </div>
        </div>
    </div>

    <!-- Metrics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <!-- pH Card -->
        <div class="glass p-6 md:p-8 rounded-[2rem] transition-all duration-300 card-hover group cursor-default">
            <div class="flex justify-between items-start mb-6">
                <div class="bg-indigo-500/10 p-4 rounded-2xl text-indigo-400 group-hover:scale-110 transition-transform duration-300">
                    <i data-lucide="droplet" class="w-7 h-7"></i>
                </div>
                <div id="ph-status" class="status-badge px-3 py-1 bg-slate-800/50 text-[10px] font-bold text-slate-400 rounded-full uppercase tracking-tighter border border-slate-700">Analyzing...</div>
            </div>
            <p class="text-sm font-semibold text-slate-500 uppercase tracking-widest mb-1">pH Level</p>
            <div class="flex items-baseline gap-2">
                <h3 class="text-5xl font-bold text-white tracking-tighter" id="ph-val">--</h3>
                <span class="text-slate-500 font-medium tracking-tight">pH</span>
            </div>
            <div class="mt-4 w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                <div id="ph-progress" class="h-full bg-indigo-500 transition-all duration-1000 shadow-[0_0_10px_rgba(99,102,241,0.5)]" style="width: 0%"></div>
            </div>
        </div>

        <!-- TDS Card -->
        <div class="glass p-6 md:p-8 rounded-[2rem] transition-all duration-300 card-hover group cursor-default">
            <div class="flex justify-between items-start mb-6">
                <div class="bg-cyan-500/10 p-4 rounded-2xl text-cyan-400 group-hover:scale-110 transition-transform duration-300">
                    <i data-lucide="waves" class="w-7 h-7"></i>
                </div>
                <div id="tds-status" class="status-badge px-3 py-1 bg-slate-800/50 text-[10px] font-bold text-slate-400 rounded-full uppercase tracking-tighter border border-slate-700">Analyzing...</div>
            </div>
            <p class="text-sm font-semibold text-slate-500 uppercase tracking-widest mb-1">Solids (TDS)</p>
            <div class="flex items-baseline gap-2">
                <h3 class="text-5xl font-bold text-white tracking-tighter" id="tds-val">--</h3>
                <span class="text-slate-500 font-medium tracking-tight">PPM</span>
            </div>
            <div class="mt-4 w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                <div id="tds-progress" class="h-full bg-cyan-500 transition-all duration-1000 shadow-[0_0_10px_rgba(6,182,212,0.5)]" style="width: 0%"></div>
            </div>
        </div>

        <!-- Turbidity Card -->
        <div class="glass p-6 md:p-8 rounded-[2rem] transition-all duration-300 card-hover group cursor-default">
            <div class="flex justify-between items-start mb-6">
                <div class="bg-amber-500/10 p-4 rounded-2xl text-amber-400 group-hover:scale-110 transition-transform duration-300">
                    <i data-lucide="eye" class="w-7 h-7"></i>
                </div>
                <div id="turb-status" class="status-badge px-3 py-1 bg-slate-800/50 text-[10px] font-bold text-slate-400 rounded-full uppercase tracking-tighter border border-slate-700">Analyzing...</div>
            </div>
            <p class="text-sm font-semibold text-slate-500 uppercase tracking-widest mb-1">Turbidity</p>
            <div class="flex items-baseline gap-2">
                <h3 class="text-5xl font-bold text-white tracking-tighter" id="turb-val">--</h3>
                <span class="text-slate-500 font-medium tracking-tight">NTU</span>
            </div>
            <div class="mt-4 w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                <div id="turb-progress" class="h-full bg-amber-500 transition-all duration-1000 shadow-[0_0_10px_rgba(245,158,11,0.5)]" style="width: 0%"></div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Chart Section -->
        <div class="lg:col-span-2 bg-slate-900/40 backdrop-blur-md p-8 rounded-[2.5rem] border border-slate-800/50 shadow-2xl">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-xl font-bold flex items-center gap-3 text-white">
                    <div class="p-2 bg-indigo-500/10 text-indigo-400 rounded-xl"><i data-lucide="trending-up" class="w-5 h-5"></i></div>
                    Trend Analytics
                </h2>
                <div class="flex gap-3">
                    <span class="flex items-center gap-1.5 text-[9px] font-bold text-slate-500 uppercase tracking-widest">
                        <span class="w-2 h-2 bg-indigo-500 rounded-full shadow-[0_0_5px_#6366f1]"></span> pH
                    </span>
                    <span class="flex items-center gap-1.5 text-[9px] font-bold text-slate-500 uppercase tracking-widest">
                        <span class="w-2 h-2 bg-cyan-500 rounded-full shadow-[0_0_5px_#06b6d4]"></span> TDS
                    </span>
                    <span class="flex items-center gap-1.5 text-[9px] font-bold text-slate-500 uppercase tracking-widest">
                        <span class="w-2 h-2 bg-amber-500 rounded-full shadow-[0_0_5px_#f59e0b]"></span> Turb
                    </span>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="waterChart"></canvas>
            </div>
        </div>

        <!-- Logs Section -->
        <div class="bg-slate-900/40 backdrop-blur-md rounded-[2.5rem] border border-slate-800/50 shadow-2xl flex flex-col overflow-hidden">
            <div class="p-8 border-b border-slate-800 flex justify-between items-center">
                <h2 class="text-xl font-bold flex items-center gap-3 text-white">
                    <div class="p-2 bg-slate-800 text-slate-400 rounded-xl"><i data-lucide="history" class="w-5 h-5"></i></div>
                    Event Logs
                </h2>
                <span class="px-3 py-1 bg-slate-800/50 text-slate-500 text-[10px] font-bold rounded-full uppercase tracking-tighter border border-slate-700">Real-time History</span>
            </div>
            <div class="flex-grow overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-950/30 text-slate-500 text-[10px] font-bold uppercase tracking-widest border-b border-slate-800">
                        <tr>
                            <th class="px-8 py-4">Time</th>
                            <th class="px-6 py-4 text-center">pH</th>
                            <th class="px-6 py-4 text-center">PPM</th>
                            <th class="px-8 py-4 text-right">NTU</th>
                        </tr>
                    </thead>
                    <tbody id="logsTable" class="divide-y divide-slate-800/50 text-sm">
                        <!-- Rows injected here -->
                    </tbody>
                </table>
            </div>
            <div id="pagination" class="p-6 bg-slate-950/20 border-t border-slate-800 flex justify-center gap-2"></div>
        </div>
    </div>
</div>

<script>
let chart;
let currentPage = 1;
lucide.createIcons();

function getStatus(type, val) {
    if (type === 'ph') {
        if (val >= 6.5 && val <= 8.5) return { label: 'Optimal', color: 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' };
        if (val < 6.0 || val > 9.0) return { label: 'Hazard', color: 'bg-rose-500/10 text-rose-400 border-rose-500/20' };
        return { label: 'Unstable', color: 'bg-amber-500/10 text-amber-400 border-amber-500/20' };
    }
    if (type === 'tds') {
        if (val < 300) return { label: 'Pristine', color: 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' };
        if (val < 600) return { label: 'Safe', color: 'bg-cyan-500/10 text-cyan-400 border-cyan-500/20' };
        return { label: 'Fair', color: 'bg-amber-500/10 text-amber-400 border-amber-500/20' };
    }
    if (type === 'turb') {
        if (val < 5) return { label: 'Crystal', color: 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' };
        if (val < 10) return { label: 'Cloudy', color: 'bg-cyan-500/10 text-cyan-400 border-cyan-500/20' };
        return { label: 'Muddy', color: 'bg-rose-500/10 text-rose-400 border-rose-500/20' };
    }
}

function updateStatusBadge(id, statusData) {
    const el = document.getElementById(id);
    el.innerText = statusData.label;
    el.className = `status-badge px-3 py-1 ${statusData.color} text-[10px] font-bold rounded-full uppercase tracking-tighter border`;
}

function initChart(labels, ph, turb, tds) {
    const ctx = document.getElementById('waterChart').getContext('2d');
    
    chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                { 
                    label: 'pH', 
                    data: ph, 
                    borderColor: '#6366f1', 
                    borderWidth: 3,
                    backgroundColor: 'transparent',
                    tension: 0.4, 
                    pointBackgroundColor: '#6366f1',
                    pointBorderColor: '#0f172a',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: false 
                },
                { 
                    label: 'TDS', 
                    data: tds, 
                    borderColor: '#06b6d4', 
                    borderWidth: 3,
                    backgroundColor: 'transparent',
                    tension: 0.4, 
                    pointBackgroundColor: '#06b6d4',
                    pointBorderColor: '#0f172a', pointBorderWidth: 2,
                    pointRadius: 4,
                    fill: false 
                },
                { 
                    label: 'Turbidity', 
                    data: turb, 
                    borderColor: '#f59e0b', 
                    borderWidth: 3,
                    backgroundColor: 'transparent',
                    tension: 0.4, 
                    pointBackgroundColor: '#f59e0b',
                    pointBorderColor: '#0f172a', pointBorderWidth: 2,
                    pointRadius: 4,
                    fill: false 
                }
            ]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.95)',
                    titleColor: '#f8fafc',
                    bodyColor: '#cbd5e1',
                    bodyFont: { family: "'Outfit', sans-serif" },
                    padding: 12,
                    cornerRadius: 12,
                    displayColors: true,
                    borderColor: 'rgba(255,255,255,0.1)',
                    borderWidth: 1
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(51, 65, 85, 0.2)', drawBorder: false },
                    ticks: { color: '#64748b', font: { family: "'Outfit', sans-serif", size: 10 } }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#64748b', font: { family: "'Outfit', sans-serif", size: 10 } }
                }
            }
        }
    });
}

async function refreshData() {
    try {
        const res = await fetch('/monitoring/data');
        const data = await res.json();

        if (data.current) {
            const ph = data.current.ph || 0;
            const tds = data.current.tds || 0;
            const turb = data.current.turbidity || 0;

            document.getElementById('ph-val').innerText = ph.toFixed(2);
            document.getElementById('tds-val').innerText = Math.round(tds);
            document.getElementById('turb-val').innerText = turb.toFixed(2);

            document.getElementById('ph-progress').style.width = `${(ph/14)*100}%`;
            document.getElementById('tds-progress').style.width = `${Math.min((tds/1000)*100, 100)}%`;
            document.getElementById('turb-progress').style.width = `${Math.min((turb/100)*100, 100)}%`;

            updateStatusBadge('ph-status', getStatus('ph', ph));
            updateStatusBadge('tds-status', getStatus('tds', tds));
            updateStatusBadge('turb-status', getStatus('turb', turb));
        }

        if (!chart) {
            initChart(data.labels, data.ph, data.turbidity, data.tds);
        } else {
            chart.data.labels = data.labels;
            chart.data.datasets[0].data = data.ph;
            chart.data.datasets[1].data = data.turbidity;
            chart.data.datasets[2].data = data.tds;
            chart.update('none');
        }
    } catch (e) { 
        console.error(e);
        document.getElementById('sync-status').className = "flex items-center gap-1.5 px-3 py-1 bg-red-500/10 text-rose-400 text-[10px] font-bold uppercase tracking-widest rounded-full border border-rose-500/20";
        document.getElementById('sync-status').innerHTML = '<span class="w-1.5 h-1.5 bg-rose-500 rounded-full animate-ping"></span> Offline';
    }
}

async function loadLogs(page = currentPage) {
    currentPage = page;
    const res = await fetch(`/monitoring/logs?page=${page}`);
    const result = await res.json();

    let html = '';
    result.data.forEach(log => {
        const timeStr = log.timestamp || '-';
        html += `
            <tr class="hover:bg-slate-800/30 transition-colors">
                <td class="px-8 py-5 text-slate-500 font-medium">${timeStr}s</td>
                <td class="px-6 py-5 text-center font-bold text-indigo-400">${parseFloat(log.ph).toFixed(2)}</td>
                <td class="px-6 py-5 text-center font-bold text-cyan-400">${Math.round(log.tds)}</td>
                <td class="px-8 py-5 text-right font-bold text-amber-400">${parseFloat(log.turbidity).toFixed(2)}</td>
            </tr>`;
    });
    document.getElementById('logsTable').innerHTML = html || '<tr><td colspan="4" class="text-center py-12 text-slate-600 font-medium italic">No telemetry data cached</td></tr>';

    let pgHtml = '';
    const totalPages = Math.ceil(result.total / 5);
    for (let i = 1; i <= totalPages; i++) {
        if(i > 5) break; 
        const active = i === currentPage;
        pgHtml += `
            <button onclick="loadLogs(${i})" class="w-8 h-8 flex items-center justify-center rounded-xl text-xs font-bold transition-all ${active ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-900/40' : 'bg-slate-800 text-slate-500 hover:text-white border border-slate-700'}">
                ${i}
            </button>`;
    }
    document.getElementById('pagination').innerHTML = pgHtml;
}

// Initial Run
refreshData();
loadLogs();
setInterval(refreshData, 3000);
setInterval(() => { if(currentPage === 1) loadLogs(1); }, 5000);
</script>
</body>
</html>