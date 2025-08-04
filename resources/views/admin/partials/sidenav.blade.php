<div class="sidebar" data-color="orange">
    <div class="logo">
        <a href="" class="simple-text logo-mini">
            BT
        </a>
        <a href="" class="simple-text logo-normal">
            BETS LOADED
        </a>
        <div class="navbar-minimize">
            <button id="minimizeSidebar" class="btn btn-outline-white btn-icon btn-round">
                <i class="now-ui-icons text_align-center visible-on-sidebar-regular"></i>
                <i class="now-ui-icons design_bullet-list-67 visible-on-sidebar-mini"></i>
            </button>
        </div>
    </div>
    <div class="sidebar-wrapper" id="sidebar-wrapper">

        <ul class="nav">
            
        
        <li class="{{ menuActive(routeName: 'admin.dashboard') }}">
                <a href="{{ route('admin.dashboard') }}">
                <i class="fa-solid fa-grid-horizontal"></i>
                <p>Dashboard</p>
                </a>
            </li>


            <li class="{{ menuActive('admin.prediction*', 2) }}">
                <a data-toggle="collapse" href="#prediction">
                <i class="fa-solid fa-diagram-predecessor"></i>
                    <p>
                        Predictions <b class="caret"></b>
                    </p>
                </a>
                <div class="collapse" id="prediction">
                    <ul class="nav">
                        
                        <li class="{{ menuActive('tips.index') }}">
                            <a href="{{ route('tips.index') }}">
                                <span class="sidebar-normal"> manage tips</span>
                            </a>
                        </li>
                        
                        
                        <li class="{{ menuActive('admin.prediction.ffreetips.*') }}">
                            <a href="{{ route('admin.prediction.ffreetips') }}">
                                <span class="sidebar-normal"> new free tips</span>
                            </a>
                        </li>

                        <li class="{{ menuActive('admin.prediction.fviptips.*') }}">
                            <a href="{{ route('admin.prediction.fviptips') }}">
                                <span class="sidebar-normal"> new vip tips</span>
                            </a>
                        </li>

                        <li class="{{ menuActive('admin.prediction.mfreetips.*') }}">
                            <a href="{{ route('admin.prediction.mfreetips') }}">
                                <span class="sidebar-normal"> manage free tips</span>
                            </a>
                        </li>

                        <li class="{{ menuActive('admin.prediction.mviptips.*') }}">
                            <a href="{{ route('admin.prediction.mviptips') }}">
                                <span class="sidebar-normal"> manage vip tips</span>
                            </a>
                        </li>
                       
                        
                    </ul>
                </div>
            </li>

            
            <li class="{{ menuActive('admin.users*') }}">
                <a data-toggle="collapse" href="#users">
                <i class="fa-solid fa-users-rectangle"></i>
                    <p>
                    @lang('Manage Users') <b class="caret"></b>
                    </p> 
                </a>
                <div class="collapse {{ menuActive('admin.users*', '2') }}" id="users">
                    <ul class="nav">
                        <li class="{{ menuActive('admin.users.active') }}">
                            <a href="{{ route('admin.users.active') }}">
                                <span class="sidebar-normal">@lang('Active Users') </span>
                            </a>
                        </li>
                        <li class="{{ menuActive('admin.users.banned') }}">
                            <a href="{{ route('admin.users.banned') }}">
                                <span class="sidebar-normal">@lang('Banned Users') </span>
                            </a>
                        </li>
                        
                

                        <li class="{{ menuActive('admin.users.all') }}">
                            <a href="{{ route('admin.users.all') }}">
                                <span class="sidebar-normal">@lang('All Users')</span>
                            </a>
                        </li>

                        <li class="{{ menuActive('admin.users.notification.all') }}">
                            <a href="{{ route('admin.users.notification.all') }}">
                                <span class="sidebar-normal">@lang('Notification to All') </span>
                                
                            </a>
                        </li>

                    </ul>
                </div>
            </li>


            <li class="{{ menuActive(routeName: 'admin.subplan*') }}">
                <a href="{{ route('admin.subplan.index') }}">
                <i class="fa-solid fa-money-check-dollar-pen"></i>
                    <p>@lang('SUB. PLAN MANAGER')</p>
                </a>
            </li>


            <li class="{{ menuActive('admin.ticket*') }}">
                <a data-toggle="collapse" href="#ticket">
                <i class="fa-solid fa-ticket"></i>
                    <p>@lang('Support Ticket') <b class="caret"></b></p>
                    @if (0 < $pendingTicketCount)
                            <span class="menu-badge pill bg--danger ms-auto">
                                <i class="fa fa-exclamation"></i>
                            </span>
                        @endif
                </a>
                <div class="collapse {{ menuActive('admin.ticket*', 2) }}" id="ticket">
                    <ul class="nav">
                        <li class="{{ menuActive('admin.ticket.pending') }}">
                            <a href="{{ route('admin.ticket.pending') }}">
                                <span class="sidebar-mini-icon">PT</span>
                                <span class="sidebar-normal"> @lang('Pending Ticket') </span>
                                @if ($pendingTicketCount)
                                        <span class="menu-badge pill bg--danger ms-auto">{{ $pendingTicketCount }}</span>
                                    @endif
                            </a>
                        </li>
                        <li class="{{ menuActive('admin.ticket.closed') }}">
                            <a href="{{ route('admin.ticket.closed') }}">
                                <span class="sidebar-mini-icon">CT</span>
                                <span class="sidebar-normal">@lang('Closed Ticket') </span>
                            </a>
                        </li>
                        
                        <li class="{{ menuActive('admin.ticket.answered') }}">
                            <a href="{{ route('admin.ticket.answered') }}">
                                <span class="sidebar-mini-icon">AT</span>
                                <span class="sidebar-normal"> @lang('Answered Ticket') </span>
                            </a>
                        </li>

                        <li class="{{ menuActive('admin.ticket.index') }}">
                            <a href="{{ route('admin.ticket.index') }}">
                                <span class="sidebar-mini-icon">AT</span>
                                <span class="sidebar-normal"> @lang('All Ticket') </span>
                            </a>
                        </li>


                    </ul>
                </div>
            </li>



            <li class="{{ menuActive('admin.gateway*', 2) }}">
                <a data-toggle="collapse" href="#paymentgateway">
                <i class="fa-regular fa-credit-card"></i>
                    <p>
                        Payment Gateways <b class="caret"></b>
                    </p>
                </a>
                <div class="collapse" id="paymentgateway">
                    <ul class="nav">
                        <li class="{{ menuActive('admin.gateway.automatic.*') }}">
                            <a href="{{ route('admin.gateway.automatic.index') }}">
                                <span class="sidebar-mini-icon">AG</span>
                                <span class="sidebar-normal"> Automatic Gateways</span>
                            </a>
                        </li>
                        <li class="{{ menuActive('admin.gateway.manual.*') }}">
                            <a href="{{ route('admin.gateway.manual.index') }}">
                                <span class="sidebar-mini-icon">MG</span>
                                <span class="sidebar-normal"> Manual Gateways </span>
                            </a>
                        </li>
                        
                    </ul>
                </div>
            </li>


            

            <li class="{{ menuActive('admin.setting.notification*') }}">
                <a data-toggle="collapse" href="#notification">
                <i class="fa-solid fa-bells"></i>
                    <p>
                        Notification Settings <b class="caret"></b>
                    </p>
                </a>
                <div class="collapse {{ menuActive('admin.setting.notification*', '2') }}" id="notification">
                    <ul class="nav">
                        <li class="{{ menuActive('admin.setting.notification.global') }}">
                            <a href="{{ route('admin.setting.notification.global') }}">
                                <span class="sidebar-mini-icon">GT</span>
                                <span class="sidebar-normal"> Global Template </span>
                            </a>
                        </li>
                        
                        <li class="{{ menuActive('admin.setting.notification.email') }}">
                            <a href="{{ route('admin.setting.notification.email') }}">
                                <span class="sidebar-mini-icon">ES</span>
                                <span class="sidebar-normal"> Email Settings </span>
                            </a>
                        </li>

                        <li class="{{ menuActive('admin.setting.notification.templates') }}">
                            <a href="{{ route('admin.setting.notification.templates') }}">
                                <span class="sidebar-mini-icon">NT</span>
                                <span class="sidebar-normal">@lang('Notification Templates') </span>
                            </a>
                        </li>


                    </ul>
                </div>
            </li>

            <li class="{{ menuActive('admin.system.setting*') }}">
                <a data-toggle="collapse" href="#settings">
                <i class="fa-solid fa-sliders"></i>
                    <p>
                        System Settings <b class="caret"></b>
                    </p>
                </a>
                <div class="collapse {{ menuActive('admin.system.setting*', '2') }}" id="settings">
                    <ul class="nav">
                        <li class="{{ menuActive('admin.system.setting.index') }}">
                            <a href="{{ route('admin.system.setting.index') }}">
                                <span class="sidebar-mini-icon">GS</span>
                                <span class="sidebar-normal"> General Settings </span>
                            </a>
                        </li>
                        <li class="{{ menuActive('admin.system.setting.configuration') }}">
                            <a href="{{ route('admin.system.setting.configuration') }}">
                                <span class="sidebar-mini-icon">SC</span>
                                <span class="sidebar-normal">System Configuration </span>
                            </a>
                        </li>
                        
                        <li class="{{ menuActive('admin.system.setting.maintenance.mode') }}">
                            <a href="{{ route('admin.system.setting.maintenance.mode') }}">
                                <span class="sidebar-mini-icon">MM</span>
                                <span class="sidebar-normal"> Maintenance Mode </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>



            <li class="{{ menuActive(routeName: 'admin.cron*') }}">
                <a href="{{ route('admin.cron.index') }}">
                <i class="fa-regular fa-user-robot"></i>
                    <p>@lang('Cron Job Setting')</p>
                </a>
            </li>


            <li class="{{ menuActive(routeName: 'admin.indexing*') }}">
                <a href="{{ route('admin.indexing.index') }}">
                <i class="fa-solid fa-square-rss"></i>
                    <p>@lang('SEO Pages')</p>
                </a>
            </li>
            

            <li class="{{ menuActive('admin.ads*', 2) }}">
                <a data-toggle="collapse" href="#ads">
                <i class="fa-regular fa-credit-card"></i>
                    <p>
                        Ads <b class="caret"></b>
                    </p>
                </a>
                <div class="collapse" id="ads">
                    <ul class="nav">
                        <li class="{{ menuActive('admin.ads.new.*') }}">
                            <a href="{{ route('admin.ads.new') }}">
                                <span class="sidebar-normal"> Post Ads</span>
                            </a>
                        </li>
                        <li class="{{ menuActive('admin.ads.manage.*') }}">
                            <a href="{{ route('admin.ads.manage') }}">
                                <span class="sidebar-normal"> Active Ads </span>
                            </a>
                        </li>
                        
                        <li class="{{ menuActive('admin.ads.manage.*') }}">
                            <a href="{{ route('admin.ads.manage') }}">
                                <span class="sidebar-normal"> Inactive Ads </span>
                            </a>
                        </li>
                        
                    </ul>
                </div>
            </li>



        </ul>
    </div>
</div>