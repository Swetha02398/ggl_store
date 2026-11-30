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
    <div class="glass-card p-4 rounded-xl border border-gold-500/20">
        <form method="GET" action="{{ route('admin.enquiries.index') }}" class="admin-filter-form grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="sm:col-span-2 lg:col-span-3 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, phone, email, subject..." 
                       class="w-full pl-9 pr-4 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                <svg class="w-4 h-4 absolute left-3 top-2.5 text-[#8F998A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <div>
                <select name="status" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                    <option value="">All Statuses</option>
                    <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Unread Only</option>
                    <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Read Only</option>
                </select>
            </div>
            <div class="admin-filter-actions flex items-center gap-1.5 w-full min-w-0">
                <button type="submit" class="admin-filter-btn flex-1 min-w-0 py-2 px-2 rounded-lg bg-[#174D35] text-white hover:bg-[#376B48] border border-[#174D35] text-xs font-semibold transition text-center">Filter</button>
                <a href="{{ route('admin.enquiries.index') }}" class="admin-filter-reset flex-1 min-w-0 py-2 px-2 rounded-lg bg-white text-[#174D35] hover:bg-[#EEF3ED] border border-[#E5D5A5] text-xs font-medium transition text-center">Clear</a>
            </div>
        </form>
    </div>

    <!-- Enquiries List Container -->
    <div class="space-y-4" id="admin-table-container">
        @forelse($enquiries as $enquiry)
            <div class="glass-card rounded-2xl border {{ $enquiry->is_read ? 'border-gold-500/15' : 'border-gold-500/40 bg-gold-500/5' }} p-5 sm:p-6 shadow-gold-sm transition">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gold-500/10 pb-3 mb-3">
                    <div class="flex items-center gap-2">
                        @if(!$enquiry->is_read)
                            <span class="w-2.5 h-2.5 rounded-full bg-gold-400 animate-pulse"></span>
                        @endif
                        <h3 class="font-heading font-bold text-[#174D35] text-sm">{{ $enquiry->name }}</h3>
                        <span class="text-[10px] text-[#5C6658] font-mono">&bull; {{ $enquiry->created_at->format('d M Y, h:i A') }}</span>
                    </div>

                    <div class="flex items-center gap-2">
                        @if(!$enquiry->is_read)
                            <form action="{{ route('admin.enquiries.read', $enquiry->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="px-2.5 py-1 rounded-lg text-[10px] font-semibold bg-green-500/10 text-green-700 border border-green-500/30 hover:bg-green-500/20">Mark as Read</button>
                            </form>
                        @else
                            <span class="text-[10px] font-mono text-[#5C6658]">Read</span>
                        @endif

                        <form action="{{ route('admin.enquiries.destroy', $enquiry->id) }}" method="POST" onsubmit="return confirm('Delete this enquiry?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1 rounded-lg border border-red-500/20 text-red-500 hover:bg-red-500/10" title="Delete">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-4 text-xs text-[#5C6658] mb-3 font-mono">
                    <span>Phone: <a href="tel:{{ $enquiry->phone }}" class="text-[#174D35] font-semibold hover:underline">+91 {{ $enquiry->phone }}</a></span>
                    <span>&bull;</span>
                    <span>Email: <a href="mailto:{{ $enquiry->email }}" class="text-[#174D35] font-semibold hover:underline">{{ $enquiry->email }}</a></span>
                    @if($enquiry->subject)
                        <span>&bull;</span>
                        <span class="text-[#174D35] font-semibold">Subject: {{ $enquiry->subject }}</span>
                    @endif
                </div>

                <div class="p-3.5 rounded-xl bg-[#EEF3ED] border border-[#E5D5A5] text-xs text-[#292D27] leading-relaxed">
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
