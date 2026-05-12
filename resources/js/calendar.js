import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';

document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    
    if (calendarEl) {
        const calendar = new Calendar(calendarEl, {
            plugins: [ dayGridPlugin, timeGridPlugin, interactionPlugin ],
            initialView: 'timeGridWeek',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            slotMinTime: '05:00:00',
            slotMaxTime: '24:00:00',
            allDaySlot: false,
            events: '/bookings/events',
            slotDuration: '00:30:00',
            slotLabelInterval: '01:00',
            nowIndicator: true,
            selectable: true,
            unselectAuto: true,
            selectOverlap: false,
            select: function(info) {
                const date = info.startStr.split('T')[0];
                const start = info.startStr.split('T')[1].substring(0, 5);
                let end = info.endStr.split('T')[1].substring(0, 5);
                
                // If end is 00:00 of next day or end of this day
                if (end === '00:00' && info.endStr.includes(date)) {
                    // Stay on same day but maybe 23:59? 
                    // Actually FullCalendar end is exclusive.
                }

                // Call the global function defined in Blade
                if (typeof window.openCreateModal === 'function') {
                    window.openCreateModal(date, start, end);
                }
                
                info.view.calendar.unselect();
            },
            locale: 'vi',
            buttonText: {
                today: 'Hôm nay',
                month: 'Tháng',
                week: 'Tuần',
                day: 'Ngày'
            },
            eventClick: function(info) {
                try {
                    const props = info.event.extendedProps;
                    const modal = document.getElementById('booking-modal');
                    
                    // Show modal immediately
                    modal.classList.remove('hidden');

                    document.getElementById('modal-customer').innerText = props.customer || '';
                    document.getElementById('modal-phone').innerText = props.phone || '';
                    document.getElementById('modal-field').innerText = `${props.field} (${props.type})` || '';
                    document.getElementById('modal-date').innerText = props.date || '';
                    document.getElementById('modal-time').innerText = props.time || '';
                    document.getElementById('modal-price').innerText = props.price || '';
                    
                    const statusEl = document.getElementById('modal-status');
                    
                    // Status Translations
                    const statusLabels = {
                        'pending': 'Chờ xử lý',
                        'confirmed': 'Đã xác nhận',
                        'paid': 'Đã thanh toán',
                        'completed': 'Hoàn thành',
                        'cancelled': 'Đã hủy'
                    };
                    
                    statusEl.innerText = statusLabels[props.status] || props.status;
                    
                    // Set status styles
                    const statusClasses = {
                        'pending': 'bg-yellow-50 text-yellow-800 ring-yellow-600/20',
                        'confirmed': 'bg-blue-50 text-blue-800 ring-blue-600/20',
                        'paid': 'bg-green-50 text-green-800 ring-green-600/20',
                        'completed': 'bg-indigo-50 text-indigo-800 ring-indigo-600/20',
                        'cancelled': 'bg-red-50 text-red-800 ring-red-600/20'
                    };
                    
                    statusEl.className = `inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset ${statusClasses[props.status] || 'bg-gray-50 text-gray-600 ring-gray-500/10'}`;
                    
                    document.getElementById('modal-view-btn').href = info.event.url;
                    
                    info.jsEvent.preventDefault();
                } catch (e) {
                    console.error("Error showing booking modal:", e);
                    // Fallback to URL if modal fails
                    if (info.event.url) {
                        window.location.href = info.event.url;
                    }
                }
            },
            eventDidMount: function(info) {
                // Optional: Add tooltips or extra info
                const props = info.event.extendedProps;
                info.el.title = `${props.customer} - ${props.field} (${props.price})`;
            }
        });
        
        calendar.render();
    }
});
