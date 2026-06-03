@extends('layouts.app')
@push('styles')

@endpush
@section('content')
{{-- <div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    <div class="row">
                        @foreach($projects as $project)
                            <div class="col-md-4">
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $project->name }}</h5>
                                        <p class="card-text">{{ $project->type }}</p>
                                        <a href="{{ route('launch', $project->slug) }}" target="_blank" class="btn btn-primary">Launch</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}
 <!-- HEADER -->
  <header class="section-header">
    <div class="eyebrow">What We Build</div>
    <h1 class="section-title">Our <span>Solutions</span></h1>
    <p class="section-sub">Explore our suite of enterprise-grade software products built for modern business challenges.</p>
    <div class="accent-bar">
      <span class="bar-short"></span>
      <span class="bar-dot"></span>
      <span class="bar-long"></span>
      <span class="bar-dot"></span>
      <span class="bar-short"></span>
    </div>

    <!-- FILTER TABS -->
    {{-- <div class="filter-tabs" role="tablist" aria-label="Filter modules by category">
      <button class="filter-btn active" data-filter="all">All</button>
      <button class="filter-btn" data-filter="crm">CRM</button>
      <button class="filter-btn" data-filter="health">Healthcare</button>
      <button class="filter-btn" data-filter="ecom">E-Commerce</button>
      <button class="filter-btn" data-filter="fmcg">FMCG</button>
      <button class="filter-btn" data-filter="field">Field Force</button>
      <button class="filter-btn" data-filter="ops">Operations</button>
    </div> --}}
  </header>

  <!-- GRID -->
  <div class="row cards-grid justify-content-center" id="cards-grid">

    <!-- 1: Contact Center -->
    <div class="col-lg-3 col-md-6 col-12 card-wrap" style="animation-delay:0.05s" data-category="crm">
      <div class="module-card">
        <div class="card-icon-wrap">
          <div class="card-icon-halo">
            <div class="icon-svg-wrap" style="background:linear-gradient(135deg,rgba(0,212,255,0.15),rgba(0,212,255,0.05))">
              <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/><path d="M7 8h.01M11 8h6M7 12h10"/></svg>
            </div>
          </div>
        </div>
        <div class="card-body-custom">
          <div class="card-badges"><span class="badge-cat badge-crm">CRM</span><span class="badge-cat badge-survey">Survey</span></div>
          <div class="card-title">Database Management System - Smart Multi-Sector Analytics</div>
          <p class="card-desc">Database Management System delivers intelligent, data-driven insights tailored for doctors, psychologists, retailers, and consumers—enabling smarter decisions across sectors.</p>
        </div>
        <div class="card-footer-custom">
          <a href="{{ route('launch','database-management-system') }}" target="_blank" class="btn-launch">
            <span>Launch Demo</span>
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M17 7H7M17 7v10"/></svg>
          </a>
        </div>
      </div>
    </div>

    <!-- 2: iDMS -->
    <div class="col-lg-3 col-md-6 col-12 card-wrap" style="animation-delay:0.10s" data-category="crm">
      <div class="module-card">
        <div class="card-icon-wrap">
          <div class="card-icon-halo">
            <div class="icon-svg-wrap" style="background:linear-gradient(135deg,rgba(99,102,241,0.18),rgba(99,102,241,0.06))">
              <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/><path d="M7 8h.01M11 8h6M7 12h10"/></svg>
            </div>
          </div>
        </div>
        <div class="card-body-custom">
          <div class="card-badges"><span class="badge-cat badge-crm">CRM</span><span class="badge-cat badge-survey">Survey</span></div>
          <div class="card-title">IDMS – Smart Analytics for Brands</div>
          <div class="card-desc">IDMS provides smart, actionable analytics to help brands optimize performance, understand customer behavior, and drive growth.</div>
        </div>
        <div class="card-footer-custom">
          <a href="{{ route('launch','idms2') }}" target="_blank" class="btn-launch">
            <span>Launch Demo</span>
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M17 7H7M17 7v10"/></svg>
          </a>
        </div>
      </div>
    </div>
  </div>


@endsection

@push('scripts')
<script>
  // Filter logic
  const filterBtns = document.querySelectorAll('.filter-btn');
  const cards = document.querySelectorAll('.card-wrap[data-category]');

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const filter = btn.dataset.filter;
      cards.forEach((card, i) => {
        const cats = card.dataset.category || '';
        const match = filter === 'all' || cats.includes(filter);
        if (match) {
          card.classList.remove('hidden');
          card.style.animationDelay = `${i * 0.05}s`;
          card.style.opacity = '0';
          card.style.transform = 'translateY(20px)';
          // Re-trigger animation
          void card.offsetWidth;
          card.style.animation = 'none';
          void card.offsetWidth;
          card.style.animation = `fadeUp 0.5s cubic-bezier(0.22,1,0.36,1) ${i*0.045}s forwards`;
        } else {
          card.classList.add('hidden');
        }
      });
    });
  });
</script>
@endpush
