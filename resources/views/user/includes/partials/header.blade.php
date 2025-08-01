<div class="main-header">
    <div class="">
        <img width="120px" src="/img/logo.png" alt="">
    </div>

    <div class="menu-toggle">
        <div></div>
        <div></div>
        <div></div>
    </div>

    <div class="d-flex align-items-center">
        <!-- Mega menu -->
        <a href="/" class="btn text-muted mr-3">Beranda</a>
        <a onclick="loadMenu('/user')" class="btn text-muted mr-3">Dashboard</a>
        {{-- @include('user.includes.partials.megaMenu') --}}
        <!-- / Mega menu -->
        {{-- <div class="search-bar">
            <input type="text" placeholder="Search">
            <i class="search-icon text-muted i-Magnifi-Glass1"></i>
        </div> --}}
    </div>

    <div style="margin: auto"></div>

    <div class="header-part-right">
        <!-- Full screen toggle -->


        <!-- Notificaiton -->
        {{-- <div class="dropdown">
            <div class="badge-top-container" role="button" id="dropdownNotification" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <span class="badge badge-success">1</span>
                <i class="i-Bell text-muted header-icon"></i>
            </div>
            <!-- Notification dropdown -->
            <div class="dropdown-menu dropdown-menu-right notification-dropdown rtl-ps-none"
                aria-labelledby="dropdownNotification" data-perfect-scrollbar data-suppress-scroll-x="true">

                <div class="dropdown-item d-flex">
                    <div class="notification-icon">
                        <i class="i-Receipt-3 text-success mr-1"></i>
                    </div>
                    <div class="notification-details flex-grow-1">
                        <p class="m-0 d-flex align-items-center">
                            <span>Pesan baru ditemukan</span>
                            <span class="badge badge-pill badge-success ml-1 mr-1">new</span>
                            <span class="flex-grow-1"></span>
                            <span class="text-small text-muted ml-auto">1 hours ago</span>
                        </p>
                        <p class="text-small text-muted m-0">Penggunaan telah berhasil dilakukan</p>
                    </div>
                </div>
            </div>
        </div> --}}
        <!-- Notificaiton End -->
        <!-- User avatar dropdown -->
        <div class="dropdown">
            <div class="user col align-self-end">
                <ul class="navbar-nav ml-auto">
                    @guest
                        <li class="nav-item">
                            <x-utils.link :href="route('user.auth.login')" :active="activeClass(Route::is('frontend.auth.login'))" :text="__('Login')" class="nav-link" />
                        </li>

                        @if (config('boilerplate.access.user.registration'))
                            <li class="nav-item">
                                <x-utils.link :href="route('user.auth.register')" :active="activeClass(Route::is('frontend.auth.register'))" :text="__('Register')" class="nav-link" />
                            </li>
                        @endif
                    @else
                        <li class="nav-item dropdown">
                            <x-utils.link href="#" id="navbarDropdown" class="nav-link dropdown-toggle" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                <x-slot name="text">
                                    <img class="rounded-circle" style="max-height: 30px"
                                        src="/img/avatars/{{ Session::get('avatars') ?? 'no-avatar.png' }}"
                                        alt="" />
                                    <span class="caret">{{ Auth::user()->name }}</span>
                                </x-slot>
                            </x-utils.link>

                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                {{-- @if ($logged_in_user->isAdmin())
                                    <x-utils.link :href="route('admin.dashboard')" :text="__('Administration')" class="dropdown-item" />
                                @endif

                                @if ($logged_in_user->isUser())
                                    <x-utils.link :href="route('user.user.dashboard')" :active="activeClass(Route::is('frontend.user.dashboard'))" :text="__('Dashboard')"
                                        class="dropdown-item" />
                                @endif --}}

                                {{-- <x-utils.link :href="route('user.user.account')" :active="activeClass(Route::is('frontend.user.account'))" :text="__('My Account')"
                                    class="dropdown-item" /> --}}

                                <x-utils.link :text="__('Logout')" class="dropdown-item" href="/user/logout">
                                    <i class="fa fa-logout"></i> Logout</a>
                                </x-utils.link>
                            </div>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </div>

</div>
