{{-- Header --}}
<header class="kt-header fixed top-0 z-10 start-0 end-0 flex items-stretch shrink-0 bg-background" data-kt-sticky="true" data-kt-sticky-class="border-b border-border" data-kt-sticky-name="header" id="header">
    <div class="kt-container-fixed flex justify-between items-stretch lg:gap-4" id="headerContainer">

        {{-- Mobile Logo --}}
        <div class="flex gap-2.5 lg:hidden items-center -ms-1">
            <a class="shrink-0" href="{{ url('/') }}">
                <img class="max-h-[25px] w-full" src="{{ asset('assets/media/app/mini-logo.svg') }}"/>
            </a>
            <div class="flex items-center">
                <button class="kt-btn kt-btn-icon kt-btn-ghost" data-kt-drawer-toggle="#sidebar">
                    <i class="ki-filled ki-menu"></i>
                </button>
            </div>
        </div>
        {{-- End of Mobile Logo --}}

        {{-- Topbar --}}
        <div class="flex items-center gap-2 lg:gap-3.5 ms-auto" id="topbar">

            {{-- Theme Toggle --}}
            <div class="flex items-center">
                <button class="kt-btn kt-btn-icon kt-btn-ghost" data-kt-theme-toggle="true">
                    <i class="ki-filled ki-moon text-lg"></i>
                    <i class="ki-filled ki-sun text-lg hidden"></i>
                </button>
            </div>

            {{-- User Dropdown --}}
            <div class="flex items-center" data-kt-menu-placement="bottom-end" data-kt-menu-toggle="click">
                <button class="kt-btn kt-btn-icon kt-btn-ghost rounded-full" id="user_menu_toggle">
                    <img alt="User Avatar" class="size-9 rounded-full border-2 border-primary/20 shrink-0" src="{{ asset('assets/media/avatars/300-2.png') }}"/>
                </button>
                <div class="kt-menu kt-menu-default min-w-[220px] py-2" data-kt-menu="true" id="user_menu">
                    <div class="kt-menu-item px-3 py-2 border-b border-border mb-1">
                        <div class="flex items-center gap-2.5">
                            <img alt="User" class="size-10 rounded-full" src="{{ asset('assets/media/avatars/300-2.png') }}"/>
                            <div class="flex flex-col gap-0.5">
                                <a class="text-sm font-semibold text-foreground hover:text-primary" href="#">
                                    {{ auth()->user()->name ?? 'Admin' }}
                                </a>
                                <span class="text-xs text-muted-foreground">
                                    {{ auth()->user()->email ?? '' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="kt-menu-item">
                        <a class="kt-menu-link gap-2" href="#">
                            <span class="kt-menu-icon"><i class="ki-filled ki-setting-2"></i></span>
                            <span class="kt-menu-title">Settings</span>
                        </a>
                    </div>
                    <div class="kt-menu-separator"></div>
                    <div class="kt-menu-item">
                        <a class="kt-menu-link gap-2" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <span class="kt-menu-icon"><i class="ki-filled ki-exit-right"></i></span>
                            <span class="kt-menu-title">Log out</span>
                        </a>
                        <form action="{{ route('logout') }}" id="logout-form" method="POST" style="display:none;">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
            {{-- End of User --}}

        </div>
        {{-- End of Topbar --}}

    </div>
</header>
{{-- End of Header --}}
