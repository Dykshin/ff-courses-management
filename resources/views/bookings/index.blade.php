@extends('layouts.app')

@section('header', 'Danh sách đặt sân')

@section('content')
<div class="flex flex-col space-y-6">
    <div class="flex justify-between items-center mb-4">
        <div class="flex items-center space-x-4">
            <h2 class="text-lg font-semibold text-gray-700">Lịch thi đấu</h2>
            <div class="flex rounded-md shadow-sm" role="group">
                <button type="button" onclick="showView('list')" id="list-btn" class="px-4 py-2 text-sm font-medium text-indigo-600 bg-white border border-gray-200 rounded-l-lg hover:bg-gray-100 hover:text-indigo-700">
                    Danh sách
                </button>
                <button type="button" onclick="showView('calendar')" id="calendar-btn" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-indigo-600 rounded-r-lg hover:bg-indigo-700">
                    Lịch biểu
                </button>
            </div>
        </div>
        <button type="button" onclick="openCreateModal()" class="btn-primary-fallback inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
            <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
            </svg>
            Đặt lịch mới
        </button>
    </div>

    <div id="list-view" class="hidden">
        <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg bg-white">
        <table class="min-w-full divide-y divide-gray-300">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Khách hàng</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Sân bóng</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Ngày & Giờ</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Giá</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Trạng thái</th>
                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                        <span class="sr-only">Actions</span>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($bookings as $booking)
                <tr>
                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                        {{ $booking->customer->name }}
                        <div class="text-xs text-gray-500">{{ $booking->customer->phone }}</div>
                    </td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                        {{ $booking->field->name }}
                        <span class="inline-flex items-center rounded-full bg-blue-50 px-1.5 py-0.5 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">{{ $booking->field->type }}</span>
                    </td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                        {{ \Carbon\Carbon::parse($booking->date)->format('M d, Y') }}
                        <div class="text-xs">{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}</div>
                    </td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm font-semibold text-gray-900">{{ number_format($booking->total_price, 0, ',', '.') }} ₫</td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm">
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-50 text-yellow-800 ring-yellow-600/20',
                                'confirmed' => 'bg-blue-50 text-blue-800 ring-blue-600/20',
                                'paid' => 'bg-green-50 text-green-800 ring-green-600/20',
                                'completed' => 'bg-indigo-50 text-indigo-800 ring-indigo-600/20',
                                'cancelled' => 'bg-red-50 text-red-800 ring-red-600/20',
                            ];
                        @endphp
                        @php
                            $statusLabels = [
                                'pending' => 'Chờ xử lý',
                                'confirmed' => 'Đã xác nhận',
                                'paid' => 'Đã thanh toán',
                                'cancelled' => 'Đã hủy',
                            ];
                        @endphp
                        <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset {{ $statusColors[$booking->status] ?? 'bg-gray-50 text-gray-600 ring-gray-500/10' }}">
                            {{ $statusLabels[$booking->status] ?? ucfirst($booking->status) }}
                        </span>
                    </td>
                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                        <div class="flex justify-end space-x-2">
                            <form action="{{ route('bookings.status', $booking) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="text-xs rounded border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                                    <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Xác nhận</option>
                                    <option value="paid" {{ $booking->status == 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                                    <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Hủy</option>
                                </select>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-12 text-center text-sm text-gray-500">
                        <div class="flex flex-col items-center">
                            <svg class="h-12 w-12 text-gray-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Không tìm thấy lịch đặt sân nào. Hãy tạo mới!
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        {{ $bookings->links() }}
    </div>
    </div>

    <div id="calendar-view" class="block">
        <div class="bg-white p-6 shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
            <div id="calendar"></div>
        </div>
    </div>
</div>

<!-- Booking Detail Modal -->
<div id="booking-modal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900/30 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeModal()"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="relative inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6 z-10">
            <div class="sm:flex sm:items-start">
                <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-indigo-100 sm:mx-0 sm:h-10 sm:w-10">
                    <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Chi tiết đặt sân</h3>
                    <div class="mt-4 border-t border-gray-100 pt-4 space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-500">Khách hàng:</span>
                            <span id="modal-customer" class="text-sm font-bold text-gray-900"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-500">Số điện thoại:</span>
                            <span id="modal-phone" class="text-sm text-gray-900"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-500">Sân bóng:</span>
                            <span id="modal-field" class="text-sm text-gray-900"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-500">Ngày:</span>
                            <span id="modal-date" class="text-sm text-gray-900"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-500">Thời gian:</span>
                            <span id="modal-time" class="text-sm text-gray-900"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-500">Giá tiền:</span>
                            <span id="modal-price" class="text-sm font-bold text-indigo-600"></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-gray-500">Trạng thái:</span>
                            <span id="modal-status" class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
                <a id="modal-view-btn" href="#" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:col-start-2 sm:text-sm">Xem chi tiết</a>
                <button type="button" onclick="closeModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:col-start-1 sm:text-sm">Đóng</button>
            </div>
        </div>
    </div>
</div>

<!-- Booking Create Modal -->
<div id="create-modal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900/30 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeCreateModal()"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="relative inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6 z-10">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="create-modal-title">Đặt lịch mới</h3>
            
            <form action="{{ route('bookings.store') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label for="c_customer_id" class="block text-sm font-medium text-gray-700">Khách hàng</label>
                    <select id="c_customer_id" name="customer_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <option value="">Chọn khách hàng</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->phone }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="c_field_id" class="block text-sm font-medium text-gray-700">Sân bóng</label>
                    <select id="c_field_id" name="field_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <option value="">Chọn sân</option>
                        @foreach($fields as $field)
                            <option value="{{ $field->id }}">{{ $field->name }} ({{ $field->type }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label for="c_date" class="block text-sm font-medium text-gray-700">Ngày đặt</label>
                        <input type="date" name="date" id="c_date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>

                    @php
                        $timeSlots = [];
                        for ($h = 0; $h < 24; $h++) {
                            foreach (['00', '30'] as $m) {
                                $timeSlots[] = sprintf('%02d:%s', $h, $m);
                            }
                        }
                    @endphp

                    <div>
                        <label for="c_start_time" class="block text-sm font-medium text-gray-700">Bắt đầu</label>
                        <select name="start_time" id="c_start_time" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="">Chọn</option>
                            @foreach($timeSlots as $slot)
                                <option value="{{ $slot }}">{{ $slot }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="c_end_time" class="block text-sm font-medium text-gray-700">Kết thúc</label>
                        <select name="end_time" id="c_end_time" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="">Chọn</option>
                            @foreach($timeSlots as $slot)
                                <option value="{{ $slot }}">{{ $slot }}</option>
                            @endforeach
                            <option value="23:59">23:59</option>
                        </select>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100">
                    <div id="c_price_preview" class="text-sm font-bold text-gray-900 mb-4">
                        Tổng cộng: <span class="text-indigo-600">0 ₫</span>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeCreateModal()" class="inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">Hủy</button>
                        <button type="submit" class="inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-sm font-medium text-white hover:bg-indigo-700">Xác nhận đặt</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function closeModal() {
        document.getElementById('booking-modal').classList.add('hidden');
    }

    function openCreateModal(date = '', start = '', end = '') {
        if (date) document.getElementById('c_date').value = date;
        if (start) document.getElementById('c_start_time').value = start;
        if (end) document.getElementById('c_end_time').value = end;
        
        if (start) {
            // Trigger logic for end time and price
            const startTimeInput = document.getElementById('c_start_time');
            const event = new Event('change');
            startTimeInput.dispatchEvent(event);
        }
        
        document.getElementById('create-modal').classList.remove('hidden');
    }

    function closeCreateModal() {
        document.getElementById('create-modal').classList.add('hidden');
    }

    // Modal Form Logic (Price & Time validation)
    document.addEventListener('DOMContentLoaded', function() {
        const fieldSelect = document.getElementById('c_field_id');
        const dateInput = document.getElementById('c_date');
        const startTimeInput = document.getElementById('c_start_time');
        const endTimeInput = document.getElementById('c_end_time');
        const pricePreview = document.querySelector('#c_price_preview span');

        function updatePrice() {
            const fieldId = fieldSelect.value;
            const date = dateInput.value;
            const startTime = startTimeInput.value;
            const endTime = endTimeInput.value;

            if (fieldId && date && startTime && endTime) {
                const url = `{{ route('bookings.calculate') }}?field_id=${fieldId}&date=${date}&start_time=${startTime}&end_time=${endTime}`;
                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        if (data.price !== undefined) {
                            pricePreview.textContent = new Intl.NumberFormat('vi-VN').format(data.price) + ' ₫';
                        }
                    });
            }
        }

        function updateEndTimeOptions() {
            const startTime = startTimeInput.value;
            if (!startTime) return;
            const [startH, startM] = startTime.split(':').map(Number);
            const startTotal = startH * 60 + startM;

            Array.from(endTimeInput.options).forEach(opt => {
                if (!opt.value) return;
                const [h, m] = opt.value.split(':').map(Number);
                const total = h * 60 + m;
                opt.disabled = total < startTotal + 60;
            });
        }

        startTimeInput.addEventListener('change', () => {
            updateEndTimeOptions();
            updatePrice();
        });

        [fieldSelect, dateInput, endTimeInput].forEach(el => {
            el.addEventListener('change', updatePrice);
        });
    });

    function showView(view) {
        const listView = document.getElementById('list-view');
        const calendarView = document.getElementById('calendar-view');
        const listBtn = document.getElementById('list-btn');
        const calendarBtn = document.getElementById('calendar-btn');

        if (view === 'list') {
            listView.classList.remove('hidden');
            calendarView.classList.add('hidden');
            
            listBtn.classList.add('bg-indigo-600', 'text-white');
            listBtn.classList.remove('bg-white', 'text-indigo-600');
            
            calendarBtn.classList.add('bg-white', 'text-indigo-600');
            calendarBtn.classList.remove('bg-indigo-600', 'text-white');
        } else {
            listView.classList.add('hidden');
            calendarView.classList.remove('hidden');
            
            calendarBtn.classList.add('bg-indigo-600', 'text-white');
            calendarBtn.classList.remove('bg-white', 'text-indigo-600');
            
            listBtn.classList.add('bg-white', 'text-indigo-600');
            listBtn.classList.remove('bg-indigo-600', 'text-white');
            
            // Dispatch a window resize event to fix FullCalendar layout if needed
            window.dispatchEvent(new Event('resize'));
        }
    }
</script>

@push('scripts')
@vite(['resources/js/calendar.js'])
@endpush
@endsection
