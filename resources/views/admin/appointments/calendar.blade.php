<x-app-layout>
    <x-slot name="header">Appointments Calendar</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-6">
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: {!! json_encode($events) !!},
            height: 'auto',
            themeSystem: 'standard',
            eventClick: function(info) {
                if (info.event.url) {
                    window.location.href = info.event.url;
                }
            },
            eventDidMount: function(info) {
                info.el.style.borderRadius = '8px';
                info.el.style.border = 'none';
                info.el.style.padding = '4px 8px';
                info.el.style.fontSize = '12px';
                info.el.style.fontWeight = '500';
            }
        });
        calendar.render();
    });
</script>
@endpush

@push('styles')
<style>
    .fc { font-family: inherit; }
    .fc .fc-toolbar-title { font-size: 1.25rem; font-weight: 700; }
    .fc .fc-button-primary { background: #3B82F6; border-color: #3B82F6; }
    .fc .fc-button-primary:hover { background: #2563EB; border-color: #2563EB; }
    .fc .fc-button-primary:not(:disabled).fc-button-active { background: #1D4ED8; border-color: #1D4ED8; }
    .fc .fc-daygrid-day.fc-day-today { background: #EFF6FF; }
</style>
@endpush
