<x-app-layout>
    <div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Course Categories 📚</h1>
            <p class="text-slate-500 font-medium">Organize courses into browseable topics.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 rounded-xl font-black text-xs text-white uppercase tracking-widest hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition transform hover:-translate-y-0.5">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                New Category
            </a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-8">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-slate-100">
                                <th class="pb-4 font-black uppercase tracking-widest text-[10px] text-slate-400">Name</th>
                                <th class="pb-4 font-black uppercase tracking-widest text-[10px] text-slate-400">Slug</th>
                                <th class="pb-4 font-black uppercase tracking-widest text-[10px] text-slate-400 text-center">Courses</th>
                                <th class="pb-4 font-black uppercase tracking-widest text-[10px] text-slate-400 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($categories as $category)
                                <tr class="group hover:bg-slate-50 transition duration-300">
                                    <td class="py-5 font-bold text-slate-800 group-hover:text-indigo-600 transition">{{ $category->name }}</td>
                                    <td class="py-5 text-sm text-slate-500 font-mono">{{ $category->slug }}</td>
                                    <td class="py-5 text-center">
                                        <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-lg text-xs font-black">
                                            {{ $category->courses_count }}
                                        </span>
                                    </td>
                                    <td class="py-5 text-right space-x-4">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="text-indigo-600 font-bold text-xs uppercase tracking-widest hover:underline">Edit</a>
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 font-bold text-xs uppercase tracking-widest hover:underline" onclick="return confirm('Delete this category? Associated courses might be affected.')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
