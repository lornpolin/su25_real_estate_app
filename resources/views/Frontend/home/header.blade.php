<!-- HEADER SECTION START -->
    <header class="ul-header ul-header--home">
        <div class="ul-header-bottom">
            <div class="ul-header-bottom-wrapper">
                <!-- header left -->
                <div class="header-bottom-left">
                    <div class="logo-container">
                        <a href="{{ route('home.index') }}" class="d-inline-block"><img src="{{ asset('assets/img/logo.svg') }}" alt="logo" class="logo"></a>
                    </div>
                </div>

                <!-- header nav -->
                <div class="ul-header-nav-wrapper">
                    <div class="to-go-to-sidebar-in-mobile">
                        <nav class="ul-header-nav">
                            <a href="{{ route('home.index') }}">Home</a>
                            <a href="{{ route('about.index') }}">About</a>
                            <a href="{{ route('properties.index') }}">Properties</a>
                            <a href="{{ route('agent.index') }}">Agents</a>

                            <!-- <div class="has-sub-menu">
                                <a role="button">Agents</a>

                                <div class="ul-header-submenu">
                                    <ul>
                                        <li><a href="team.html">Team</a></li>                                       
                                        <li><a href="how-it-works.html">How it works Page</a></li>
                                    </ul>
                                </div>
                            </div> -->
                            <a href="{{ route('blog.index') }}">Blogs</a>                                             
                            <a href="{{ route('contact.index') }}">Contact</a>
                        </nav>
                    </div>
                </div>

                <!-- actions -->
                <div class="ul-header-actions">
                    <button class="ul-header-search-opener"><i class="flaticon-search"></i></button>
                    
                    @auth
                        @if(Auth::user()->role === 'user')
                            <a href="{{ route('favorites.index') }}" class="add-property-btn d-xxs-none"><i class="flaticon-heart"></i> Favorites</a>
                        @endif
                        @if(in_array(Auth::user()->role, ['admin', 'super-admin', 'agent']))
                            <a href="{{ route('dashboard.index') }}" class="add-property-btn d-xxs-none"><i class="flaticon-home"></i> Dashboard</a>
                        @endif
                        <form action="{{ route('customer.logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" style="background: none; border: 1px solid #ddd; border-radius: 8px; padding: 6px 14px; font-size: 16px; color: #ffffffff; cursor: pointer; transition: 0.3s;">Logout</button>
                        </form>
                    @else
                     
                        <a href="{{ route('customer.register') }}" class="add-property-btn d-xxs-none">
                            <i class="flaticon-user"></i> Register
                        </a>
                    @endauth
                   
                </div>
                <!-- sidebar opener -->
                <div class="d-none">
                    <button class="ul-header-sidebar-opener"><i class="flaticon-menu-button"></i></button>
                </div>
            </div>
        </div>
    </header>
<!-- HEADER SECTION END -->
