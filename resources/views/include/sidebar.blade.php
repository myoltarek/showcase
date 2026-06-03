<nav id="sidebar">
        <div class="sidebar-header">
            <a href="{{ url('/') }}" class="text-decoration-none text-dark d-flex align-items-center justify-content-center fs-5">
                <img src="{{ asset('assets/img/myol-logo.png') }}" alt="Logo">
                {{-- <span class="fw-bold me-1">MY </span> <span class="fw-semibold"> Outsourcing</span> --}}
            </a>
        </div>

        <ul class="list-unstyled components">

            @permission('app.dashboard')
            <li class="{{ Request::is('home') ? 'active' : '' }}">
                <a href="{{ route('home') }}">
                    <i class="fas fa-house me-2"></i> Dashboard
                </a>
            </li>
            @endpermission

            <hr class="mx-3" style="border-color: rgba(255,255,255,0.1);">
            <small class="text-uppercase px-4 mb-2 d-block" style="font-size: 10px; color: #888;">
                Solutions by Category
            </small>

            {{-- CRM --}}
            @permission('app.crm.index')
            <li>
                <a href="#crmMenu" data-bs-toggle="collapse" aria-expanded="false"
                class="dropdown-toggle {{ Request::is(['launch/cc','launch/sales-360','launch/nps-csat']) ? 'collapsed' : '' }}">
                    <i class="fas fa-users-cog me-2"></i> CRM & Sales
                </a>

                <ul class="collapse list-unstyled bg-light {{ Request::is(['launch/cc','launch/sales-360','launch/nps-csat']) ? 'show' : '' }}"
                    id="crmMenu">

                    @permission('app.crm.cc.view')
                    <li class="{{ Request::is('launch/cc') ? 'active' : '' }}">
                        <a href="{{ route('launch','cc') }}" class="ps-5">Contact Center solution (iDialer)</a>
                    </li>
                    @endpermission

                    @permission('app.crm.sales.view')
                    <li class="{{ Request::is('launch/sales-360') ? 'active' : '' }}">
                        <a href="{{ route('launch','sales-360') }}" class="ps-5">Sales 360</a>
                    </li>
                    @endpermission

                    @permission('app.crm.nps.view')
                    <li class="{{ Request::is('launch/nps-csat') ? 'active' : '' }}">
                        <a href="{{ route('launch','nps-csat') }}" class="ps-5">NPS & CSAT</a>
                    </li>
                    @endpermission

                </ul>
            </li>
            @endpermission


            {{-- IDMS --}}
            @permission('app.idms.index')
            <li>
                <a href="#idmsMenu" data-bs-toggle="collapse" aria-expanded="false"
                class="dropdown-toggle {{ Request::is(['launch/database-management-system','launch/idms2']) ? 'collapsed' : '' }}">
                    <i class="fas fa-database me-2"></i> IDMS
                </a>

                <ul class="collapse list-unstyled bg-light {{ Request::is(['launch/database-management-system','launch/idms2']) ? 'show' : '' }}"
                    id="idmsMenu">

                    @permission('app.idms.prime.view')
                    <li class="{{ Request::is('launch/database-management-system') ? 'active' : '' }}">
                        <a href="{{ route('launch','database-management-system') }}" class="ps-5">Database Management System</a>
                    </li>
                    @endpermission

                    @permission('app.idms.manage')
                    <li class="{{ Request::is('launch/idms2') ? 'active' : '' }}">
                        <a href="{{ route('launch','idms2') }}" class="ps-5">IDMS</a>
                    </li>
                    @endpermission

                </ul>
            </li>
            @endpermission


            {{-- Automotive --}}
            @permission('app.automotive.index')
            <li>
                <a href="#autoMenu" data-bs-toggle="collapse" aria-expanded="false"
                class="dropdown-toggle {{ Request::is(['launch/automotive-appointment-management-system','launch/crm-system','launch/automobile-service-management-system']) ? 'collapsed' : '' }}">
                    <i class="fas fa-car me-2"></i> Automotive
                </a>

                <ul class="collapse list-unstyled bg-light {{ Request::is(['launch/automotive-appointment-management-system','launch/crm-system','launch/automobile-service-management-system']) ? 'show' : '' }}"
                    id="autoMenu">

                    @permission('app.automotive.service.view')
                    <li class="{{ Request::is('launch/automotive-appointment-management-system') ? 'active' : '' }}">
                        <a href="{{ route('launch','automotive-appointment-management-system') }}" class="ps-5">
                            Automotive appointment management system
                        </a>
                    </li>
                    @endpermission

                    @permission('app.automotive.bike.view')
                    <li class="{{ Request::is('launch/crm-system') ? 'active' : '' }}">
                        <a href="{{ route('launch','crm-system') }}" class="ps-5">
                            CRM System
                        </a>
                    </li>
                    @endpermission

                    @permission('app.automotive.vehicle.view')
                    <li class="{{ Request::is('launch/automobile-service-management-system') ? 'active' : '' }}">
                        <a href="{{ route('launch','automobile-service-management-system') }}" class="ps-5">
                            Automobile Service management system
                        </a>
                    </li>
                    @endpermission

                </ul>
            </li>
            @endpermission


            {{-- Healthcare --}}
            @permission('app.healthcare.index')
            <li>
                <a href="#healthMenu" data-bs-toggle="collapse" aria-expanded="false"
                class="dropdown-toggle {{ Request::is(['launch/hams1','launch/hams2']) ? 'collapsed' : '' }}">
                    <i class="fas fa-hospital-user me-2"></i> Healthcare
                </a>

                <ul class="collapse list-unstyled bg-light {{ Request::is(['launch/hams1','launch/hams2']) ? 'show' : '' }}"
                    id="healthMenu">

                    @permission('app.healthcare.hospital.view')
                    <li class="{{ Request::is('launch/hams1') ? 'active' : '' }}">
                        <a href="{{ route('launch','hams1') }}" class="ps-5">HAMS - Eye Hospital</a>
                    </li>
                    @endpermission

                    @permission('app.healthcare.manage')
                    <li class="{{ Request::is('launch/hams2') ? 'active' : '' }}">
                        <a href="{{ route('launch','hams2') }}" class="ps-5">HAMS - General Hospital</a>
                    </li>
                    @endpermission

                </ul>
            </li>
            @endpermission


            {{-- E-Commerce --}}
            @permission('app.ecommerce.index')
            <li class="{{ Request::is('launch/motorsheba*') ? 'active' : '' }}">
                <a href="{{ route('launch','motorsheba') }}">
                    <i class="fas fa-shopping-cart me-2"></i> E-Commerce
                </a>
            </li>
            @endpermission


            {{-- FMCG --}}
            @permission('app.fmcg.index')
            <li>
                <a href="#fieldMenu" data-bs-toggle="collapse" aria-expanded="false"
                class="dropdown-toggle {{ Request::is(['launch/bp-admin','launch/bp-app','launch/customer-satisfaction-survey-system']) ? 'collapsed' : '' }}">
                    <i class="fas fa-map-marker-alt me-2"></i> FMCG
                </a>

                <ul class="collapse list-unstyled bg-light {{ Request::is(['launch/bp-admin','launch/bp-app','launch/customer-satisfaction-survey-system']) ? 'show' : '' }}"
                    id="fieldMenu">

                    @permission('app.fmcg.bp.admin.view')
                    <li class="{{ Request::is('launch/bp-admin') ? 'active' : '' }}">
                        <a href="{{ route('launch','bp-admin') }}" class="ps-5">BP Admin Tracker</a>
                    </li>
                    @endpermission

                    @permission('app.fmcg.bp.app.view')
                    <li class="{{ Request::is('launch/bp-app') ? 'active' : '' }}">
                        <a href="{{ route('launch','bp-app') }}" class="ps-5">BP App Tracker</a>
                    </li>
                    @endpermission

                    @permission('app.fmcg.survey.view')
                    <li class="{{ Request::is('launch/customer-satisfaction-survey-system') ? 'active' : '' }}">
                        <a href="{{ route('launch','customer-satisfaction-survey-system') }}" class="ps-5">Customer Satisfaction Survey system</a>
                    </li>
                    @endpermission

                </ul>
            </li>
            @endpermission


            {{-- Operations --}}
            @permission('app.operation.index')
            <li>
                <a href="#opsMenu" data-bs-toggle="collapse" aria-expanded="false"
                class="dropdown-toggle {{ Request::is(['launch/ticketing-solutioin','launch/inventory-and-pos-management-solution']) ? 'collapsed' : '' }}">
                    <i class="fas fa-cogs me-2"></i> Operations
                </a>

                <ul class="collapse list-unstyled bg-light {{ Request::is(['launch/ticketing-solutioin','launch/inventory-and-pos-management-solution']) ? 'show' : '' }}"
                    id="opsMenu">

                    @permission('app.operation.ticket.view')
                    <li class="{{ Request::is('launch/ticketing-solutioin') ? 'active' : '' }}">
                        <a href="{{ route('launch','ticketing-solutioin') }}" class="ps-5">Ticketing Solution</a>
                    </li>
                    @endpermission

                    @permission('app.operation.stock.view')
                    <li class="{{ Request::is('launch/inventory-and-pos-management-solution') ? 'active' : '' }}">
                        <a href="{{ route('launch','inventory-and-pos-management-solution') }}" class="ps-5">Inventory & Pos management solution</a>
                    </li>
                    @endpermission

                </ul>
            </li>
            @endpermission


            {{-- Agriculture --}}
            @permission('app.agro.index')
            <li class="{{ Request::is('launch/agro') ? 'active' : '' }}">
                <a href="{{ route('launch','agro') }}">
                    <i class="fas fa-seedling me-2"></i> Agriculture
                </a>
            </li>
            @endpermission


            <hr class="mx-3" style="border-color: rgba(255,255,255,0.1);">


            {{-- Admin --}}
            @if (Gate::allows(['app.role.index','app.user.index']))
                <li>
                    <a href="#sysMenu" data-bs-toggle="collapse" aria-expanded="false"
                    class="dropdown-toggle {{ Request::is(['role*','user*']) ? 'collapsed' : '' }}">
                        <i class="fas fa-user-shield me-2"></i> Administrator
                    </a>

                    <ul class="collapse list-unstyled bg-light {{ Request::is(['role*','user*']) ? 'show' : '' }}"
                        id="sysMenu">

                        @permission('app.role.index')
                        <li class="{{ Request::is('role*') ? 'active' : '' }}">
                            <a href="{{ route('role.index') }}" class="ps-5">Roles</a>
                        </li>
                        @endpermission

                        @permission('app.user.index')
                        <li class="{{ Request::is('user*') ? 'active' : '' }}">
                            <a href="{{ route('user.index') }}" class="ps-5">Users</a>
                        </li>
                        @endpermission

                    </ul>
                </li>
            @endif

            <li>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </li>

        </ul>
    </nav>
