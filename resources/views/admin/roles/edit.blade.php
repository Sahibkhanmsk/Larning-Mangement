<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.roles.index') }}" class="text-gray-400 hover:text-indigo-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h2 class="text-2xl font-black text-gray-900 dark:text-black tracking-tight">
                    🛡️ Edit Role: <span class="text-indigo-600">{{ $role->name }}</span>
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Modify role permissions and settings</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-2xl sm:rounded-3xl border border-gray-100 dark:border-gray-700">
            <div class="p-10">
                <form action="{{ route('admin.roles.update', $role) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-8">
                        <label for="name" class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-3">Role Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $role->name) }}" class="block w-full border-gray-200 dark:border-gray-700 dark:bg-gray-900 rounded-2xl shadow-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all duration-300" required @if($role->name === 'admin' || $role->name === 'teacher' || $role->name === 'student') readonly @endif>
                        @if($role->name === 'admin' || $role->name === 'teacher' || $role->name === 'student')
                            <p class="mt-2 text-[10px] text-gray-400 uppercase font-bold italic">System roles cannot have their names changed.</p>
                        @endif
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-10">
                        <label class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-4">Assign Permissions</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($permissions as $permission)
                                <label class="relative flex items-center p-4 rounded-2xl border {{ in_array($permission->id, $rolePermissions) ? 'border-indigo-200 bg-indigo-50/30' : 'border-gray-100' }} dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-750 transition cursor-pointer group">
                                    <div class="flex items-center h-5">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" @if(in_array($permission->id, $rolePermissions)) checked @endif class="w-5 h-5 text-indigo-600 border-gray-300 rounded-lg focus:ring-indigo-500">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <span class="font-bold text-gray-700 dark:text-gray-200 group-hover:text-indigo-600 transition tracking-tight">{{ $permission->name }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center justify-end pt-8 border-t border-gray-50 dark:border-gray-700">
                        <button type="submit" class="px-8 py-4 bg-indigo-600 text-white rounded-2xl font-black shadow-xl hover:bg-indigo-700 hover:-translate-y-1 transition-all duration-300 uppercase tracking-widest text-xs">
                            Update Role
                        </button>
                    </div>
                </form>
            </div>
        </div>
        </div>
    </div>
</x-app-layout>
