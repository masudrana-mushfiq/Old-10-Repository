@php
    // Load menu configuration from config file
    $menuConfig = config('dashboard.menu.items', []);
@endphp

<div class="sidebar" id="sidebar">
    <button class="sidebar-close" onclick="toggleSidebar()">
        <i class="bi bi-x-lg"></i>
    </button>

    <div class="sidebar-brand">
        <svg width="40" height="40" viewBox="0 0 1024 1024" fill="none" xmlns="http://www.w3.org/2000/svg"
            style="flex-shrink: 0;">
            <rect width="1024" height="1024" fill="#E8F5E9" />
            <path
                d="M496.6 239C482.5 219.5 459.9 208 435.9 208C394.5 208 361 241.5 361 282.9V285.3C361 349.7 443 418.7 483.2 448.6C496.2 458.3 513.7 458.3 526.7 448.6C566.9 418.6 648.9 349.7 648.9 285.3V282.9C648.9 241.5 615.4 208 574 208C550 208 527.4 219.5 513.3 239L505 250.7L496.6 239ZM326.3 549.5L283.7 592H249C231.3 592 217 606.3 217 624V688C217 705.7 231.3 720 249 720H569.5C598.5 720 626.8 710.7 650.2 693.5L776.8 600.2C794.6 587.1 798.4 562.1 785.3 544.3C772.2 526.5 747.2 522.7 729.4 535.8L609.6 624H497C483.7 624 473 613.3 473 600C473 586.7 483.7 576 497 576H569C586.7 576 601 561.7 601 544C601 526.3 586.7 512 569 512H416.8C382.9 512 350.3 525.5 326.3 549.5Z"
                fill="#2E7D32" />
        </svg>
        <span>Jibon Bondhu</span>
    </div>

    <div class="sidebar-scrollable">
        <ul class="sidebar-menu">
            @foreach ($menuConfig as $item)
                @if (isset($item['type']) && $item['type'] === 'divider')
                    <li class="sidebar-divider"></li>
                @else
                    @php
                        $isActive = false;
                        if ($item['route'] !== '#') {
                            $isActive = request()->routeIs($item['route']);
                        }

                        $hasSubmenu = isset($item['submenu']) && count($item['submenu']) > 0;
                        $hasBadge = isset($item['badge']) && !empty($item['badge']);
                        $badgeColor = $item['badge_color'] ?? 'primary';

                        // Check if any submenu item is active
                        $hasActiveSubmenu = false;
                        if ($hasSubmenu) {
                            foreach ($item['submenu'] as $subMenuItem) {
                                if ($subMenuItem['route'] !== '#' && request()->routeIs($subMenuItem['route'])) {
                                    $hasActiveSubmenu = true;
                                    $isActive = true; // Mark parent as active
                                    break;
                                }
                            }
                        }
                    @endphp
                    <li
                        class="sidebar-menu-item {{ $hasSubmenu ? 'has-submenu' : '' }} {{ $isActive ? 'active' : '' }}">
                        <a href="{{ $item['route'] === '#' ? '#' : route($item['route']) }}"
                            class="{{ $isActive ? 'active' : '' }}"
                            @if ($hasSubmenu) onclick="toggleSubmenu(event, this)" @endif>
                            <i class="bi {{ $item['icon'] }}"></i>
                            <div class="menu-label-wrapper">
                                <span class="menu-label">{{ $item['label'] }}</span>
                                @if ($hasBadge)
                                    <span class="badge bg-{{ $badgeColor }} menu-badge">{{ $item['badge'] }}</span>
                                @endif
                            </div>
                            @if ($hasSubmenu)
                                <i class="bi bi-chevron-right submenu-icon"></i>
                            @endif
                        </a>

                        @if ($hasSubmenu)
                            <ul class="submenu {{ $hasActiveSubmenu ? 'open' : '' }}">
                                @foreach ($item['submenu'] as $subItem)
                                    @php
                                        $subActive = false;
                                        if ($subItem['route'] !== '#') {
                                            $subActive = request()->routeIs($subItem['route']);
                                        }

                                        $hasSubBadge = isset($subItem['badge']) && !empty($subItem['badge']);
                                        $subBadgeColor = $subItem['badge_color'] ?? 'primary';
                                    @endphp
                                    <li class="submenu-item">
                                        <a href="{{ $subItem['route'] === '#' ? '#' : route($subItem['route']) }}"
                                            class="{{ $subActive ? 'active' : '' }}">
                                            <span>{{ $subItem['label'] }}</span>
                                            @if ($hasSubBadge)
                                                <span
                                                    class="badge bg-{{ $subBadgeColor }} submenu-badge">{{ $subItem['badge'] }}</span>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endif
            @endforeach
        </ul>

        <ul class="sidebar-menu"
            style="border-top: 1px solid rgba(255,255,255,0.15); margin-top: 1rem; padding-top: 1rem;">
            <li class="sidebar-menu-item">
                <form method="POST" action="{{ route('dashboard.logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout w-100">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>
</div>
