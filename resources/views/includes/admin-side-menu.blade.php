<div class="menu-list">
    <nav class="navbar navbar-expand-lg navbar-light">

        <a class="d-xl-none d-lg-none" href="/admin">
            The Deep End Admin
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-toggle="collapse"
            data-target="#navbarNav"
            aria-controls="navbarNav"
            aria-expanded="false"
            aria-label="Toggle admin navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav flex-column">

                <li class="nav-divider">
                    Restaurant
                </li>

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->is('admin') ? 'active' : '' }}"
                        href="/admin"
                    >
                        <i class="fa fa-fw fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                </li>

                {{-- Food Management --}}
                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="#"
                        data-toggle="collapse"
                        data-target="#submenu-food"
                        aria-controls="submenu-food"
                        aria-expanded="{{ request()->is('admin/food-*') ? 'true' : 'false' }}"
                    >
                        <i class="fa fa-fw fa-utensils"></i>
                        Food Management
                    </a>

                    <div
                        id="submenu-food"
                        class="collapse submenu {{ request()->is('admin/food-*') ? 'show' : '' }}"
                    >
                        <ul class="nav flex-column">

                            <li class="nav-item">
                                <a
                                    class="nav-link {{ request()->is('admin/food-categories') ? 'active' : '' }}"
                                    href="/admin/food-categories"
                                >
                                    All Food Categories
                                </a>
                            </li>

                            <li class="nav-item">
                                <a
                                    class="nav-link {{ request()->is('admin/food-categories/create') ? 'active' : '' }}"
                                    href="/admin/food-categories/create"
                                >
                                    Add Food Category
                                </a>
                            </li>

                            <li class="nav-item">
                                <a
                                    class="nav-link {{ request()->is('admin/food-items') ? 'active' : '' }}"
                                    href="/admin/food-items"
                                >
                                    All Food Items
                                </a>
                            </li>

                            <li class="nav-item">
                                <a
                                    class="nav-link {{ request()->is('admin/food-items/create') ? 'active' : '' }}"
                                    href="/admin/food-items/create"
                                >
                                    Add Food Item
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>

                {{-- Members and Reservations --}}
                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="#"
                        data-toggle="collapse"
                        data-target="#submenu-guests"
                        aria-controls="submenu-guests"
                        aria-expanded="{{ request()->is('admin/members*') || request()->is('admin/reservations*') ? 'true' : 'false' }}"
                    >
                        <i class="fa fa-fw fa-users"></i>
                        Guests & Members
                    </a>

                    <div
                        id="submenu-guests"
                        class="collapse submenu {{ request()->is('admin/members*') || request()->is('admin/reservations*') ? 'show' : '' }}"
                    >
                        <ul class="nav flex-column">

                            <li class="nav-item">
                                <a
                                    class="nav-link {{ request()->is('admin/members*') ? 'active' : '' }}"
                                    href="/admin/members"
                                >
                                    Club Members
                                </a>
                            </li>

                            <li class="nav-item">
                                <a
                                    class="nav-link {{ request()->is('admin/reservations*') ? 'active' : '' }}"
                                    href="/admin/reservations"
                                >
                                    Reservations
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>

                {{-- Users --}}
                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="#"
                        data-toggle="collapse"
                        data-target="#submenu-users"
                        aria-controls="submenu-users"
                        aria-expanded="{{ request()->is('admin/users*') ? 'true' : 'false' }}"
                    >
                        <i class="fa fa-fw fa-user-shield"></i>
                        Users
                    </a>

                    <div
                        id="submenu-users"
                        class="collapse submenu {{ request()->is('admin/users*') ? 'show' : '' }}"
                    >
                        <ul class="nav flex-column">

                            <li class="nav-item">
                                <a
                                    class="nav-link {{ request()->is('admin/users') ? 'active' : '' }}"
                                    href="/admin/users"
                                >
                                    All Users
                                </a>
                            </li>

                            <li class="nav-item">
                                <a
                                    class="nav-link {{ request()->is('admin/users/create') ? 'active' : '' }}"
                                    href="/admin/users/create"
                                >
                                    Add User
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>

                {{-- Settings --}}
                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="#"
                        data-toggle="collapse"
                        data-target="#submenu-settings"
                        aria-controls="submenu-settings"
                        aria-expanded="{{ request()->is('admin/settings*') ? 'true' : 'false' }}"
                    >
                        <i class="fa fa-fw fa-cog"></i>
                        Settings
                    </a>

                    <div
                        id="submenu-settings"
                        class="collapse submenu {{ request()->is('admin/settings*') ? 'show' : '' }}"
                    >
                        <ul class="nav flex-column">

                            <li class="nav-item">
                                <a
                                    class="nav-link {{ request()->is('admin/settings/general') ? 'active' : '' }}"
                                    href="/admin/settings/general"
                                >
                                    General Settings
                                </a>
                            </li>

                            <li class="nav-item">
                                <a
                                    class="nav-link {{ request()->is('admin/settings/seo') ? 'active' : '' }}"
                                    href="/admin/settings/seo"
                                >
                                    SEO Settings
                                </a>
                            </li>

                            <li class="nav-item">
                                <a
                                    class="nav-link {{ request()->is('admin/settings/social') ? 'active' : '' }}"
                                    href="/admin/settings/social"
                                >
                                    Social Accounts
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>

            </ul>
        </div>
    </nav>
</div>