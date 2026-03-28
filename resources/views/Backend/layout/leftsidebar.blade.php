          <!-- ========== App Menu Start ========== -->
          <div class="main-nav">
               <!-- Sidebar Logo -->
               <div class="logo-box">
                    <a href="{{ route('dashboard.index') }}" class="logo-dark">
                         <img src="{{ asset('backend_assets/assets/images/logo-sm.png') }}" class="logo-sm" alt="logo sm">
                         <img src="{{ asset('backend_assets/assets/images/logo-dark.png') }}" class="logo-lg" alt="logo dark">
                    </a>

                    <a href="{{ route('dashboard.index') }}" class="logo-light">
                         <img src="{{ asset('backend_assets/assets/images/logo-sm.png') }}" class="logo-sm" alt="logo sm">
                         <img src="{{ asset('backend_assets/assets/images/logo-light.png') }}" class="logo-lg" alt="logo light">
                    </a>
               </div>

               <!-- Menu Toggle Button (sm-hover) -->
               <button type="button" class="button-sm-hover" aria-label="Show Full Sidebar">
                    <i class="ri-menu-2-line fs-24 button-sm-hover-icon"></i>
               </button>

               <div class="scrollbar" data-simplebar>

                    <ul class="navbar-nav" id="navbar-nav">
                         @php($user = auth()->user())

                         <!--dashboard sidebar-->
                          <li class="nav-item">
                              <a class="nav-link" href="{{ route('dashboard.index') }}">
                                   <span class="nav-icon">
                                        <i class="ri-dashboard-2-line"></i>
                                   </span>             
                                   <span class="nav-text">Dashboard</span>
                              </a>
                         </li>

                         @if($user && $user->role === 'agent')
                         <li class="nav-item">
                              <a class="nav-link" href="{{ route('admin.property.create') }}">
                                   <span class="nav-icon">
                                        <i class="ri-add-box-line"></i>
                                   </span>
                                   <span class="nav-text">Add Property</span>
                              </a>
                         </li>
                         <li class="nav-item">
                              <a class="nav-link" href="{{ route('admin.property.index') }}">
                                   <span class="nav-icon">
                                        <i class="ri-community-line"></i>
                                   </span>
                                   <span class="nav-text">Manage Listings</span>
                              </a>
                         </li>
                         <li class="nav-item">
                              <a class="nav-link" href="{{ route('agent.inquiries.index') }}">
                                   <span class="nav-icon">
                                        <i class="ri-mail-open-line"></i>
                                   </span>
                                   <span class="nav-text">Customer Inquiry</span>
                              </a>
                         </li>
                         <li class="nav-item">
                              <a class="nav-link" href="{{ route('agent.viewings.index') }}">
                                   <span class="nav-icon">
                                        <i class="ri-calendar-event-line"></i>
                                   </span>
                                   <span class="nav-text">Schedule Viewing</span>
                              </a>
                         </li>
                         <li class="nav-item">
                              <a class="nav-link" href="{{ route('agent.deals.index') }}">
                                   <span class="nav-icon">
                                        <i class="ri-hand-coin-line"></i>
                                   </span>
                                   <span class="nav-text">Close Deal</span>
                              </a>
                         </li>
                         @else
                         <li class="nav-item">
                              <a class="nav-link" href="{{ route('admin.users.index') }}">
                                   <span class="nav-icon">
                                        <i class="ri-group-line"></i>
                                   </span>             
                                   <span class="nav-text">Manage Users</span>
                              </a>
                         </li>
                         <li class="nav-item">
                              <a class="nav-link" href="{{ route('admin.property.index') }}">
                                   <span class="nav-icon">
                                         <i class="ri-community-line"></i>
                                   </span>
                                   <span class="nav-text">Manage Properties</span>
                              </a>
                         </li>
                         <li class="nav-item">
                              <a class="nav-link" href="{{ route('admin.listings.approvals') }}">
                                   <span class="nav-icon">
                                         <i class="ri-checkbox-circle-line"></i>
                                   </span>
                                   <span class="nav-text">Approve Listings</span>
                              </a>
                         </li>
                         <li class="nav-item">
                              <a class="nav-link" href="{{ route('admin.reports.index') }}">
                                   <span class="nav-icon">
                                        <i class="ri-bar-chart-box-line"></i>
                                   </span>
                                   <span class="nav-text">View Reports</span>
                              </a>
                         </li>

                         @if($user && in_array($user->role, ['admin', 'super-admin']))
                         <li class="nav-item">
                              <a class="nav-link" href="{{ route('admin.agent.index') }}">
                                   <span class="nav-icon">
                                        <i class="ri-user-star-line"></i>
                                   </span>
                                   <span class="nav-text">Agent Accounts</span>
                              </a>
                         </li>
                         @endif
                         @endif
                    </ul>
               </div>
          </div>
          <!-- ========== App Menu End ========== -->
