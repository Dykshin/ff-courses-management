<?php

namespace App\Http\Controllers;

use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FieldController extends Controller
{
    public function index()
    {
        $fields = Field::with('rates')->get();
        return view('fields.index', compact('fields'));
    }

    public function create()
    {
        return view('fields.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:5-a-side,7-a-side,11-a-side',
            'status' => 'required|in:active,maintenance',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('fields', 'public');
            $validated['image_path'] = $path;
        }

        Field::create($validated);

        return redirect()->route('fields.index')->with('success', 'Đã thêm sân bóng thành công.');
    }

    public function show(Field $field)
    {
        $field->load('rates');
        return view('fields.show', compact('field'));
    }

    public function edit(Field $field)
    {
        return view('fields.edit', compact('field'));
    }

    public function update(Request $request, Field $field)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:5-a-side,7-a-side,11-a-side',
            'status' => 'required|in:active,maintenance',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($field->image_path) {
                Storage::disk('public')->delete($field->image_path);
            }
            $path = $request->file('image')->store('fields', 'public');
            $validated['image_path'] = $path;
        }

        $field->update($validated);

        return redirect()->route('fields.index')->with('success', 'Đã cập nhật sân bóng thành công.');
    }

    public function destroy(Field $field)
    {
        $field->delete();
        return redirect()->route('fields.index')->with('success', 'Đã xóa sân bóng thành công.');
    }
}
