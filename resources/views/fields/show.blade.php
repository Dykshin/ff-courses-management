@extends('layouts.app')

@section('header', 'Chi tiết sân: ' . $field->name)

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                @if($field->image_path)
                    <img src="{{ asset('storage/' . $field->image_path) }}" alt="{{ $field->name }}" class="h-16 w-16 object-cover rounded-full border-2 border-indigo-100">
                @endif
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Thông tin sân</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">Chi tiết và trạng thái của sân bóng.</p>
                </div>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('fields.edit', $field) }}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">Sửa thông tin</a>
                <a href="{{ route('fields.index') }}" class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700">Quay lại danh sách</a>
            </div>
        </div>
        <div class="border-t border-gray-200 px-4 py-5 sm:p-0">
            <dl class="sm:divide-y sm:divide-gray-200">
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Tên sân</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $field->name }}</dd>
                </div>
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Loại sân</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $field->type }}</dd>
                </div>
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Trạng thái</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        @php $statusLabels = ['active' => 'Hoạt động', 'maintenance' => 'Bảo trì']; @endphp
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $field->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $statusLabels[$field->status] ?? ucfirst($field->status) }}
                        </span>
                    </dd>
                </div>
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Ngày tạo</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $field->created_at->format('M d, Y H:i') }}</dd>
                </div>
            </dl>
        </div>
        
        <div class="bg-gray-50 px-4 py-5 sm:px-6">
            <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider">Bảng giá</h3>
            <div class="mt-4 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-3 py-3.5 text-left text-xs font-semibold text-gray-900">Loại ngày</th>
                            <th class="px-3 py-3.5 text-left text-xs font-semibold text-gray-900">Khung giờ</th>
                            <th class="px-3 py-3.5 text-right text-xs font-semibold text-gray-900">Giá mỗi giờ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @foreach($field->rates->sortBy('day_type') as $rate)
                        @php $dayLabels = ['weekday' => 'Ngày thường', 'weekend' => 'Cuối tuần']; @endphp
                        <tr>
                            <td class="whitespace-nowrap px-3 py-4 text-sm {{ $rate->day_type == 'weekend' ? 'text-indigo-600 font-semibold' : 'text-gray-500' }}">
                                {{ $dayLabels[$rate->day_type] ?? ucfirst($rate->day_type) }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($rate->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($rate->end_time)->format('H:i') }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-right font-bold text-gray-900">
                                {{ number_format($rate->hourly_rate, 0, ',', '.') }} ₫
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
