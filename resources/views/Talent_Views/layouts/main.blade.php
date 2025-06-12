<!DOCTYPE html>
<html lang="en">
@include('Talent_views.layouts.head')
<body>
    @include('Talent_views.layouts.sidebar')

    <main class="flex-grow-1">
        @yield('content')
    </main>

    @include('Talent_views.layouts.scripts')
</body>
</html>