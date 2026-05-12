@extends('layouts.app')

@section('header', 'Sân bóng')

@section('content')
<div class="flex flex-col space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-lg font-semibold text-gray-700">Quản lý sân</h2>
        <a href="{{ route('fields.create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
            <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
            </svg>
            Thêm sân mới
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($fields as $field)
        <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
            <div class="p-5">
                <div class="flex items-center justify-between">
                    <div class="flex-shrink-0 rounded-md overflow-hidden h-16 w-16">
                        @if($field->image_path)
                            <img src="{{ asset('storage/' . $field->image_path) }}" alt="{{ $field->name }}" class="h-full w-full object-cover">
                        @else
                            <div class="bg-indigo-100 p-3 h-full w-full flex items-center justify-center">
                                <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">{{ $field->type }}</dt>
                            <dd class="flex items-baseline">
                                <div class="text-lg font-bold text-gray-900">{{ $field->name }}</div>
                            </dd>
                        </dl>
                    </div>
                </div>
                    <div class="mt-4 flex items-center justify-between">
                        @php
                            $statusLabels = ['active' => 'Hoạt động', 'maintenance' => 'Bảo trì'];
                        @endphp
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $field->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $statusLabels[$field->status] ?? ucfirst($field->status) }}
                        </span>
                        <div class="text-xs text-gray-500">
                            Giá từ: <span class="font-bold text-gray-900">{{ number_format($field->rates->where('day_type', 'weekday')->min('hourly_rate'), 0, ',', '.') }} ₫</span>
                        </div>
                    </div>
                    <div class="mt-4 flex justify-end">
                        <a href="{{ route('fields.edit', $field) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Cài đặt</a>
                    </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-12 text-center text-sm text-gray-500">Chưa có sân nào được tạo.</div>
        @endforelse
    </div>
</div>
@endsection
