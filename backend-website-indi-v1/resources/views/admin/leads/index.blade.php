<x-layouts.app>
    <x-slot name="header">Leads & Inbox</x-slot>

    <div class="mb-6 flex gap-4">
        <form method="GET" class="flex gap-2 flex-1">
            <select name="status" class="rounded-lg border-gray-300">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari lead..."
                   class="flex-1 rounded-lg border-gray-300">
            <button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">Cari</button>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($leads as $lead)
                <tr>
                    <td class="px-6 py-4">{{ $lead->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $lead->email }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $lead->phone ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <x-status-badge :status="$lead->status" />
                    </td>
                    <td class="px-6 py-4 flex gap-2">
                        <a href="{{ route('admin.leads.show', $lead) }}" class="text-blue-600 hover:text-blue-900">Detail</a>
                        <form method="POST" action="{{ route('admin.leads.destroy', $lead) }}" 
                              onsubmit="return confirm('Yakin hapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Tidak ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $leads->links() }}
    </div>
</x-layouts.app>
