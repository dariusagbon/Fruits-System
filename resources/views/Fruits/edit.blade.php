<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Fruit') }}
        </h2>
        <a href="{{route('Fruits.index') }}" class="text-blue-500 hover:text-blue-700">Back to Fruits</a>
    </x-slot>
    <div name="main">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <form action="{{ route('Fruits.update', $fruit) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="mt-4">
                                <label for="name" class="block text-sm font-medium text-gray-700">Fruit Name</label>
                                <input type="text" name="name" id="name" value="{{ $fruit->name }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                            <div class="mt-4">
                                <label for="variety" class="block text-sm font-medium text-gray-700">Variety</label>
                                <input type="text" name="variety" id="variety" value="{{ $fruit->variety }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                            <div class="mt-4">
                                <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity</label>
                                <input type="number" name="quantity" id="quantity" value="{{ $fruit->quantity }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                            <div class="mt-4">
                                <label for="price" class="block text-sm font-medium text-gray-700">Price</label>
                                <input type="number" value="{{ $fruit->price }}" name="price" id="price" step="0.01" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="px-4 py-2 bg-blue-500 text-black rounded-md hover:bg-blue-700">Update</button>
                            </div>
                        </form>
                    </div>
            </div>
        </div>
</div>
   
</x-app-layout>
