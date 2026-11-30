@extends('admin.layouts.admin', ['title' => 'Admin Profile'])

@section('content')
<div class="space-y-6 max-w-2xl">

    <!-- Header Strip -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Account</span>
                    <h1 class="text-xl font-heading font-bold gold-gradient-text">Admin Profile</h1>
                </div>
                <p class="text-xs text-dark-muted mt-1">Manage your administrative credentials and account display details.</p>
            </div>
            
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-gold-gradient text-black flex items-center justify-center font-bold text-lg shadow-gold-sm">
                    {{ substr($admin->name ?? 'A', 0, 1) }}
                </div>
                <div>
                    <span class="block text-sm font-semibold text-[#174D35]">{{ $admin->name }}</span>
                    <span class="text-xs text-[#376B48] font-mono capitalize">{{ $admin->role->name ?? $admin->role->slug ?? 'Super Admin' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Details Card -->
    <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-5">
        <div class="border-b border-gold-500/15 pb-3">
            <h2 class="text-sm font-heading font-bold gold-gradient-text uppercase tracking-wider">Profile Information</h2>
            <p class="text-[11px] text-dark-muted mt-0.5">Update your administrative display name.</p>
        </div>

        <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <!-- Full Name (Editable) -->
            <div>
                <label class="block text-dark-muted mb-1.5 font-medium">Full Name <span class="text-red-400">*</span></label>
                <input type="text" 
                       name="name" 
                       value="{{ old('name', $admin->name) }}" 
                       required 
                       class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none transition">
                @error('name')
                    <p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email Address (NON-EDITABLE as requested) -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-dark-muted font-medium">Email Address</label>
                    <span class="text-[10px] text-dark-muted/80 flex items-center gap-1 font-mono">
                        <svg class="w-3 h-3 text-gold-400/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Non-editable
                    </span>
                </div>
                <input type="email" 
                       value="{{ $admin->email }}" 
                       readonly 
                       tabindex="-1"
                       class="w-full bg-black/40 border border-white/10 rounded-xl px-3.5 py-2.5 text-dark-muted cursor-not-allowed select-none opacity-80 font-mono focus:outline-none focus:border-white/10">
            </div>

            <!-- Role & Status -->
            <div class="grid grid-cols-2 gap-4 pt-1">
                <div>
                    <label class="block text-dark-muted mb-1.5 font-medium">Assigned Role</label>
                    <div class="px-3.5 py-2.5 rounded-xl bg-black/40 border border-gold-500/20 text-gold-300 font-mono text-xs">
                        {{ $admin->role->name ?? $admin->role->slug ?? 'Super Admin' }}
                    </div>
                </div>
                <div>
                    <label class="block text-dark-muted mb-1.5 font-medium">Account Status</label>
                    <div class="px-3.5 py-2.5 rounded-xl bg-black/40 border border-leaf-500/20 text-leaf-300 font-medium text-xs flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-leaf-500"></span>
                        <span class="capitalize">{{ $admin->status ?? 'active' }}</span>
                    </div>
                </div>
            </div>

            <div class="pt-3">
                <button type="submit" 
                        class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-gold-gradient text-black font-semibold text-xs hover:opacity-90 transition shadow-gold-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Save Changes</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
