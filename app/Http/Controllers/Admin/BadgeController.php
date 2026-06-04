<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BadgeController extends Controller
{
    public function index()
    {
        $badges = Badge::latest()->paginate(15);
        return view('admin.badges.index', compact('badges'));
    }

    public function create()
    {
        return view('admin.badges.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:100'],
            'price'     => ['required', 'integer', 'min:0'],
            'image'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'is_active' => ['boolean'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('badges', 'public');
        }

        Badge::create([
            'name'       => $request->name,
            'price'      => $request->price,
            'image_path' => $imagePath,
            'is_active'  => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.badges.index')
            ->with('success', 'Badge berhasil ditambahkan.');
    }

    public function edit(Badge $badge)
    {
        return view('admin.badges.edit', compact('badge'));
    }

    public function update(Request $request, Badge $badge)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:100'],
            'price'     => ['required', 'integer', 'min:0'],
            'image'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'is_active' => ['boolean'],
        ]);

        $imagePath = $badge->image_path;
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('badges', 'public');
        }

        $badge->update([
            'name'       => $request->name,
            'price'      => $request->price,
            'image_path' => $imagePath,
            'is_active'  => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.badges.index')
            ->with('success', 'Badge berhasil diperbarui.');
    }

    public function destroy(Badge $badge)
    {
        if ($badge->image_path) {
            Storage::disk('public')->delete($badge->image_path);
        }
        $badge->delete();

        return redirect()->route('admin.badges.index')
            ->with('success', 'Badge berhasil dihapus.');
    }
}
