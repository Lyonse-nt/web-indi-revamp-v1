<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Chatbot AI Log Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">User Identifier</dt>
                            <dd class="mt-1 text-base">{{ $log->user_identifier ?? 'N/A' }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Query</dt>
                            <dd class="mt-1 text-base bg-gray-50 p-4 rounded">{{ $log->query }}</dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Response</dt>
                            <dd class="mt-1 text-base bg-gray-50 p-4 rounded">{{ $log->response }}</dd>
                        </div>

                        @if($log->metadata)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Metadata</dt>
                                <dd class="mt-1 text-base bg-gray-50 p-4 rounded font-mono text-sm">
                                    <pre>{{ json_encode($log->metadata, JSON_PRETTY_PRINT) }}</pre>
                                </dd>
                            </div>
                        @endif

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Created At</dt>
                            <dd class="mt-1 text-base">{{ $log->created_at->format('Y-m-d H:i:s') }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6">
                        <a href="{{ route('admin.chatbot.ai.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Back to Logs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
