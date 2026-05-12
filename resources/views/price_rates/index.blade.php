@extends('layouts.app')

@section('header', 'Quản lý giá sân')

@section('content')
<div class="flex flex-col space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-lg font-semibold text-gray-700">Bảng giá chi tiết</h2>
        <a href="{{ route('price-rates.create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
            <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
            </svg>
            Thêm khung giá
        </a>
    </div>

    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg bg-white">
        <table class="min-w-full divide-y divide-gray-300">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Loại sân</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Loại ngày</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Khung giờ</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Giá mỗi giờ</th>
                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                        <span class="sr-only">Hành động</span>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($priceRates as $rate)
                <tr>
                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                        <span class="inline-flex items-center rounded-full bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">{{ $rate->field_type }}</span>
                    </td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                        @php $dayLabels = ['weekday' => 'Ngày thường', 'weekend' => 'Cuối tuần']; @endphp
                        {{ $dayLabels[$rate->day_type] ?? $rate->day_type }}
                    </td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                        {{ \Carbon\Carbon::parse($rate->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($rate->end_time)->format('H:i') }}
                    </td>
                    <td class="whitespace-nowrap px-3 py-4 text-sm font-bold text-gray-900">
                        {{ number_format($rate->hourly_rate, 0, ',', '.') }} ₫
                    </td>
                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('price-rates.edit', $rate) }}" class="text-indigo-600 hover:text-indigo-900">Sửa</a>
                            <form action="{{ route('price-rates.destroy', $rate) }}" method="POST" onsubmit="return confirm('Xóa khung giá này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-12 text-center text-sm text-gray-500">Chưa có khung giá nào được thiết lập.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
