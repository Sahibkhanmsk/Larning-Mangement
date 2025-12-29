<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.roles.index') }}" class="w-12 h-12 flex items-center justify-center rounded-xl bg-white hover:bg-slate-700 text-gray-600 hover:text-white transition-all hover:scale-110 shadow-lg border border-gray-200 hover:border-slate-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <div>
                    <h2 class="text-3xl font-black text-gray-900 tracking-tight">
                        🛡️ Create New Role
                    </h2>
                    <p class="text-sm text-gray-500 font-semibold mt-0.5">Define a new security role with custom permissions</p>
                </div>
            </div>
            <div class="hidden md:flex items-center space-x-3">
                <span class="px-4 py-2 bg-gradient-to-r from-slate-50 to-blue-50 text-slate-700 rounded-xl text-xs font-black uppercase tracking-wider shadow-sm border border-slate-200">✨ New Role</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('admin.roles.store') }}" method="POST" class="space-y-8">
                @csrf
                
                <!-- Role Information Card -->
                <div class="bg-white rounded-3xl shadow-2xl border-2 border-gray-100 overflow-hidden transform hover:scale-[1.01] transition-all duration-300">
                    <div class="bg-gradient-to-br from-slate-700 via-slate-800 to-slate-900 px-10 py-8 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-32 -mt-32"></div>
                        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full -ml-24 -mb-24"></div>
                        <div class="relative">
                            <div class="flex items-center space-x-3 mb-2">
                                <div class="w-10 h-10 bg-white/20 backdrop-blur rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd"></path></svg>
                                </div>
                                <h3 class="text-xl font-black text-white uppercase tracking-wider">
                                    Role Details
                                </h3>
                            </div>
                            <p class="text-indigo-100 text-sm font-medium">Basic information about this security role</p>
                        </div>
                    </div>
                    <div class="p-10 bg-gradient-to-br from-gray-50 to-white">
                        <div class="max-w-3xl">
                            <label for="name" class="block text-sm font-black text-gray-700 uppercase tracking-wider mb-3 flex items-center">
                                <span class="w-2 h-2 bg-slate-600 rounded-full mr-2"></span>
                                Role Name <span class="text-red-500 ml-1">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                                   class="block w-full px-6 py-5 bg-white border-2 border-gray-200 rounded-2xl shadow-sm focus:ring-4 focus:ring-slate-500/20 focus:border-slate-600 transition-all duration-300 text-gray-900 font-bold placeholder-gray-400 hover:border-gray-300" 
                                   required 
                                   placeholder="e.g. Content Manager, Course Moderator, Support Staff">
                            @error('name')
                                <div class="mt-4 flex items-start text-sm text-red-700 bg-red-50 px-5 py-4 rounded-2xl border-l-4 border-red-500 shadow-sm">
                                    <svg class="w-5 h-5 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                    <span class="font-semibold">{{ $message }}</span>
                                </div>
                            @enderror
                            <div class="mt-3 flex items-start bg-slate-50 px-4 py-3 rounded-xl border border-slate-200">
                                <svg class="w-5 h-5 text-slate-600 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                                <p class="text-xs text-slate-700 font-semibold leading-relaxed">Choose a descriptive and unique name that clearly identifies the role's purpose and responsibilities</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Permissions Card -->
                <div class="bg-white rounded-3xl shadow-2xl border-2 border-gray-100 overflow-hidden transform hover:scale-[1.01] transition-all duration-300">
                    <div class="bg-gradient-to-br from-blue-600 via-blue-700 to-cyan-700 px-10 py-8 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-32 -mt-32"></div>
                        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full -ml-24 -mb-24"></div>
                        <div class="relative">
                            <div class="flex items-center space-x-3 mb-2">
                                <div class="w-10 h-10 bg-white/20 backdrop-blur rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"></path></svg>
                                </div>
                                <h3 class="text-xl font-black text-white uppercase tracking-wider">
                                    Assign Permissions
                                </h3>
                            </div>
                            <p class="text-blue-100 text-sm font-medium">Select what this role can access and modify in the system</p>
                        </div>
                    </div>
                    <div class="p-10 bg-gradient-to-br from-gray-50 to-white">
                        @if($permissions->isEmpty())
                            <div class="text-center py-16 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-300">
                                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                </div>
                                <p class="text-gray-600 font-bold text-lg mb-2">No Permissions Available</p>
                                <p class="text-gray-500 text-sm">There are no permissions configured in the system yet</p>
                            </div>
                        @else
                            <div class="mb-6">
                                <div class="flex items-center justify-between mb-5">
                                    <div class="flex items-center space-x-2">
                                        <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                                        <p class="text-sm font-black text-gray-700 uppercase tracking-wider">Available Permissions</p>
                                    </div>
                                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold">{{ $permissions->count() }} Total</span>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                                @foreach($permissions as $permission)
                                    <label class="relative group cursor-pointer">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" class="peer sr-only">
                                        <div class="flex items-start p-5 rounded-2xl border-2 border-gray-200 bg-white hover:border-blue-300 hover:shadow-xl transition-all duration-300 peer-checked:border-blue-600 peer-checked:bg-gradient-to-br peer-checked:from-blue-50 peer-checked:to-cyan-50 peer-checked:shadow-2xl peer-checked:shadow-blue-200/50 hover:scale-105">
                                            <div class="flex-shrink-0 w-7 h-7 border-2 border-gray-300 rounded-xl flex items-center justify-center mr-3 peer-checked:border-blue-600 peer-checked:bg-blue-600 transition-all shadow-sm">
                                                <svg class="w-5 h-5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                            </div>
                                            <div>
                                                <span class="text-sm font-bold text-gray-800 group-hover:text-blue-600 peer-checked:text-blue-700 transition-colors leading-tight block">
                                                    {{ ucwords(str_replace('-', ' ', $permission->name)) }}
                                                </span>
                                                <span class="text-xs text-gray-500 mt-1 block font-medium peer-checked:text-blue-600">Permission Access</span>
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            
                            <div class="mt-8 flex items-start space-x-3 bg-gradient-to-r from-slate-50 to-gray-50 px-6 py-5 rounded-2xl border-2 border-slate-200">
                                <div class="flex-shrink-0 w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-slate-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-black text-slate-900 mb-1">💡 Pro Tip</p>
                                    <p class="text-xs text-slate-700 font-semibold leading-relaxed">Select permissions carefully based on the role's responsibilities. You can always modify these settings later from the edit page.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-between bg-gradient-to-r from-white to-gray-50 rounded-3xl shadow-2xl border-2 border-gray-200 px-10 py-8">
                    <a href="{{ route('admin.roles.index') }}" class="inline-flex items-center px-8 py-4 bg-white border-2 border-gray-300 text-gray-700 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-gray-50 hover:border-gray-400 transition-all hover:shadow-lg hover:scale-105">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-10 py-5 bg-gradient-to-r from-slate-700 via-slate-800 to-gray-900 text-white rounded-2xl font-black shadow-2xl hover:shadow-slate-500/50 hover:-translate-y-1 transition-all duration-300 uppercase tracking-widest text-xs hover:scale-105">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        Create Role
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
