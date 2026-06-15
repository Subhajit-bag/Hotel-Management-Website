@php
    $adminMenu = [
    ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'icon' => 'fa-tachometer-alt', 'active' => request()->routeIs('admin.dashboard')],
    ['label' => 'Logo', 'url' => route('admin.logo-footer.index'), 'icon' => 'fa-image', 'active' => request()->routeIs('admin.logo-footer.index')],
['label' => 'Home', 'url' => route('admin.admin.home.index'), 'icon' => 'fa-home', 'active' => request()->routeIs('admin.admin.home.index')],
        ['label' => 'About', 'url' => (function () { try { return route('admin.about.index'); } catch (Throwable $e) { return url('/admin/about'); } })(), 'icon' => 'fa-circle-info', 'active' => request()->routeIs('admin.about.index')],
        ['label' => 'Rooms', 'url' => route('admin.rooms.index'), 'icon' => 'fa-bed', 'active' => request()->routeIs('admin.rooms.*')],
        ['label' => 'Restaurant', 'url' => route('admin.restaurant.index'), 'icon' => 'fa-utensils', 'active' => request()->routeIs('admin.restaurant.*')],
        ['label' => 'Banquets', 'url' => route('admin.banquets.index'), 'icon' => 'fa-champagne-glasses', 'active' => request()->routeIs('admin.banquets.*')],
        ['label' => 'Spa', 'url' => route('admin.spa.index'), 'icon' => 'fa-spa', 'active' => request()->routeIs('admin.spa.index')],
        ['label' => 'Services', 'url' => route('services'), 'icon' => 'fa-concierge-bell', 'active' => request()->routeIs('services')],
        ['label' => 'Facilities', 'url' => route('admin.facilities.index'), 'icon' => 'fa-building-circle-check', 'active' => request()->routeIs('admin.facilities.*')],
        ['label' => 'Gallery', 'url' => route('admin.gallery.index'), 'icon' => 'fa-images', 'active' => request()->routeIs('admin.gallery.*')],
        ['label' => 'FAQ', 'url' => '#', 'icon' => 'fa-circle-question', 'active' => request()->routeIs('admin.faqs') || request()->routeIs('admin.faq.categories'), 'dropdown' => true, 'items' => [
            ['label' => 'Categories', 'url' => route('admin.faq.categories'), 'icon' => 'fa-tags', 'active' => request()->routeIs('admin.faq.categories')],
            ['label' => 'All FAQs', 'url' => route('admin.faqs'), 'icon' => 'fa-list', 'active' => request()->routeIs('admin.faqs')],
        ]],
        ['label' => 'Testimonials', 'url' => route('admin.testimonials.index'), 'icon' => 'fa-comments', 'active' => request()->routeIs('admin.testimonials.*')],
        ['label' => 'Blog', 'url' => route('admin.blogs.index'), 'icon' => 'fa-newspaper', 'active' => request()->routeIs('admin.blogs.*')],
        ['label' => 'User Feedback', 'url' => route('admin.user-feedbacks'), 'icon' => 'fa-message', 'active' => request()->routeIs('admin.user-feedbacks')],
        ['label' => 'Social Links', 'url' => route('admin.social-links'), 'icon' => 'fa-share-nodes', 'active' => request()->routeIs('admin.social-links')],
    ];
@endphp

