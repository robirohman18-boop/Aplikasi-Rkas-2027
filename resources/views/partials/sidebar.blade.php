@php
    $isActive = fn ($item) => isset($item['route'])
        ? request()->routeIs($item['route'])
        : (isset($item['slug']) && request()->is('modul/' . $item['slug']));
@endphp
<aside class="sidebar">
    <div class="brand">
        <span class="logo"><i class="bi bi-mortarboard-fill"></i></span>
        <h5>RKAS</h5>
        <small>Rencana Kegiatan dan<br>Anggaran Sekolah</small>
    </div>

    @foreach (config('menu') as $i => $menu)
        @continue(isset($menu['can']) && ! auth()->user()->can($menu['can']))

        @if (empty($menu['children']))
            <a href="{{ route($menu['route']) }}" class="nav-top {{ $isActive($menu) ? 'active' : '' }}">
                <i class="bi {{ $menu['icon'] }}"></i> {{ $menu['title'] }}
            </a>
        @else
            @php $open = collect($menu['children'])->contains(fn ($c) => $isActive($c)); @endphp
            <a class="nav-top" data-bs-toggle="collapse" href="#menu{{ $i }}" aria-expanded="{{ $open ? 'true' : 'false' }}">
                <i class="bi {{ $menu['icon'] }}"></i> {{ $menu['title'] }}
                <i class="bi bi-chevron-down chev"></i>
            </a>
            <div class="collapse nav-sub {{ $open ? 'show' : '' }}" id="menu{{ $i }}">
                @foreach ($menu['children'] as $child)
                    <a href="{{ route('modul.soon', $child['slug']) }}" class="{{ $isActive($child) ? 'active' : '' }}">{{ $child['title'] }}</a>
                @endforeach
            </div>
        @endif
    @endforeach

    <hr class="border-light opacity-25 mx-3">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="nav-top w-100 border-0 bg-transparent text-start text-white"><i class="bi bi-box-arrow-left"></i> Keluar</button>
    </form>
</aside>
