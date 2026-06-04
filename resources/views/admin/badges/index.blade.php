@extends('layouts.admin')
@section('title', 'Lencana / Badges')
@section('breadcrumb', 'Badges')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-bold text-gray-900">Kelola Lencana (Badges)</h1>
    <a href="{{ route('admin.badges.create') }}" class="btn-primary btn-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Lencana
    </a>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl shadow-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="table-header">Lencana</th>
                    <th class="table-header">Harga Tambahan</th>
                    <th class="table-header">Status</th>
                    <th class="table-header">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($badges as $badge)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="table-cell">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0 flex items-center justify-center border border-gray-100">
                                @if($badge->image_url)
                                    <img src="{{ $badge->image_url }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-xs text-gray-400">No Image</span>
                                @endif
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900 text-sm">{{ $badge->name }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="table-cell font-bold text-gray-800">{{ $badge->formatted_price }}</td>
                    <td class="table-cell">
                        <span class="status-badge {{ $badge->is_active ? 'status-completed' : 'status-cancelled' }}">
                            {{ $badge->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="table-cell">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.badges.edit', $badge) }}" class="btn-navy btn-sm text-xs">Edit</a>
                            <form action="{{ route('admin.badges.destroy', $badge) }}" method="POST"
                                  onsubmit="return confirm('Hapus lencana ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger text-xs px-3 py-1.5">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="table-cell text-center text-gray-400 py-10">Belum ada lencana.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $badges->links() }}</div>
</div>
@endsection