<nav class="col-md-3 col-lg-2 d-md-block admin-sidebar">
    <div class="admin-sidebar-inner">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}" aria-label="Admin dashboard">
            <span class="admin-brand-logo">
                <img src="{{ asset('images/logo.png') }}" alt="Hotel logo">
            </span>
            <span>
                <strong>Admin</strong>
                <small>Hotel Panel</small>
            </span>
        </a>

        <div class="admin-menu-label">Website Sections</div>
        {{-- Debug: about url --}}
        {{-- <div style="display:none">AboutURL={{ (function(){ try { return route('admin.about.index'); } catch (Throwable $e) { return url('/admin/about'); } })()) }}</div> --}}

        <ul class="admin-nav">
            @foreach($adminMenu as $item)
                @if(isset($item['dropdown']) && $item['dropdown'])
                    <li class="admin-nav-item admin-dropdown">
                        <a class="admin-nav-link dropdown-toggle {{ $item['active'] ? 'active' : '' }}" href="#" data-toggle="dropdown" aria-expanded="false">
                            <i class="fas {{ $item['icon'] }}"></i>
                            <span>{{ $item['label'] }}</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </a>
                        <ul class="admin-dropdown-menu">
                            @foreach($item['items'] as $subitem)
                                <li>
                                    <a class="admin-dropdown-link {{ $subitem['active'] ? 'active' : '' }}" href="{{ $subitem['url'] }}">
                                        <i class="fas {{ $subitem['icon'] }}"></i>
                                        <span>{{ $subitem['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @else
                    <li class="admin-nav-item">
                        <a class="admin-nav-link {{ $item['active'] ? 'active' : '' }}" href="{{ $item['url'] }}">
                            <i class="fas {{ $item['icon'] }}"></i>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    </li>
                @endif
            @endforeach
        </ul>

        <div class="admin-sidebar-footer">
            <a class="admin-logout" href="#" id="logoutBtn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>
</nav>

@once
    @push('styles')
        <style>
            .admin-sidebar {
                min-height: 100vh;
                background: #101820;
                padding: 0;
                color: #fff;
                box-shadow: 8px 0 24px rgba(16, 24, 32, 0.08);
            }

            .admin-sidebar-inner {
                position: sticky;
                top: 0;
                display: flex;
                flex-direction: column;
                height: 100vh;
                padding: 18px 14px;
                overflow-y: auto;
            }

            .admin-brand {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 12px 10px 18px;
                color: #fff;
                text-decoration: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            }

            .admin-brand:hover {
                color: #fff;
            }

            .admin-brand-logo {
                display: grid;
                place-items: center;
                width: 48px;
                height: 48px;
                background: #fff;
                border-radius: 8px;
                overflow: hidden;
            }

            .admin-brand-logo img {
                max-width: 40px;
                max-height: 40px;
                object-fit: contain;
            }

            .admin-brand strong,
            .admin-brand small {
                display: block;
                line-height: 1.2;
            }

            .admin-brand strong {
                font-size: 17px;
                letter-spacing: 0;
            }

            .admin-brand small {
                margin-top: 3px;
                color: #aab5c0;
                font-size: 12px;
            }

            .admin-menu-label {
                margin: 18px 10px 8px;
                color: #8fa0af;
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 0;
                text-transform: uppercase;
            }

            .admin-nav {
                display: flex;
                flex-direction: column;
                gap: 4px;
                padding: 0;
                margin: 0;
                list-style: none;
            }

            .admin-nav-link {
                display: flex;
                align-items: center;
                gap: 11px;
                min-height: 42px;
                padding: 10px 12px;
                color: #d7dee6;
                text-decoration: none;
                border-radius: 8px;
                transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
                position: relative;
            }

            .admin-nav-link i:first-child {
                width: 18px;
                color: #c9a66b;
                text-align: center;
                font-size: 15px;
            }

            .dropdown-arrow {
                margin-left: auto;
                font-size: 12px;
                transition: transform 0.3s ease;
            }

            .admin-dropdown.open .dropdown-arrow {
                transform: rotate(180deg);
            }

            .admin-nav-link:hover,
            .admin-nav-link.active {
                color: #fff;
                background: rgba(201, 166, 107, 0.16);
                transform: translateX(3px);
            }

            .admin-nav-link.active {
                box-shadow: inset 3px 0 0 #c9a66b;
            }

            /* Dropdown Menu Styles */
            .admin-dropdown-menu {
                display: none;
                list-style: none;
                padding: 8px 0 8px 35px;
                margin: 4px 0 0 0;
                background: rgba(0, 0, 0, 0.2);
                border-radius: 8px;
            }

            .admin-dropdown.open .admin-dropdown-menu {
                display: block;
                animation: slideDown 0.3s ease;
            }

            @keyframes slideDown {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .admin-dropdown-link {
                display: flex;
                align-items: center;
                gap: 11px;
                padding: 8px 12px;
                color: #b8c5d0;
                text-decoration: none;
                border-radius: 6px;
                font-size: 14px;
                transition: all 0.2s ease;
            }

            .admin-dropdown-link i {
                width: 18px;
                font-size: 13px;
                color: #c9a66b;
            }

            .admin-dropdown-link:hover {
                color: #fff;
                background: rgba(201, 166, 107, 0.12);
                transform: translateX(3px);
            }

            .admin-dropdown-link.active {
                color: #fff;
                background: rgba(201, 166, 107, 0.2);
                box-shadow: inset 2px 0 0 #c9a66b;
            }

            .admin-sidebar-footer {
                margin-top: auto;
                padding-top: 16px;
            }

            .admin-logout {
                display: flex;
                align-items: center;
                gap: 10px;
                min-height: 42px;
                padding: 10px 12px;
                color: #ffd6d6;
                text-decoration: none;
                border: 1px solid rgba(255, 214, 214, 0.18);
                border-radius: 8px;
                background: rgba(255, 255, 255, 0.04);
            }

            .admin-logout:hover {
                color: #fff;
                background: #b84242;
            }

            @media (max-width: 767.98px) {
                .admin-sidebar {
                    min-height: auto;
                }

                .admin-sidebar-inner {
                    position: relative;
                    height: auto;
                    max-height: 70vh;
                }
            }
        </style>
    @endpush
@endonce

@once
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Handle dropdown toggles
                const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
                
                dropdownToggles.forEach(toggle => {
                    toggle.addEventListener('click', function(e) {
                        e.preventDefault();
                        const parent = this.closest('.admin-dropdown');
                        parent.classList.toggle('open');
                    });
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!e.target.closest('.admin-dropdown')) {
                        document.querySelectorAll('.admin-dropdown').forEach(dropdown => {
                            dropdown.classList.remove('open');
                        });
                    }
                });
            });
        </script>
    @endpush
@endonce
