@php

$system = \App\Models\SystemSetting::first();

@endphp

<div class="app-sidebar-menu">
    <div class="h-100" data-simplebar>

        <!--- Sidemenu -->
        <div id="sidebar-menu">

            <div class="logo-box">

                <a href="{{ route('dashboard') }}" class="logo logo-light" style="height: 30px;width: 100px">
                    <span class="logo-lg">
                        @if (!empty($system->logo))
                        {{-- <img class="mb-3" width="100px" height="30px" src="{{ asset($system->logo ?? "") }}" alt="logo" /> --}}
                        <img height="40" src="{{ asset($system->logo ?? '') }}" alt="logo" />
                        @else
                        <img src="{{ asset('backend/images/logo-light.png') }}" alt="" height="24">
                        @endif
                    </span>
                </a>
                <a href="{{ route('dashboard') }}" class="logo logo-dark">
                    <span class="logo-lg">
                        @if (!empty($system->logo))
                        {{-- <img class="mb-3" width="100px" height="30px" src="{{ asset($system->logo ?? "") }}" alt="logo" /> --}}
                        <img height="40" src="{{ asset($system->logo ?? '') }}" alt="logo" />
                        @else
                        <img src="{{ asset('backend/images/logo-dark.png') }}" alt="" height="24">
                        @endif
                    </span>
                </a>

            </div>

            <ul id="side-menu">

                <li class="menu-title">Menu</li>

                <li>
                    <a href="{{ route('dashboard') }}">
                        <i data-feather="home"></i>
                        <span> Dashboard </span>
                    </a>
                </li>

                {{-- <li class="menu-title">Users</li>

                <li>
                    <a class="{{ Request::routeIs('user.*') ? 'active open' : ' ' }}" href="#sidebarUser" data-bs-toggle="collapse">
                <i data-feather="users"></i>
                <span> User </span>
                <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebarUser">
                    <ul class="nav-second-level">
                        <li>
                            <a href="{{ route('user.index') }}" class="{{ Request::routeIs('user.index') ? 'active' : ' ' }} tp-link">User List</a>
                        </li>
                    </ul>
                </div>
                </li> --}}



                <li class="menu-title mt-2">Management</li>


                {{-- <li>
                    <a class="{{ Request::routeIs('blog.*') ? 'active open' : '' }}" href="#sidebarBlog" data-bs-toggle="collapse">
                        <i data-feather="music"></i>
                        <span> Songs </span>
                        <span class="menu-arrow"></span>
                    </a>

                    <div class="collapse {{ Request::routeIs('category.*') || Request::routeIs('admin.content.*') ? 'show' : '' }}" id="sidebarBlog">
                        <ul class="nav-second-level">

                           
                            <li>
                                <a href="{{ route('category.index') }}"
                                    class="tp-link {{ Request::routeIs('category.index') ? 'active' : '' }}">Category</a>
                            </li>

                            
                            <li>
                                <a href="{{ route('admin.content.index') }}"
                                    class="tp-link {{ Request::routeIs('admin.content.*') ? 'active' : '' }}">Content</a>
                            </li>

                        </ul>
                    </div>
                </li>

                <li>
                    <a href="{{ route('request.content.index') }}">
                        <i data-feather="send"></i>
                        <span> Content Request </span>
                    </a>
                </li> --}}

                <li>
                    <a href="{{ route('admin.faqs.index')}}">
                        <i data-feather="help-circle"></i>
                        <span> FAQs </span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('user.suggest.message')}}">
                        <i data-feather="message-circle"></i>
                        <span> Contact Messages </span>
                    </a>
                </li>


                <li class="menu-title mt-2">Settings</li>

                <li>
                    <a class="{{ Request::routeIs('settings.*') ? 'active open' : ' ' }}" href="#sidebarSettings"
                        data-bs-toggle="collapse">
                        <i data-feather="settings"></i>
                        <span> Settings </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarSettings">
                        <ul class="nav-second-level">
                            <li>
                                <a href="{{ route('settings.profile') }}"
                                    class="tp-link {{ Request::routeIs('settings.profile') ? 'active' : ' ' }}">Profile
                                    Settings</a>
                            </li>
                            <li>
                                <a href="{{ route('settings.system.index') }}"
                                    class="tp-link {{ Request::routeIs('settings.system.index') ? 'active' : ' ' }}">System
                                    Settings</a>
                            </li>
                            <li>
                                <a href="{{ route('settings.mail') }}"
                                    class="tp-link {{ Request::routeIs('settings.mail') ? 'active' : ' ' }}">Mail
                                    Settings</a>
                            </li>
                            <li>
                                <a href="{{ route('settings.stripe.index') }}"
                                    class="tp-link {{ Request::routeIs('settings.stripe.index') ? 'active' : ' ' }}">Stripe
                                    Settings</a>
                            </li>
                            <li>
                                <a href="{{ route('settings.dynamic-page.index') }}"
                                    class="tp-link {{ Request::routeIs('settings.dynamic-page.*') ? 'active' : ' ' }}">Dynamic
                                    Page Settings</a>
                            </li>
                            <li>
                                <a href="{{ route('settings.custom-script.index') }}"
                                    class="tp-link {{ Request::routeIs('settings.custom-script.*') ? 'active' : ' ' }}">Custom
                                    Script Settings</a>
                            </li>
                        </ul>
                    </div>
                </li>

            </ul>

        </div>
        <!-- End Sidebar -->

        <div class="clearfix"></div>

    </div>
</div>