<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tenants') }}
            <x-btn-link class="ml-4 float-right" href="{{ route('tenants.create') }}">{{ __('Add Tenant')}}</x-btn-link>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="text-center">
                        <h1 class="text-2xl font-bold mb-4">Tenant List</h1>
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr>
                                    <th class="py-2">Name</th>
                                    <th class="py-2">Email</th>
                                    <th class="py-2">Domain</th>
                                    <th class="py-2">Action</th>
                                </tr>
                            </thead>
                            <tbody> 
                                @foreach($tenants as $tenant)
                                    <tr>
                                        <td class="py-2">{{ $tenant->name }}</td>
                                        <td class="py-2">{{ $tenant->email }}</td>
                                        <td class="py-2">
                                            @foreach($tenant->domains as $domain)
                                                <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-gray-700 mr-2 mb-2">{{ $domain->domain }}</span>
                                            @endforeach
                                        </td>
                                        <td class="py-2">
                                            <x-btn-link href="{{ route('tenants.edit', $tenant->id) }}">{{ __('Edit') }}</x-btn-link>
                                            <form action="{{ route('tenants.destroy', $tenant->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <x-primary-button type="submit" class="ml-2">
                                                    {{ __('Delete') }}
                                                </x-primary-button>
                                            </form>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        
                </div>
                
            </div>
        </div>
    </div>
</x-app-layout>