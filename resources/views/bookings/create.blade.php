@extends('layouts.app')

@section('header', 'Đặt lịch mới')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow sm:rounded-lg overflow-hidden">
        <div class="px-4 py-5 sm:p-6">
            <form action="{{ route('bookings.store') }}" method="POST" class="space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                    <div class="sm:col-span-6">
                        <label for="customer_id" class="block text-sm font-medium text-gray-700">Khách hàng</label>
                        <select id="customer_id" name="customer_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="">Chọn khách hàng</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }} ({{ $customer->phone }})
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        <p class="mt-2 text-xs text-gray-500">Không tìm thấy khách hàng? <a href="{{ route('customers.create') }}" class="text-indigo-600 hover:text-indigo-500">Thêm mới</a></p>
                    </div>

                    <div class="sm:col-span-6">
                        <label for="field_id" class="block text-sm font-medium text-gray-700">Sân bóng</label>
                        <select id="field_id" name="field_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="">Chọn sân</option>
                            @foreach($fields as $field)
                                <option value="{{ $field->id }}" {{ old('field_id') == $field->id ? 'selected' : '' }}>
                                    {{ $field->name }} ({{ $field->type }})
                                </option>
                            @endforeach
                        </select>
                        @error('field_id') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    @php
                        $timeSlots = [];
                        for ($h = 0; $h < 24; $h++) {
                            foreach (['00', '30'] as $m) {
                                $timeSlots[] = sprintf('%02d:%s', $h, $m);
                            }
                        }
                    @endphp

                    <div class="sm:col-span-2">
                        <label for="date" class="block text-sm font-medium text-gray-700">Ngày đặt</label>
                        <input type="date" name="date" id="date" value="{{ old('date', date('Y-m-d')) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        @error('date') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="start_time" class="block text-sm font-medium text-gray-700">Giờ bắt đầu</label>
                        <select name="start_time" id="start_time" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="">Chọn</option>
                            @foreach($timeSlots as $slot)
                                <option value="{{ $slot }}" {{ old('start_time') == $slot ? 'selected' : '' }}>{{ $slot }}</option>
                            @endforeach
                        </select>
                        @error('start_time') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="end_time" class="block text-sm font-medium text-gray-700">Giờ kết thúc</label>
                        <select name="end_time" id="end_time" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <option value="">Chọn</option>
                            @foreach($timeSlots as $slot)
                                <option value="{{ $slot }}" {{ old('end_time') == $slot ? 'selected' : '' }}>{{ $slot }}</option>
                            @endforeach
                            <option value="23:59" {{ old('end_time') == '23:59' ? 'selected' : '' }}>23:59</option>
                        </select>
                        @error('end_time') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="pt-5 border-t border-gray-200 flex justify-between items-center">
                    <div id="price-preview" class="text-lg font-bold text-gray-900">
                        Tổng cộng: <span class="text-indigo-600">0 ₫</span>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('bookings.index') }}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Hủy</a>
                        <button type="submit" class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Đặt lịch</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fieldSelect = document.getElementById('field_id');
        const dateInput = document.getElementById('date');
        const startTimeInput = document.getElementById('start_time');
        const endTimeInput = document.getElementById('end_time');
        const pricePreview = document.querySelector('#price-preview span');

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
                            const formattedPrice = new Intl.NumberFormat('vi-VN').format(data.price);
                            pricePreview.textContent = `${formattedPrice} ₫`;
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }
        }

        function updateEndTimeOptions() {
            const startTime = startTimeInput.value;
            if (!startTime) return;

            const [startH, startM] = startTime.split(':').map(Number);
            const startTotalMinutes = startH * 60 + startM;

            Array.from(endTimeInput.options).forEach(option => {
                if (!option.value) return;
                
                let [endH, endM] = option.value.split(':').map(Number);
                const endTotalMinutes = endH * 60 + endM;

                // Disable if less than 60 minutes difference
                if (endTotalMinutes < startTotalMinutes + 60) {
                    option.disabled = true;
                } else {
                    option.disabled = false;
                }
            });

            // If current end time is now disabled, auto-select the first valid one or start+1h
            if (endTimeInput.selectedOptions[0].disabled) {
                autoSetEndTime();
            }
        }

        function autoSetEndTime() {
            const startTime = startTimeInput.value;
            if (!startTime) return;

            const [hours, minutes] = startTime.split(':').map(Number);
            let endHours = hours + 1;
            
            if (endHours >= 24) {
                endTimeInput.value = '23:59';
            } else {
                const endTime = `${String(endHours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}`;
                endTimeInput.value = endTime;
            }
            
            updatePrice();
        }

        startTimeInput.addEventListener('change', () => {
            updateEndTimeOptions();
            autoSetEndTime();
        });

        [fieldSelect, dateInput, endTimeInput].forEach(el => {
            el.addEventListener('change', updatePrice);
        });
    });
</script>
@endpush
