<x-filament-panels::page>
    <div class="space-y-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4">Create New Backup</h2>
            <p class="text-gray-600 mb-4">Create a complete backup of your database and application files.</p>
            
            @if($isProcessing)
                <div class="mb-4">
                    <div class="flex items-center space-x-3">
                        <svg class="animate-spin h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="text-blue-600 font-semibold">{{ $progress }}</span>
                    </div>
                    <div class="mt-2 text-sm text-gray-500">Please wait, this may take a few minutes...</div>
                </div>
            @endif
            
            <x-filament::button 
                wire:click="createBackup" 
                color="primary"
                :disabled="$isProcessing">
                {{ $isProcessing ? 'Creating Backup...' : 'Create Backup' }}
            </x-filament::button>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4">Existing Backups</h2>
            
            @php
                $backups = $this->getBackups();
            @endphp

            @if(count($backups) > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Filename</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Size</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($backups as $backup)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $backup['name'] }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $backup['size'] }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $backup['date'] }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                                    <x-filament::button 
                                        wire:click="downloadBackup('{{ $backup['name'] }}')" 
                                        color="success"
                                        size="sm">
                                        Download
                                    </x-filament::button>
                                    <x-filament::button 
                                        wire:click="deleteBackup('{{ $backup['name'] }}')" 
                                        color="danger"
                                        size="sm">
                                        Delete
                                    </x-filament::button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500">No backups available.</p>
            @endif
        </div>
    </div>
    
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('backup-complete', () => {
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            });
        });
    </script>
</x-filament-panels::page>
