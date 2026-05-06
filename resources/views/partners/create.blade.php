@extends('layouts.app')

@section('title', 'Add Partner - Visa Master Panel')

@section('content')
    {{-- Page Toolbar --}}
    <div class="flex items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-semibold text-foreground">Add Partner</h1>
            <p class="text-sm text-muted-foreground mt-0.5">Register a new child node in the Master Panel.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('partners.index') }}" class="kt-btn kt-btn-outline">
                Back to List
            </a>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="kt-card max-w-3xl">
        <form action="{{ route('partners.store') }}" method="POST" class="kt-card-body p-8 flex flex-col gap-6">
            @csrf

            {{-- Errors --}}
            @if ($errors->any())
                <div class="kt-alert kt-alert-danger flex flex-col gap-1 mb-2">
                    @foreach ($errors->all() as $error)
                        <div class="flex items-center gap-2 text-sm">
                            <i class="ki-filled ki-information-2"></i>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Name --}}
                <div class="flex flex-col gap-2">
                    <label class="kt-form-label font-medium" for="name">Company Name <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="kt-input" value="{{ old('name') }}" placeholder="e.g. Visa Partner Inc." required>
                </div>

                {{-- Domain --}}
                <div class="flex flex-col gap-2">
                    <label class="kt-form-label font-medium" for="domain">Domain <span class="text-danger">*</span></label>
                    <input type="text" id="domain" name="domain" class="kt-input" value="{{ old('domain') }}" placeholder="e.g. visa.partner.com" required>
                    <span class="text-xs text-muted-foreground">The exact domain where the child app is hosted.</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- API URL --}}
                <div class="flex flex-col gap-2">
                    <label class="kt-form-label font-medium" for="api_url">API URL <span class="text-danger">*</span></label>
                    <input type="url" id="api_url" name="api_url" class="kt-input" value="{{ old('api_url') }}" placeholder="e.g. https://visa.partner.com/api" required>
                </div>

                {{-- Master API Key --}}
                <div class="flex flex-col gap-2">
                    <label class="kt-form-label font-medium" for="master_api_key">Master API Key <span class="text-danger">*</span></label>
                    <div class="flex gap-2">
                        <input type="text" id="master_api_key" name="master_api_key" class="kt-input font-mono" value="{{ old('master_api_key') }}" placeholder="sk_live_..." required readonly>
                        <button type="button" id="generate_key_btn" class="kt-btn kt-btn-light shrink-0">
                            <i class="ki-filled ki-arrows-circle"></i> Generate
                        </button>
                    </div>
                    <span class="text-xs text-muted-foreground">This key must match the <code class="bg-accent px-1 rounded">MASTER_API_KEY</code> in the child app's .env file.</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Billing Plan --}}
                <div class="flex flex-col gap-2">
                    <label class="kt-form-label font-medium" for="billing_plan">Billing Plan <span class="text-danger">*</span></label>
                    <select id="billing_plan" name="billing_plan" class="kt-select" required>
                        <option value="">Select a plan</option>
                        <option value="monthly" {{ old('billing_plan') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                        <option value="annual" {{ old('billing_plan') == 'annual' ? 'selected' : '' }}>Annual</option>
                        <option value="enterprise" {{ old('billing_plan') == 'enterprise' ? 'selected' : '' }}>Enterprise</option>
                    </select>
                </div>

                {{-- Status --}}
                <div class="flex flex-col gap-2">
                    <label class="kt-form-label font-medium" for="status">Account Status <span class="text-danger">*</span></label>
                    <select id="status" name="status" class="kt-select" required>
                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>
            </div>

            <div class="border-t border-border pt-6 mt-2 flex justify-end">
                <button type="submit" class="kt-btn kt-btn-primary">
                    Save Partner
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const generateBtn = document.getElementById('generate_key_btn');
            const apiKeyInput = document.getElementById('master_api_key');

            function generateSecureKey() {
                // Generate a random string using crypto
                const array = new Uint8Array(24);
                window.crypto.getRandomValues(array);
                
                // Convert to hex
                const hexString = Array.from(array, byte => byte.toString(16).padStart(2, '0')).join('');
                
                return 'sk_live_' + hexString;
            }

            generateBtn.addEventListener('click', function() {
                apiKeyInput.value = generateSecureKey();
                
                // Optional: Flash a little feedback
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="ki-filled ki-check text-success"></i> Generated';
                setTimeout(() => {
                    this.innerHTML = originalText;
                }, 1500);
            });

            // Generate one automatically on first load if empty
            if (!apiKeyInput.value) {
                apiKeyInput.value = generateSecureKey();
            }
        });
    </script>
    @endpush
@endsection
