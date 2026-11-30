@extends('admin.layouts.admin', ['title' => 'Customer Enquiries'])

@section('content')
<div x-data="{
    viewModal: false,
    activeEnquiry: null,
    openView(enquiry) {
        this.activeEnquiry = enquiry;
        this.viewModal = true;
    }
}" class="space-y-6">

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
                <button type="submit" class="admin-filter-btn flex-1 min-w-0 py-2 px-2 rounded-lg bg-[#174D35] text-white hover:bg-[#376B48] border border-[#174D35] text-xs font-semibold transition text-center cursor-pointer">Filter</button>
                <a href="{{ route('admin.enquiries.index') }}" class="admin-filter-reset flex-1 min-w-0 py-2 px-2 rounded-lg bg-white text-[#174D35] hover:bg-[#EEF3ED] border border-[#E5D5A5] text-xs font-medium transition text-center cursor-pointer">Clear</a>
            </div>
        </form>
    </div>

    <!-- Enquiries Table Container -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden" id="admin-table-container">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-16 text-center">S.No</th>
                        <th>Customer</th>
                        <th>Contact Info</th>
                        <th>Subject</th>
                        <th>Message Preview</th>
                        <th>Received At</th>
                        <th class="text-center">Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enquiries as $enquiry)
                        <tr class="{{ !$enquiry->is_read ? 'bg-gold-500/5' : '' }}">
                            <td class="text-center font-mono text-xs text-[#9A6B15] font-bold">
                                {{ ($enquiries->currentPage() - 1) * $enquiries->perPage() + $loop->iteration }}
                            </td>
                            <td>
                                <div class="flex items-center gap-2">
                                    @if(!$enquiry->is_read)
                                        <span class="w-2 h-2 rounded-full bg-gold-400 animate-pulse shrink-0" title="Unread Message"></span>
                                    @endif
                                    <div>
                                        <button type="button" @click='openView(@json($enquiry))' class="font-bold text-[#174D35] hover:text-[#376B48] text-xs text-left cursor-pointer transition">
                                            {{ $enquiry->name }}
                                        </button>
                                        @if($enquiry->ip_address)
                                            <span class="block text-[10px] text-[#8F998A] font-mono">IP: {{ $enquiry->ip_address }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="text-xs space-y-0.5 font-mono">
                                    <div>
                                        <a href="tel:{{ $enquiry->phone }}" class="text-[#174D35] font-semibold hover:underline flex items-center gap-1">
                                            <svg class="w-3 h-3 text-[#9A6B15]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                            <span>+91 {{ $enquiry->phone }}</span>
                                        </a>
                                    </div>
                                    <div>
                                        <a href="mailto:{{ $enquiry->email }}" class="text-[#5C6658] hover:text-[#174D35] hover:underline flex items-center gap-1 text-[11px]">
                                            <svg class="w-3 h-3 text-[#8F998A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                            <span class="truncate max-w-[170px]">{{ $enquiry->email }}</span>
                                        </a>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-[#EEF3ED] text-[#174D35] border border-[#E5D5A5] inline-block">
                                    {{ $enquiry->subject ?: 'General Enquiry' }}
                                </span>
                            </td>
                            <td>
                                <div class="text-xs text-[#5C6658] max-w-xs truncate cursor-pointer hover:text-[#174D35]" @click='openView(@json($enquiry))' title="Click to view full message">
                                    {{ Str::limit($enquiry->message, 55) }}
                                </div>
                            </td>
                            <td>
                                <div class="text-xs font-mono text-[#5C6658]">
                                    <span class="block text-[#292D27] font-semibold">{{ $enquiry->created_at->format('d M Y') }}</span>
                                    <span class="text-[10px] text-[#8F998A]">{{ $enquiry->created_at->format('h:i A') }}</span>
                                </div>
                            </td>
                            <td class="text-center">
                                @if(!$enquiry->is_read)
                                    <form action="{{ route('admin.enquiries.read', $enquiry->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-amber-500/15 text-amber-700 border border-amber-500/30 hover:bg-amber-500/25 transition cursor-pointer" title="Click to mark as read">
                                            Unread
                                        </button>
                                    </form>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-green-500/15 text-green-700 border border-green-500/30">
                                        Read
                                    </span>
                                @endif
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <form action="{{ route('admin.enquiries.destroy', $enquiry->id) }}" method="POST" onsubmit="return confirm('Delete this enquiry?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-red-500 hover:text-red-700 hover:bg-red-50 border border-transparent hover:border-red-200 transition cursor-pointer" title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-dark-muted text-xs">
                                No customer enquiries found in the inbox.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($enquiries->hasPages())
            <div class="p-4 border-t border-gold-500/20">
                {{ $enquiries->links() }}
            </div>
        @endif
    </div>

    <!-- Single Data View Modal for Enquiry -->
    <div x-show="viewModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="viewModal = false" class="glass-card max-w-2xl w-full rounded-2xl border border-gold-500/30 p-6 shadow-gold space-y-5 bg-white text-[#292D27]">
            <div class="flex items-center justify-between border-b border-[#E5D5A5] pb-3">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-[#EEF3ED] border border-[#E5D5A5] flex items-center justify-center text-[#174D35]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    </span>
                    <div>
                        <h3 class="font-heading font-bold text-sm text-[#174D35]">Customer Enquiry Details</h3>
                        <p class="text-[11px] text-[#5C6658] font-mono">Enquiry ID #<span x-text="activeEnquiry?.id"></span></p>
                    </div>
                </div>
                <button type="button" @click="viewModal = false" class="p-1 rounded-lg text-[#5C6658] hover:text-[#174D35] hover:bg-[#EEF3ED] transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <template x-if="activeEnquiry">
                <div class="space-y-4 text-xs">
                    <!-- Customer Summary Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="p-3 rounded-xl bg-[#EEF3ED] border border-[#E5D5A5]">
                            <span class="text-[10px] text-[#5C6658] uppercase font-bold block mb-1">Customer Name</span>
                            <span class="text-xs font-bold text-[#174D35]" x-text="activeEnquiry.name"></span>
                        </div>
                        <div class="p-3 rounded-xl bg-[#EEF3ED] border border-[#E5D5A5]">
                            <span class="text-[10px] text-[#5C6658] uppercase font-bold block mb-1">Phone Number</span>
                            <a :href="'tel:' + activeEnquiry.phone" class="text-xs font-bold font-mono text-[#174D35] hover:underline" x-text="'+91 ' + activeEnquiry.phone"></a>
                        </div>
                        <div class="p-3 rounded-xl bg-[#EEF3ED] border border-[#E5D5A5]">
                            <span class="text-[10px] text-[#5C6658] uppercase font-bold block mb-1">Email Address</span>
                            <a :href="'mailto:' + activeEnquiry.email" class="text-xs font-bold font-mono text-[#174D35] hover:underline truncate block" x-text="activeEnquiry.email"></a>
                        </div>
                    </div>

                    <!-- Details Row -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-3.5 rounded-xl border border-[#E5D5A5] bg-[#F8F7F1]">
                        <div>
                            <span class="text-[10px] text-[#5C6658] uppercase font-bold block">Subject</span>
                            <span class="text-xs font-semibold text-[#174D35]" x-text="activeEnquiry.subject || 'General Enquiry'"></span>
                        </div>
                        <div>
                            <span class="text-[10px] text-[#5C6658] uppercase font-bold block">Status</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold mt-0.5" 
                                  :class="activeEnquiry.is_read ? 'bg-green-100 text-green-800 border border-green-300' : 'bg-amber-100 text-amber-800 border border-amber-300'"
                                  x-text="activeEnquiry.is_read ? 'Read' : 'Unread'"></span>
                        </div>
                        <div>
                            <span class="text-[10px] text-[#5C6658] uppercase font-bold block">Received Date & Time</span>
                            <span class="text-xs font-mono text-[#292D27]" x-text="new Date(activeEnquiry.created_at).toLocaleString('en-IN', { dateStyle: 'medium', timeStyle: 'short' })"></span>
                        </div>
                        <div>
                            <span class="text-[10px] text-[#5C6658] uppercase font-bold block">Sender IP Address</span>
                            <span class="text-xs font-mono text-[#5C6658]" x-text="activeEnquiry.ip_address || 'Not Recorded'"></span>
                        </div>
                    </div>

                    <!-- Full Message Box -->
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold uppercase text-[#174D35] tracking-wider block">Customer Message</label>
                        <div class="p-4 rounded-xl bg-white border border-[#E5D5A5] text-xs text-[#292D27] leading-relaxed whitespace-pre-line min-h-[100px] shadow-xs" x-text="activeEnquiry.message"></div>
                    </div>

                    <!-- Action Bar in Modal -->
                    <div class="pt-3 border-t border-[#E5D5A5] flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <a :href="'mailto:' + activeEnquiry.email + '?subject=' + encodeURIComponent('Re: ' + (activeEnquiry.subject || 'Enquiry'))" class="btn-gold px-3.5 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <span>Reply via Email</span>
                            </a>
                            <a :href="'tel:' + activeEnquiry.phone" class="px-3.5 py-1.5 rounded-lg bg-white border border-[#E5D5A5] text-[#174D35] hover:bg-[#EEF3ED] text-xs font-semibold flex items-center gap-1.5 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span>Call Customer</span>
                            </a>
                        </div>
                        <template x-if="!activeEnquiry.is_read">
                            <form :action="'{{ url('admin/enquiries') }}/' + activeEnquiry.id + '/read'" method="POST" class="inline">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-[#174D35] text-white hover:bg-[#376B48] text-xs font-semibold transition cursor-pointer">
                                    Mark as Read
                                </button>
                            </form>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>

</div>
@endsection
