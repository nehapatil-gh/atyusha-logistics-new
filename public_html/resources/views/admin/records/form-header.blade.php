<header class="mb-4">
    <a class="small text-secondary text-decoration-none" href="{{ route('admin.'.$list.'.index') }}">&larr; {{ $listTitle }}</a>
    <h1 class="h3 mt-2 mb-1">{{ $heading }}</h1>
    @isset($intro)
        <p class="text-secondary mb-0">{{ $intro }}</p>
    @endisset
</header>
