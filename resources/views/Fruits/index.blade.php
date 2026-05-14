<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Fruits Lists') }}
        </h2>
        <a href="{{ route('dashboard') }}"
                       class="mt-4 px-4 py-1.5 text-black rounded-md text-blue-400 hover:text-blue-700">
                        Back to dashboard
                    </a>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <a href="{{ route('Fruits.create') }}"
                       class="px-4 py-1.5 bg-green-500 text-white rounded-md">
                        Add Fruits
                    </a>

                    <a href="{{ route('reports.index') }}" class="px-4 py-1.5 bg-blue-500 text-white rounded-md">
                        View Reports
                    </a>

                    <hr class="mt-4">

                    <p class="text-sm text-gray-600 mt-4">
                        Found {{ $fruits->count() }} fruit{{ $fruits->count() === 1 ? '' : 's' }}.
                    </p>

                    <table class="w-full text-center text-sm mt-4">
                        <thead class="bg-gray-200 font-bold">
                            <tr>
                                <th>Fruit Name</th>
                                <th>Variety</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($fruits as $fruit)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-2">{{ $fruit->name }}</td>
                                <td class="py-2">{{ $fruit->variety }}</td>
                                <td class="py-2">{{ $fruit->price }}</td>
                                <td class="py-2">{{ $fruit->quantity }}</td>
                                <td class="py-2 space-x-2">
                                    <a href="{{ route('Fruits.edit', $fruit) }}"
                                       class="text-blue-500 hover:underline">
                                        Edit
                                    </a>
                                    <form action="{{ route('Fruits.destroy', $fruit) }}"
                                          method="POST"
                                          style="display:inline"
                                          onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-500 hover:underline">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-4 text-gray-500">
                                    No fruits found yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>