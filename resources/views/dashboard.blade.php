@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
    </div>

    <!-- Stats Card -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">

        <!-- Total Quotations Card -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-red-500 hover:shadow-xl transition duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Total Quotations</p>
                    <p class="text-4xl font-bold text-gray-800 mt-2">{{ $totalQuotations ?? 0 }}</p>
                    <a href="{{ route('quotations.index') }}" class="inline-flex items-center text-sm text-red-500 hover:text-red-700 font-medium mt-2 transition duration-200">
                        View all quotations
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
                <div class="bg-red-100 rounded-full p-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Amount Card -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase tracking-wide">Total Amount of Quotations</p>
                    <p class="text-4xl font-bold text-gray-800 mt-2">₱ {{ number_format($totalAmount ?? 0, 2) }}</p>
                    <a href="{{ route('quotations.index') }}" class="inline-flex items-center text-sm text-green-500 hover:text-green-700 font-medium mt-2 transition duration-200">
                        View all quotations
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
                <div class="bg-green-100 rounded-full p-4">
                    <!-- Cash Stack Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                        <line x1="2" y1="11" x2="22" y2="11" />
                        <line x1="2" y1="15" x2="22" y2="15" />
                        <line x1="2" y1="19" x2="22" y2="19" />
                        <circle cx="12" cy="14" r="2" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div id="calendar"></div>
        <!-- Buttons below calendar -->
        <div class="flex justify-center mt-4 space-x-2">
            <button id="prevBtn" class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition">Prev</button>
            <button id="nextBtn" class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition">Next</button>
            <button id="todayBtn" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-400 transition">Today</button>
        </div>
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
.fc-daygrid-day.has-projects {
    background-color: #d1fae5 !important;
    cursor: pointer;
    transition: all 0.2s;
    position: relative;
}
.fc-daygrid-day.has-projects:hover { background-color: #a7f3d0 !important; transform: scale(1.02); }
.fc-daygrid-day-number { padding: 8px; font-weight: 600; }
.fc-day-today { background-color: #dbeafe !important; }
.fc-day-today.has-projects { background: linear-gradient(135deg, #dbeafe 0%, #d1fae5 100%) !important; }

/* Hide default events */
.fc-event { display: none !important; }

/* Project count badge */
.project-count {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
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
    border-left: 4px solid #ef4444; /* red border */
}
.modal-view-btn {
    background: linear-gradient(to right, #ef4444, #dc2626);
    color: white;
}
</style>

<script>
let approvedProjects = @json($calendarEvents);

function getProjectsByDate(date) {
    return approvedProjects.filter(project => {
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
            content += `
                <div class="modal-project-card bg-white rounded-lg shadow-lg p-5 hover:shadow-xl transition duration-300">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h4 class="text-lg font-bold text-gray-800 mb-3">${project.title}</h4>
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
    } else { content = '<p class="text-gray-500 text-center py-8">No projects scheduled for this date.</p>'; }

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
        events: approvedProjects,
        showNonCurrentDates: false,
        fixedWeekCount: false,
        dayCellDidMount: function(info) {
            const projects = getProjectsByDate(info.date);
            if(projects.length > 0){
                info.el.classList.add('has-projects');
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
