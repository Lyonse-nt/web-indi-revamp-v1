<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Chatbot WhatsApp Log Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Phone Number</dt>
                            <dd class="mt-1 text-base">{{ $log->phone_number }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Message</dt>
                            <dd class="mt-1 text-base bg-gray-50 p-4 rounded">{{ $log->message }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Response</dt>
                            <dd class="mt-1 text-base bg-gray-50 p-4 rounded">{{ $log->response }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1 text-base">
                                @php
                                    $statusColors = [
                                        'sent' => 'bg-blue-100 text-blue-800',
                                        'delivered' => 'bg-green-100 text-green-800',
                                        'read' => 'bg-purple-100 text-purple-800',
                                        'failed' => 'bg-red-100 text-red-800',
                                    ];
                                    $color = $statusColors[$log->status] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $color }}">
                                    {{ ucfirst($log->status) }}
                                </span>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Created At</dt>
                            <dd class="mt-1 text-base">{{ $log->created_at->format('Y-m-d H:i:s') }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Updated At</dt>
                            <dd class="mt-1 text-base">{{ $log->updated_at->format('Y-m-d H:i:s') }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6">
                        <a href="{{ route('admin.chatbot.wa.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Back to Logs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
