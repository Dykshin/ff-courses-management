@extends('layouts.app')

@section('header', 'Sửa thông tin sân: ' . $field->name)

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form action="{{ route('fields.update', $field) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Tên sân</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $field->name) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Ví dụ: Sân A">
                    @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700">Loại sân</label>
                    <select id="type" name="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <option value="5-a-side" {{ old('type', $field->type) == '5-a-side' ? 'selected' : '' }}>5-a-side</option>
                        <option value="7-a-side" {{ old('type', $field->type) == '7-a-side' ? 'selected' : '' }}>7-a-side</option>
                        <option value="11-a-side" {{ old('type', $field->type) == '11-a-side' ? 'selected' : '' }}>11-a-side</option>
                    </select>
                    @error('type') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Trạng thái</label>
                    <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <option value="active" {{ old('status', $field->status) == 'active' ? 'selected' : '' }}>Hoạt động</option>
                        <option value="maintenance" {{ old('status', $field->status) == 'maintenance' ? 'selected' : '' }}>Bảo trì</option>
                    </select>
                    @error('status') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700">Cập nhật hình ảnh</label>
                    @if($field->image_path)
                        <div class="mt-2 mb-4">
                            <img src="{{ asset('storage/' . $field->image_path) }}" alt="{{ $field->name }}" class="h-32 w-32 object-cover rounded-lg border">
                        </div>
                    @endif
                    <input type="file" name="image" id="image" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    @error('image') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                    <button type="button" onclick="if(confirm('Bạn có chắc muốn xóa sân này?')) { document.getElementById('delete-form').submit(); }" class="text-sm font-medium text-red-600 hover:text-red-500">Xóa sân</button>
                    <div class="flex space-x-3">
                        <a href="{{ route('fields.index') }}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">Hủy</a>
                        <button type="submit" class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700">Cập nhật</button>
                    </div>
                </div>
            </form>

            <form id="delete-form" action="{{ route('fields.destroy', $field) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>
</div>
@endsection
