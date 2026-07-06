<x-layouts.app>
    <x-slot name="header">Detail Lead</x-slot>

    <div class="max-w-3xl">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="mb-6">
                <h3 class="text-lg font-semibold mb-4">Informasi Lead</h3>
                
                <div class="space-y-3">
                    <div>
                        <span class="font-medium">Nama:</span> {{ $lead->name }}
                    </div>
                    <div>
                        <span class="font-medium">Email:</span> {{ $lead->email }}
                    </div>
                    <div>
                        <span class="font-medium">Phone:</span> {{ $lead->phone ?? '-' }}
                    </div>
                    <div>
                        <span class="font-medium">Status:</span> 
                        <x-status-badge :status="$lead->status" />
                    </div>
                    @if($lead->component_status)
                    <div>
                        <span class="font-medium">Component Status:</span> {{ $lead->component_status }}
                    </div>
                    @endif
                    @if($lead->message)
                    <div>
                        <span class="font-medium">Message:</span>
                        <p class="mt-2 p-3 bg-gray-50 rounded">{{ $lead->message }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <div class="mb-6">
                <h3 class="text-lg font-semibold mb-4">Ubah Status</h3>
                <form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="flex gap-2">
                    @csrf
                    @method('PUT')
                    <select name="status" class="rounded-lg border-gray-300">
                        <option value="pending" {{ $lead->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="accepted" {{ $lead->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                        <option value="rejected" {{ $lead->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Update Status
                    </button>
                </form>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('admin.leads.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                    Kembali
                </a>
                <form method="POST" action="{{ route('admin.leads.revert', $lead) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
                        Revert Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
