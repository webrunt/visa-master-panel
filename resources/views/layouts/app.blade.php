<!DOCTYPE html>
<html class="h-full" data-kt-theme="true" data-kt-theme-mode="light" dir="ltr" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <base href="{{ url('/') }}/">
    @include('partials.head')
</head>
<body class="antialiased flex h-full text-base text-foreground bg-background demo1 kt-sidebar-fixed kt-header-fixed">

    @include('partials.theme-mode')

    {{-- Page / Main --}}
    <div class="flex grow">

        @include('partials.sidebar')

        {{-- Wrapper --}}
        <div class="kt-wrapper flex grow flex-col">

            @include('partials.header')

            {{-- Content --}}
            <main class="grow pt-5" id="content" role="content">
                <div class="kt-container-fixed" id="contentContainer">
                    @yield('content')
                </div>
            </main>
            {{-- End of Content --}}

            @include('partials.footer')

        </div>
        {{-- End of Wrapper --}}

    </div>
    {{-- End of Main --}}

    @include('partials.scripts')

</body>
</html>
