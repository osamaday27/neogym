        <!-- ========== App Menu ========== -->
        <div class="app-menu navbar-menu">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <!-- Dark Logo-->
                <a href="{{ url('/dashbord') }}" class="logo logo-dark" aria-label="IronDesk">
                    <span class="logo-sm">
                        <img src="{{URL::asset('assets/images/logo-sm.png')}}" alt="IronDesk" height="22" >
                    </span>
                    <span class="logo-lg">
                        <img src="{{URL::asset('assets/images/logo.png')}}" alt="IronDesk"  style="height: 70px;width: 100% !important;">
                    </span>
                </a>
                <!-- Light Logo-->
                <a href="{{ url('/dashbord') }}" class="logo logo-light" aria-label="IronDesk">
                    <span class="logo-sm">
                        <img src="{{URL::asset('assets/images/logo-sm.png')}}" alt="IronDesk" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="{{URL::asset('assets/images/logo.png')}}" alt="IronDesk" height="17" style="height: 70px;width:100% !important;"> 
                    </span>
                </a>
                <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
            </div>

            <div id="scrollbar">
                <div class="container-fluid">

                    <div id="two-column-menu">
                    </div>
                    @php
                        $idTab = request()->query('tab');
                        $onDash = Route::currentRouteName() === 'dashbord.index';
                        $idModules = [
                            ['tab' => 'overview', 'icon' => 'ri-qr-scan-2-line', 'label' => __('gym_trans.overview_tab')],
                            ['tab' => 'members', 'icon' => 'ri-team-line', 'label' => __('gym_trans.members_tab')],
                            ['tab' => 'subscriptions', 'icon' => 'ri-vip-crown-line', 'label' => __('gym_trans.subscriptions_tab')],
                            ['tab' => 'attendance', 'icon' => 'ri-calendar-check-line', 'label' => __('gym_trans.attendance_tab')],
                            ['tab' => 'trainers', 'icon' => 'ri-user-star-line', 'label' => __('gym_trans.trainers_tab')],
                            ['tab' => 'classes', 'icon' => 'ri-calendar-event-line', 'label' => __('gym_trans.classes_tab')],
                            ['tab' => 'sales', 'icon' => 'ri-shopping-bag-3-line', 'label' => __('gym_trans.sales_tab')],
                            ['tab' => 'payments', 'icon' => 'ri-bank-card-line', 'label' => __('gym_trans.payments_tab')],
                            ['tab' => 'expenses', 'icon' => 'ri-wallet-3-line', 'label' => __('gym_trans.expenses_tab')],
                            ['tab' => 'reports', 'icon' => 'ri-bar-chart-2-line', 'label' => __('gym_trans.reports_tab')],
                        ];
                    @endphp
                    <ul class="navbar-nav" id="navbar-nav">
                        <li class="menu-title"><span data-key="t-menu">{{ __('Menu') }}</span></li>
                        @can(\App\Support\GymPermissions::DASHBOARD)
                            <li class="nav-item">
                                <a class="nav-link menu-link font @if ($onDash && ! $idTab) active @endif" href="{{ url('/dashbord') }}">
                                    <i class="ri-dashboard-3-line"></i> <span>{{ trans('main_trans.dashboards') }}</span>
                                </a>
                            </li>

                            <li class="menu-title"><span>{{ __('Modules') }}</span></li>
                            @foreach ($idModules as $module)
                                @can(\App\Support\GymPermissions::TABS[$module['tab']])
                                    <li class="nav-item">
                                        <a class="nav-link menu-link font @if ($onDash && $idTab === $module['tab']) active @endif"
                                           href="{{ url('/dashbord') }}?tab={{ $module['tab'] }}">
                                            <i class="{{ $module['icon'] }}"></i> <span>{{ $module['label'] }}</span>
                                        </a>
                                    </li>
                                @endcan
                            @endforeach
                        @endcan

                        @can(\App\Support\GymPermissions::SETTINGS)
                            <li class="menu-title"><span>{{ trans('main_trans.settings') }}</span></li>
                            <li class="nav-item">
                                <a class="nav-link menu-link font @if (Str::startsWith((string) Route::currentRouteName(), 'settings.')) active @endif" href="{{ url('/settings') }}">
                                    <i class="ri-settings-4-line"></i> <span>{{ trans('main_trans.settings') }}</span>
                                </a>
                            </li>
                        @endcan
                    </ul>
                            </div>
                        </li>
                        
                        <!--reports--> 
                        <li class="menu-title"><i class="ri-more-fill"></i> <span data-key="t-components">{{ trans('main_trans.reports') }}</span></li>
                        <li class="nav-item">
                            <a class="nav-link menu-link font" href="#sidebarreports" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarAuth">
                                <i class="mdi mdi-book-search-outline"></i> <span data-key="t-authentication">{{ trans('main_trans.reports') }}</span>
                            </a>
                            <div class="collapse menu-dropdown" id="sidebarreports">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarSignIn" data-key="t-signin">{{ trans('main_trans.collections_expenses') }}</a>
                                    </li>
                                    <li class="nav-item">
                                        <a  class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarSignUp" data-key="t-signup">{{ trans('main_trans.claims_management') }}</a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <!--settings-->
                        <li class="menu-title"><i class="ri-more-fill"></i> <span data-key="t-components">{{ trans('main_trans.settings') }}</span></li>
                        <li class="nav-item">
                            <a class="nav-link menu-link font @if(Route::currentRouteName()=='settings.create' || Route::currentRouteName()=='settings.index') active @endif"  href="{{ url('/' . $page='settings') }}">
                                <i class="mdi mdi-cog-outline"></i> <span data-key="t-widgets">{{ trans('main_trans.settings') }}</span>
                            </a>
                        </li>
                      
                    </ul>
                </div>
                <!-- Sidebar -->
            </div>

            <div class="sidebar-background"></div>
        </div>
        <!-- Left Sidebar End -->
        <!-- Vertical Overlay-->
        <div class="vertical-overlay"></div>
