@extends('layouts.app')

@section('header', 'Sửa khung giá')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form action="{{ route('price-rates.update', $priceRate) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div>
                    <label for="field_type" class="block text-sm font-medium text-gray-700">Loại sân</label>
                    <select id="field_type" name="field_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <option value="5-a-side" {{ old('field_type', $priceRate->field_type) == '5-a-side' ? 'selected' : '' }}>5-a-side</option>
                        <option value="7-a-side" {{ old('field_type', $priceRate->field_type) == '7-a-side' ? 'selected' : '' }}>7-a-side</option>
                        <option value="11-a-side" {{ old('field_type', $priceRate->field_type) == '11-a-side' ? 'selected' : '' }}>11-a-side</option>
                    </select>
                    @error('field_type') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="day_type" class="block text-sm font-medium text-gray-700">Loại ngày</label>
                    <select id="day_type" name="day_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <option value="weekday" {{ old('day_type', $priceRate->day_type) == 'weekday' ? 'selected' : '' }}>Ngày thường (Thứ 2 - Thứ 6)</option>
                        <option value="weekend" {{ old('day_type', $priceRate->day_type) == 'weekend' ? 'selected' : '' }}>Cuối tuần (Thứ 7 - CN)</option>
                    </select>
                    @error('day_type') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                @php
                    $timeSlots = [];
                    for ($h = 0; $h < 24; $h++) {
                        foreach (['00', '30'] as $m) {
                            $timeSlots[] = sprintf('%02d:%s', $h, $m);
                        }
                    }
                    $currentTimeStart = \Carbon\Carbon::parse($priceRate->start_time)->format('H:i');
                    $currentTimeEnd = \Carbon\Carbon::parse($priceRate->end_time)->format('H:i');
                    if ($currentTimeEnd == '23:59') {
                        // Keep as is
                    } else if (strpos($priceRate->end_time, '23:59:59') !== false) {
                         $currentTimeEnd = '23:59';
                    }
                @endphp

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="start_time" class="block text-sm font-medium text-gray-700">Giờ bắt đầu</label>
                        <select name="start_time" id="start_time" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @foreach($timeSlots as $slot)
                                <option value="{{ $slot }}" {{ old('start_time', $currentTimeStart) == $slot ? 'selected' : '' }}>{{ $slot }}</option>
                            @endforeach
                        </select>
                        @error('start_time') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="end_time" class="block text-sm font-medium text-gray-700">Giờ kết thúc</label>
                        <select name="end_time" id="end_time" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @foreach($timeSlots as $slot)
                                <option value="{{ $slot }}" {{ old('end_time', $currentTimeEnd) == $slot ? 'selected' : '' }}>{{ $slot }}</option>
                            @endforeach
                            <option value="23:59" {{ old('end_time', $currentTimeEnd) == '23:59' ? 'selected' : '' }}>23:59</option>
                        </select>
                        @error('end_time') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="hourly_rate" class="block text-sm font-medium text-gray-700">Giá mỗi giờ (₫)</label>
                    <input type="number" name="hourly_rate" id="hourly_rate" value="{{ old('hourly_rate', $priceRate->hourly_rate) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Ví dụ: 300000">
                    @error('hourly_rate') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('price-rates.index') }}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">Hủy</a>
                    <button type="submit" class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700">Cập nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
