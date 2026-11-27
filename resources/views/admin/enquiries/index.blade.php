@extends('admin.layouts.admin', ['title' => 'Customer Enquiries'])

@section('content')
<div class="space-y-6">

    <!-- Top Header Strip -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Support Inbox</span>
                <h1 class="text-xl font-heading font-bold gold-gradient-text">Customer Messages & Enquiries</h1>
            </div>
            <p class="text-xs text-dark-muted mt-1">Direct inquiries submitted from the storefront Contact page.</p>
        </div>
        <div>
            <span class="px-3 py-1.5 rounded-xl border border-gold-500/30 bg-gold-500/10 text-gold-300 text-xs font-mono">
                Unread Messages: <strong>{{ $unreadCount }}</strong>
            </span>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="glass-card p-4 rounded-xl border border-gold-500/10">
        <form method="GET" action="{{ route('admin.enquiries.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, phone, email, subject..." class="w-full bg-surface-elevated/70 border border-gold-500/20 rounded-lg px-3 py-1.5 text-xs text-dark-text placeholder-dark-muted/60 focus:border-gold-400 focus:outline-none">
            </div>
            <div>
                <select name="status" class="w-full bg-surface-elevated/70 border border-gold-500/20 rounded-lg px-3 py-1.5 text-xs text-dark-text focus:border-gold-400 focus:outline-none">
                    <option value="">All Statuses</option>
                    <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Unread Only</option>
                    <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Read Only</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="w-full btn-gold px-3 py-1.5 text-xs font-semibold rounded-lg text-center">Filter</button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.enquiries.index') }}" class="px-3 py-1.5 text-xs text-dark-muted hover:text-dark-text border border-gold-500/20 rounded-lg text-center">Clear</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Enquiries List -->
    <div class="space-y-4">
        @forelse($enquiries as $enquiry)
            <div class="glass-card rounded-2xl border {{ $enquiry->is_read ? 'border-gold-500/15' : 'border-gold-500/40 bg-gold-500/5' }} p-5 sm:p-6 shadow-gold-sm transition">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gold-500/10 pb-3 mb-3">
                    <div class="flex items-center gap-2">
                        @if(!$enquiry->is_read)
                            <span class="w-2.5 h-2.5 rounded-full bg-gold-400 animate-pulse"></span>
                        @endif
                        <h3 class="font-heading font-bold text-dark-text text-sm">{{ $enquiry->name }}</h3>
                        <span class="text-[10px] text-dark-muted font-mono">&bull; {{ $enquiry->created_at->format('d M Y, h:i A') }}</span>
                    </div>

                    <div class="flex items-center gap-2">
                        @if(!$enquiry->is_read)
                            <form action="{{ route('admin.enquiries.read', $enquiry->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="px-2.5 py-1 rounded-lg text-[10px] font-semibold bg-green-500/10 text-green-400 border border-green-500/30 hover:bg-green-500/20">Mark as Read</button>
                            </form>
                        @else
                            <span class="text-[10px] font-mono text-dark-muted">Read</span>
                        @endif

                        <form action="{{ route('admin.enquiries.destroy', $enquiry->id) }}" method="POST" onsubmit="return confirm('Delete this enquiry?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1 rounded-lg border border-red-500/20 text-red-400 hover:bg-red-500/10" title="Delete">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-4 text-xs text-dark-muted mb-3 font-mono">
                    <span>Phone: <a href="tel:{{ $enquiry->phone }}" class="text-gold-400 hover:underline">+91 {{ $enquiry->phone }}</a></span>
                    <span>&bull;</span>
                    <span>Email: <a href="mailto:{{ $enquiry->email }}" class="text-gold-400 hover:underline">{{ $enquiry->email }}</a></span>
                    @if($enquiry->subject)
                        <span>&bull;</span>
                        <span class="text-dark-text font-medium">Subject: {{ $enquiry->subject }}</span>
                    @endif
                </div>

                <div class="p-3.5 rounded-xl bg-surface-elevated/70 border border-gold-500/10 text-xs text-dark-text leading-relaxed">
                    {{ $enquiry->message }}
                </div>
            </div>
        @empty
            <div class="glass-card rounded-2xl border border-gold-500/20 p-12 text-center text-dark-muted text-xs">
                No customer enquiries found in the inbox.
            </div>
        @endforelse

        @if($enquiries->hasPages())
            <div class="pt-4">
                {{ $enquiries->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
