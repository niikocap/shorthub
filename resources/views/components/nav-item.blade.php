@props(['href', 'active' => false, 'icon' => 'link'])

<a href="{{ $href }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-150
    {{ $active ? 'bg-indigo-500/10 text-indigo-400 shadow-sm' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800' }}">
    <x-icon :name="$icon" class="w-5 h-5" />
    <span>{{ $slot }}</span>
</a>
