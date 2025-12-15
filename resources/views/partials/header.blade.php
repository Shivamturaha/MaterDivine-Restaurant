<!-- header section starts -->
<header class="header_section" @if(!request()->routeIs('home')) style="background-color: #222831;" @endif>
  <div class="container">
    <nav class="navbar navbar-expand-lg custom_nav-container">
      <a class="navbar-brand" href="{{ route('home') }}">
        <span>Feane</span>
      </a>

      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class=""></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('home') }}">Home <span class="sr-only">(current)</span></a>
          </li>
          <li class="nav-item {{ request()->routeIs('menu') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('menu') }}">Menu</a>
          </li>
          <li class="nav-item {{ request()->routeIs('about') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('about') }}">About</a>
          </li>
          <li class="nav-item {{ request()->routeIs('book') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('book') }}">Book Table</a>
          </li>
        </ul>
        <div class="user_option">
          <div class="dropdown d-inline-block">
            <a href="#" class="user_link dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="fa fa-user" aria-hidden="true"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right user_dropdown" style="background: linear-gradient(135deg, #1a1a2e 0%, #222831 100%); min-width: 240px; border: 1px solid rgba(255,190,51,0.2); border-radius: 15px; padding: 0; overflow: hidden; box-shadow: 0 15px 40px rgba(0,0,0,0.4);">
              @auth
                <!-- User Header -->
                <div style="background: linear-gradient(135deg, #ffbe33, #ff9500); padding: 20px; text-align: center;">
                  <div style="width: 50px; height: 50px; background: #222; border-radius: 50%; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa fa-user" style="font-size: 20px; color: #ffbe33;"></i>
                  </div>
                  <h6 style="color: #222; margin: 0; font-weight: 700;">{{ Auth::user()->name }}</h6>
                  <small style="color: #333; font-size: 12px;">{{ Auth::user()->email }}</small>
                </div>
                
                <!-- Menu Items -->
                <div style="padding: 10px 0;">
                  <a href="{{ route('profile.index') }}" style="display: flex; align-items: center; padding: 12px 20px; color: #fff; text-decoration: none; transition: all 0.3s;">
                    <span style="width: 35px; height: 35px; background: rgba(255,190,51,0.15); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                      <i class="fa fa-user-circle" style="color: #ffbe33;"></i>
                    </span>
                    <span>My Profile</span>
                  </a>
                  
                  @if(Auth::user()->role === 'admin')
                  <a href="{{ route('admin.dashboard') }}" style="display: flex; align-items: center; padding: 12px 20px; color: #fff; text-decoration: none; transition: all 0.3s;">
                    <span style="width: 35px; height: 35px; background: rgba(255,190,51,0.15); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                      <i class="fa fa-cog" style="color: #ffbe33;"></i>
                    </span>
                    <span>Admin Panel</span>
                  </a>
                  @endif
                </div>
                
                <!-- Logout -->
                <div style="padding: 10px 15px 15px; border-top: 1px solid rgba(255,255,255,0.1);">
                  <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" style="width: 100%; background: transparent; border: 2px solid #dc3545; color: #dc3545; border-radius: 10px; padding: 10px; font-weight: 600; cursor: pointer; transition: all 0.3s;">
                      <i class="fa fa-sign-out mr-2"></i>Logout
                    </button>
                  </form>
                </div>
              @else
                <!-- Guest Header -->
                <div style="background: linear-gradient(135deg, #ffbe33, #ff9500); padding: 20px; text-align: center;">
                  <div style="width: 50px; height: 50px; background: #222; border-radius: 50%; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa fa-user" style="font-size: 20px; color: #ffbe33;"></i>
                  </div>
                  <h6 style="color: #222; margin: 0; font-weight: 700;">Welcome!</h6>
                  <small style="color: #333; font-size: 12px;">Sign in to continue</small>
                </div>
                
                <!-- Auth Buttons -->
                <div style="padding: 15px;">
                  <a href="{{ route('login') }}" class="dropdown-login-btn" style="display: block; background: linear-gradient(135deg, #ffbe33, #ff9500); color: #222 !important; text-align: center; padding: 12px; border-radius: 10px; font-weight: 700; text-decoration: none; margin-bottom: 10px;">
                    <i class="fa fa-sign-in mr-2"></i>Login
                  </a>
                  <a href="{{ route('register') }}" style="display: block; background: transparent; border: 2px solid #ffbe33; color: #ffbe33; text-align: center; padding: 10px; border-radius: 10px; font-weight: 600; text-decoration: none;">
                    <i class="fa fa-user-plus mr-2"></i>Create Account
                  </a>
                </div>
              @endauth
            </div>
          </div>
          <a class="cart_link" href="#" data-toggle="modal" data-target="#cartModal" onclick="loadCart()" style="position: relative;">
            <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 456.029 456.029" style="enable-background:new 0 0 456.029 456.029;" xml:space="preserve">
              <g>
                <g>
                  <path d="M345.6,338.862c-29.184,0-53.248,23.552-53.248,53.248c0,29.184,23.552,53.248,53.248,53.248
               c29.184,0,53.248-23.552,53.248-53.248C398.336,362.926,374.784,338.862,345.6,338.862z" />
                </g>
              </g>
              <g>
                <g>
                  <path d="M439.296,84.91c-1.024,0-2.56-0.512-4.096-0.512H112.64l-5.12-34.304C104.448,27.566,84.992,10.67,61.952,10.67H20.48
               C9.216,10.67,0,19.886,0,31.15c0,11.264,9.216,20.48,20.48,20.48h41.472c2.56,0,4.608,2.048,5.12,4.608l31.744,216.064
               c4.096,27.136,27.648,47.616,55.296,47.616h212.992c26.624,0,49.664-18.944,55.296-45.056l33.28-166.4
               C457.728,97.71,450.56,86.958,439.296,84.91z" />
                </g>
              </g>
              <g>
                <g>
                  <path d="M215.04,389.55c-1.024-28.16-24.576-50.688-52.736-50.688c-29.696,1.536-52.224,26.112-51.2,55.296
               c1.024,28.16,24.064,50.688,52.224,50.688h1.024C193.536,443.31,216.576,418.734,215.04,389.55z" />
                </g>
              </g>
            </svg>
            <span id="headerCartCount" class="cart-badge" style="position: absolute; top: -8px; right: -8px; background: #ffbe33; color: #222; font-size: 11px; font-weight: 700; width: 18px; height: 18px; border-radius: 50%; display: none; align-items: center; justify-content: center;">0</span>
          </a>
          <button class="btn my-2 my-sm-0 nav_search-btn" type="button" data-toggle="modal" data-target="#searchModal">
            <i class="fa fa-search" aria-hidden="true"></i>
          </button>
          <a href="javascript:void(0)" class="order_online" onclick="handleOrderNow()">Order Online</a>
        </div>
      </div>
    </nav>
  </div>
</header>
<!-- end header section -->
