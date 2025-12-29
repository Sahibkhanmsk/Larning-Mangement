<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Category') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-2xl sm:rounded-3xl p-8 md:p-12 overflow-hidden max-w-2xl">
            <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Category Name</label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-indigo-500 font-bold" required>
                    @error('name') <p class="text-red-500 text-xs mt-2">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center space-x-4">
                    <button type="submit" class="px-8 py-4 bg-indigo-600 text-white rounded-2xl font-black uppercase tracking-widest text-xs hover:bg-indigo-700 transition shadow-lg shadow-indigo-600/20 text-center flex-grow">
                        Update Category
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="px-8 py-4 bg-gray-100 text-gray-500 rounded-2xl font-black uppercase tracking-widest text-xs">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
