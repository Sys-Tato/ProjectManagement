@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
    </div>

    <!-- Stats Card -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">

        <!-- Total Quotations Card -->
        <div class="bg-white rounded-lg shadow p-3 border-l-4 border-red-500 hover:shadow-md transition duration-300">
            <div class="flex items-center gap-3">
                <div class="bg-red-100 rounded-lg p-2 flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Quotations</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalQuotations ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Total Amount Card -->
        <div class="bg-white rounded-lg shadow p-3 border-l-4 border-blue-500 hover:shadow-md transition duration-300">
            <div class="flex items-center gap-3">
                <div class="bg-blue-100 rounded-lg p-2 flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Amount</p>
                    <p class="text-2xl font-bold text-gray-800 truncate">₱{{ number_format($totalAmount ?? 0, 0) }}</p>
                </div>
            </div>
        </div>

        <!-- Total Payments Received Card -->
        <div class="bg-white rounded-lg shadow p-3 border-l-4 border-green-500 hover:shadow-md transition duration-300">
            <div class="flex items-center gap-3">
                <div class="bg-green-100 rounded-lg p-2 flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Received</p>
                    <p class="text-2xl font-bold text-gray-800 truncate">₱{{ number_format($totalPaymentsReceived ?? 0, 0) }}</p>
                </div>
            </div>
        </div>

        <!-- Receivables Card -->
        <div class="bg-white rounded-lg shadow p-3 border-l-4 border-orange-500 hover:shadow-md transition duration-300">
            <div class="flex items-center gap-3">
                <div class="bg-orange-100 rounded-lg p-2 flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 12h8m-8-4h8m-8 8h8M5 8h.01M5 12h.01M5 16h.01M7 8a2 2 0 11-4 0 2 2 0 014 0zm0 4a2 2 0 11-4 0 2 2 0 014 0zm0 4a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Receivables</p>
                    <p class="text-2xl font-bold text-gray-800 truncate">₱{{ number_format($receivables ?? 0, 0) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Target Profit Card with Progress Bar -->
    <div class="bg-white rounded-lg shadow p-6 mb-8 border-l-4 border-purple-500">
        <div class="flex items-start justify-between gap-4 mb-4">
            <div class="flex items-center gap-3 flex-1">
                <div class="bg-purple-100 rounded-lg p-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Target Profit Goal</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">₱{{ number_format($totalPaymentsReceived ?? 0, 0) }} / ₱{{ number_format($targetProfit ?? 0, 0) }}</p>
                </div>
            </div>
            <button onclick="openTargetProfitModal()" class="px-4 py-2 bg-purple-500 hover:bg-purple-600 text-white text-sm font-medium rounded-lg transition duration-200 whitespace-nowrap">
                Set Goal
            </button>
        </div>

        <!-- Progress Bar -->
        <div class="mb-2">
            <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 h-full rounded-full transition-all duration-500 ease-out" style="width: {{ $profitProgress }}%"></div>
            </div>
            <p class="text-xs text-gray-500 mt-2">{{ round($profitProgress) }}% of target achieved</p>
        </div>
    </div>

    <!-- Calendar -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div id="calendar"></div>
        <!-- Buttons below calendar -->
        <div class="flex justify-center mt-4 space-x-2">
            <button id="prevBtn" class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition">Prev</button>
            <button id="nextBtn" class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition">Next</button>
            <button id="todayBtn" class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition">Today</button>
        </div>
    </div>
</div>

<!-- Target Profit Modal -->
<div id="targetProfitModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50" onclick="if(event.target === this) closeTargetProfitModal()">
    <div class="bg-white rounded-lg shadow-2xl max-w-md w-full mx-4" onclick="event.stopPropagation()">
        <!-- Modal Header -->
        <div class="bg-slate-900 px-6 py-4 rounded-t-lg">
            <h3 class="text-xl font-bold text-white">Set Target Profit Goal</h3>
        </div>

        <!-- Modal Body -->
        <form method="POST" action="{{ route('dashboard.updateTargetProfit') }}" class="p-6">
            @csrf
            <div class="mb-4">
                <label for="target_profit" class="block text-sm font-medium text-gray-700 mb-2">
                    Target Amount <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-3 text-gray-500 font-medium">₱</span>
                    <input type="number" id="target_profit" name="target_profit" value="{{ $targetProfit }}" 
                        placeholder="0.00" step="0.01" min="0" required
                        class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                <p class="text-xs text-gray-500 mt-1">Your current progress is ₱{{ number_format($totalPaymentsReceived ?? 0, 0) }}</p>
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-end space-x-3">
                <button type="button" onclick="closeTargetProfitModal()"
                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium rounded-lg transition duration-200">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-purple-500 hover:bg-purple-600 text-white font-medium rounded-lg transition duration-200">
                    Set Goal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal for Project Details -->
<div id="projectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50" style="display: none;">
    <div class="bg-gray-900 rounded-xl shadow-2xl max-w-2xl w-full mx-4 max-h-[80vh] overflow-hidden">
        <!-- Modal Header -->
        <div class="bg-[#0f172b] text-white px-6 py-4 flex justify-between items-center">
            <h3 class="text-xl font-bold" id="modalDate"></h3>
            <button onclick="closeModal()" class="text-white hover:text-gray-200 transition transform hover:scale-110">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <!-- Modal Body -->
        <div class="p-6 overflow-y-auto max-h-[60vh] bg-[#0f172b]" id="modalContent"></div>
    </div>
</div>


<!-- FullCalendar CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.5/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.5/index.global.min.js"></script>

<style>
/* Calendar Title */
.fc-toolbar-title {
    text-align: center !important;
    font-size: 2rem !important;
    font-weight: 700 !important;
    color: #1f2937 !important;
    margin-bottom: 1rem !important;
}

/* Calendar Styling */
.fc-daygrid-day.has-pending-projects {
    background-color: #fef3c7 !important;
    cursor: pointer;
    transition: all 0.2s;
    position: relative;
}

.fc-daygrid-day.has-pending-projects:hover { background-color: #fde68a !important; transform: scale(1.02); }

.fc-daygrid-day-number { padding: 8px; font-weight: 600; }
.fc-day-today { background-color: #dbeafe !important; }
.fc-day-today.has-pending-projects { background: linear-gradient(135deg, #dbeafe 0%, #fef3c7 100%) !important; }

/* Hide default events */
.fc-event { display: none !important; }

/* Project count badge */
.project-count {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    color: white;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    font-weight: bold;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    z-index: 10;
}

.fc-daygrid-day-frame { position: relative; min-height: 80px; }

/* Modal project card adjustments */
.modal-project-card {
    border-left: 4px solid #f59e0b; /* orange border for pending */
}
.modal-view-btn {
    background: linear-gradient(to right, #ef4444, #dc2626);
    color: white;
}
</style>

<script>
function openTargetProfitModal() {
    document.getElementById('targetProfitModal').classList.remove('hidden');
}

function closeTargetProfitModal() {
    document.getElementById('targetProfitModal').classList.add('hidden');
}

// Close modal when pressing Escape
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeTargetProfitModal();
    }
});

let allProjects = @json($calendarEvents);

function getProjectsByDate(date) {
    return allProjects.filter(project => {
        const start = new Date(project.start);
        const end = new Date(project.end);
        const checkDate = new Date(date);
        start.setHours(0,0,0,0); end.setHours(0,0,0,0); checkDate.setHours(0,0,0,0);
        end.setDate(end.getDate()-1);
        return checkDate >= start && checkDate <= end;
    });
}

function openModal(date, projects) {
    const modal = document.getElementById('projectModal');
    const modalDate = document.getElementById('modalDate');
    const modalContent = document.getElementById('modalContent');
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    modalDate.textContent = date.toLocaleDateString('en-US', options);

    let content = '';
    if(projects.length > 0){
        content = '<div class="space-y-4">';
        projects.forEach(project => {
            const startDate = new Date(project.start);
            const endDate = new Date(project.end); endDate.setDate(endDate.getDate()-1);
            const borderClass = 'pending';
            content += `
                <div class="modal-project-card bg-white rounded-lg shadow-lg p-5 hover:shadow-xl transition duration-300 ${borderClass}">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3 mb-3">
                                <h4 class="text-lg font-bold text-gray-800">${project.title}</h4>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-800">
                                    Pending
                                </span>
                            </div>
                            <div class="space-y-2 text-sm text-gray-600">
                                <div class="flex items-center">
                                    <div class="bg-green-100 rounded-full p-2 mr-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase tracking-wide">Start Date</p>
                                        <p class="font-semibold text-gray-800">${startDate.toLocaleDateString('en-US', { month:'short', day:'numeric', year:'numeric'})}</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <div class="bg-red-100 rounded-full p-2 mr-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500 uppercase tracking-wide">End Date</p>
                                        <p class="font-semibold text-gray-800">${endDate.toLocaleDateString('en-US', { month:'short', day:'numeric', year:'numeric'})}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="${project.url}" class="modal-view-btn ml-4 inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg hover:from-red-600 hover:to-red-700 shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition duration-200">
                            View Details
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>`;
        });
        content += '</div>';
    } else { content = '<p class="text-gray-500 text-center py-8">No pending projects scheduled for this date.</p>'; }

    modalContent.innerHTML = content;
    modal.style.display = 'flex';
}

function closeModal(){ document.getElementById('projectModal').style.display = 'none'; }
document.getElementById('projectModal').addEventListener('click', function(e){ if(e.target===this) closeModal(); });

document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: { left:'', center:'title', right:'' },
        height: 600,
        events: allProjects,
        showNonCurrentDates: false,
        fixedWeekCount: false,
        dayCellDidMount: function(info) {
            const projects = getProjectsByDate(info.date);
            if(projects.length > 0){
                info.el.classList.add('has-pending-projects');
                
                const badge = document.createElement('div');
                badge.className = 'project-count';
                badge.textContent = projects.length;
                info.el.querySelector('.fc-daygrid-day-frame').appendChild(badge);
                info.el.addEventListener('click', function(){ openModal(info.date, projects); });
            }
        },
        dayCellContent: function(arg){ return { html:'<div class="fc-daygrid-day-number">'+arg.dayNumberText+'</div>' }; }
    });
    calendar.render();

    // Custom buttons
    document.getElementById('prevBtn').addEventListener('click', function(){ calendar.prev(); });
    document.getElementById('nextBtn').addEventListener('click', function(){ calendar.next(); });
    document.getElementById('todayBtn').addEventListener('click', function(){ calendar.today(); });
});
</script>
@endsection
