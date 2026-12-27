<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand"><a href="{{ url('dashboard') }}" class="brand-link"><span class="brand-text">Rental Mobil</span></a></div>
    <div class="sidebar-wrapper">
        <ul class="nav sidebar-menu flex-column">
            @foreach (['dashboard' => 'speedometer', 'pelanggan' => 'people', 'mobil' => 'car-front', 'rental' => 'cart'] as $menu => $icon)
                <li class="nav-item">
                    <a href="{{ url($menu) }}" class="nav-link {{ request()->is($menu.'*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-{{ $icon }}"></i>
                        <p>{{ ucfirst($menu) }}</p>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</aside>