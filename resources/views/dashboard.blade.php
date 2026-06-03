@extends('layouts.app')

@push('styles')
<style>
    .dashboard-card {
        border-radius: 16px;
        padding: 22px;
        background: #fff;
        transition: all 0.3s ease;
        border: 1px solid #eee;
        height: 100%;
        position: relative;
    }

    .dashboard-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.08);
    }

    .dashboard-icon {
        font-size: 24px;
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: rgba(13,110,253,0.1);
        color: #0d6efd;
        margin-bottom: 12px;
    }

    .category-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        font-size: 11px;
        background: #f1f3f5;
        padding: 4px 10px;
        border-radius: 20px;
        color: #555;
    }

    .dashboard-card h6 {
        font-weight: 600;
        margin-bottom: 4px;
    }

    .dashboard-card p {
        font-size: 12px;
        color: #777;
        margin-bottom: 0;
    }

    a.card-link {
        text-decoration: none;
        color: inherit;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="row g-4">

    @permission('app.crm.cc.view')

    <!-- Contact Center -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('launch','cc') }}" class="card-link">
            <div class="dashboard-card">
                <span class="category-badge">CRM & Sales</span>
                <div class="dashboard-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h6>Contact Center solution (iDialer)</h6>
                <p>Customer support solution</p>
            </div>
        </a>
    </div>
    @endpermission

    @permission('app.crm.sales.view')
    <!-- Sales 360 -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('launch','sales-360') }}" class="card-link">
            <div class="dashboard-card">
                <span class="category-badge">CRM & Sales</span>
                <div class="dashboard-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h6>Sales 360</h6>
                <p>Sales tracking system</p>
            </div>
        </a>
    </div>
    @endpermission

    @permission('app.crm.nps.view')

    <!-- NPS -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('launch','nps-csat') }}" class="card-link">
            <div class="dashboard-card">
                <span class="category-badge">CRM & Sales</span>
                <div class="dashboard-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h6>NPS & CSAT</h6>
                <p>Customer feedback system</p>
            </div>
        </a>
    </div>
    @endpermission

    @permission('app.automotive.index')
    <!-- Automotive -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('launch','automotive-appointment-management-system') }}" class="card-link">
            <div class="dashboard-card">
                <span class="category-badge">Automotive</span>
                <div class="dashboard-icon">
                    <i class="fas fa-car"></i>
                </div>
                <h6>Automotive appointment management system</h6>
                <p>Vehicle service management</p>
            </div>
        </a>
    </div>
    @endpermission

    @permission('app.automotive.bike.view')
    <!-- Automotive -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('launch','crm-system') }}" class="card-link">
            <div class="dashboard-card">
                <span class="category-badge">Automotive</span>
                <div class="dashboard-icon">
                    <i class="fas fa-motorcycle"></i>
                </div>
                <h6>Automotive CRM</h6>
                <p>Automotive customer relationship management</p>
            </div>
        </a>
    </div>
    @endpermission

    @permission('app.automotive.vehicle.view')
    <!-- Automotive -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('launch','automobile-service-management-system') }}" class="card-link">
            <div class="dashboard-card">
                <span class="category-badge">Automotive</span>
                <div class="dashboard-icon">
                    <i class="fas fa-car"></i>
                </div>
                <h6>Automobile Service management system</h6>
                <p>Vehicle management system</p>
            </div>
        </a>
    </div>
    @endpermission

    {{-- FMCG --}}

    @permission('app.fmcg.bp.admin.view')
    <!-- FMCG -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('launch','bp-admin') }}" class="card-link">
            <div class="dashboard-card">
                <span class="category-badge">FMCG</span>
                <div class="dashboard-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h6>BP Admin Tracker</h6>
                <p>BP admin management system</p>
            </div>
        </a>
    </div>
    @endpermission

    @permission('app.fmcg.bp.app.view')
    <!-- FMCG -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('launch','bp-app') }}" class="card-link">
            <div class="dashboard-card">
                <span class="category-badge">FMCG</span>
                <div class="dashboard-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h6>BP App Tracker</h6>
                <p>BP app management system</p>
            </div>
        </a>
    </div>
    @endpermission

    @permission('app.fmcg.survey.view')
    <!-- FMCG -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('launch','customer-satisfaction-survey-system') }}" class="card-link">
            <div class="dashboard-card">
                <span class="category-badge">FMCG</span>
                <div class="dashboard-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h6>Customer Satisfaction Survey system</h6>
                <p>Customer feedback system</p>
            </div>
        </a>
    </div>
    @endpermission


    @permission('app.idms.prime.view')
    <!-- Database Management System -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('launch','database-management-system') }}" class="card-link">
            <div class="dashboard-card">
                <span class="category-badge">IDMS</span>
                <div class="dashboard-icon">
                    <i class="fas fa-database"></i>
                </div>
                <h6>Database Management System</h6>
                <p>Data management system</p>
            </div>
        </a>
    </div>
    @endpermission

    @permission('app.idms.manage')

    <!-- IDMS -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('launch','idms2') }}" class="card-link">
            <div class="dashboard-card">
                <span class="category-badge">IDMS</span>
                <div class="dashboard-icon">
                    <i class="fas fa-server"></i>
                </div>
                <h6>IDMS</h6>
                <p>Core database system</p>
            </div>
        </a>
    </div>
    @endpermission

    @permission('app.healthcare.hospital.view')
    <!-- HAMS Eye -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('launch','hams1') }}" class="card-link">
            <div class="dashboard-card">
                <span class="category-badge">Healthcare</span>
                <div class="dashboard-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <h6>HAMS Eye Care</h6>
                <p>Eye hospital system</p>
            </div>
        </a>
    </div>
    @endpermission


    @permission('app.healthcare.manage')

    <!-- HAMS General -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('launch','hams2') }}" class="card-link">
            <div class="dashboard-card">
                <span class="category-badge">Healthcare</span>
                <div class="dashboard-icon">
                    <i class="fas fa-hospital"></i>
                </div>
                <h6>HAMS General</h6>
                <p>General hospital system</p>
            </div>
        </a>
    </div>
    @endpermission

    @permission('app.operation.ticket.view')
    <!-- ticketing-solutioin -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('launch','ticketing-solutioin') }}" class="card-link">
            <div class="dashboard-card">
                <span class="category-badge">Operations</span>
                <div class="dashboard-icon">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <h6>Ticketing Solution</h6>
                <p>Support ticket system</p>
            </div>
        </a>
    </div>
    @endpermission

    @permission('app.operation.stock.view')

    <!-- Inventory & Pos management solution -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('launch','inventory-and-pos-management-solution') }}" class="card-link">
            <div class="dashboard-card">
                <span class="category-badge">Operations</span>
                <div class="dashboard-icon">
                    <i class="fas fa-boxes"></i>
                </div>
                <h6>Inventory & Pos management solution</h6>
                <p>Inventory system</p>
            </div>
        </a>
    </div>
    @endpermission


    @permission('app.agro.index')
    <!-- Agro -->
    <div class="col-md-4 col-lg-3">
        <a href="{{ route('launch','agro') }}" class="card-link">
            <div class="dashboard-card">
                <span class="category-badge">Agriculture</span>
                <div class="dashboard-icon">
                    <i class="fas fa-seedling"></i>
                </div>
                <h6>Agro</h6>
                <p>Agri solution system</p>
            </div>
        </a>
    </div>
    @endpermission

</div>
</div>
@endsection
