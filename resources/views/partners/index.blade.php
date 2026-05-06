@extends('layouts.app')

@section('title', 'Partners - Visa Master Panel')

@section('content')
    {{-- Page Toolbar --}}
    <div class="flex items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-semibold text-foreground">Partners</h1>
            <p class="text-sm text-muted-foreground mt-0.5">Manage your white-label visa application partners.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('partners.create') }}" class="kt-btn kt-btn-primary">
                <i class="ki-filled ki-plus"></i>
                Add Partner
            </a>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="kt-alert kt-alert-success flex items-center gap-2 mb-5">
            <i class="ki-filled ki-check-circle"></i>
            <span class="text-sm">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Table Card --}}
    <div class="kt-card">
        <div class="kt-card-body p-0">
            <div class="overflow-x-auto">
                <table class="kt-table w-full text-sm text-left">
                    <thead>
                        <tr class="text-xs text-muted-foreground uppercase border-b border-border bg-accent/20">
                            <th class="px-6 py-4 font-medium">Name</th>
                            <th class="px-6 py-4 font-medium">Domain</th>
                            <th class="px-6 py-4 font-medium">Status</th>
                            <th class="px-6 py-4 font-medium">Plan</th>
                            <th class="px-6 py-4 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse($partners as $partner)
                            <tr class="hover:bg-accent/10 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-foreground">{{ $partner->name }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="https://{{ $partner->domain }}" target="_blank" class="text-primary hover:underline">{{ $partner->domain }}</a>
                                </td>
                                <td class="px-6 py-4">
                                    @if($partner->status === 'active')
                                        <span class="kt-badge kt-badge-success kt-badge-outline kt-badge-sm">Active</span>
                                    @else
                                        <span class="kt-badge kt-badge-danger kt-badge-outline kt-badge-sm">Suspended</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 capitalize text-muted-foreground">
                                    {{ $partner->billing_plan }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('partners.edit', $partner) }}" class="kt-btn kt-btn-icon kt-btn-sm kt-btn-light kt-btn-hover-primary" title="Edit">
                                            <i class="ki-filled ki-pencil"></i>
                                        </a>
                                        <form action="{{ route('partners.destroy', $partner) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this partner?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="kt-btn kt-btn-icon kt-btn-sm kt-btn-light kt-btn-hover-danger" title="Delete">
                                                <i class="ki-filled ki-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-muted-foreground">
                                    No partners found. Click "Add Partner" to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination --}}
            @if($partners->hasPages())
                <div class="p-4 border-t border-border">
                    {{ $partners->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
