@extends('layouts.app')

@section('title', 'Dashboard Analytics - UTHM MerchHub')

@section('content')
{{-- Bootstrap Icons (remove this line if your layout already loads them) --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
  .da-card { border: 1px solid #e5e7eb; border-radius: 18px; background: #fff; padding: 1.25rem 1.5rem; height: 100%; }
  .da-stat .label { font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; color: #6b7280; }
  .da-stat .value { font-size: 1.9rem; font-weight: 700; line-height: 1.25; }
  .da-stat .icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
  .da-stat .icon.green  { background: #e3f6ea; color: #15803d; }
  .da-stat .icon.blue   { background: #e0ecff; color: #1e40af; }
  .da-stat .icon.amber  { background: #fff3cd; color: #8a6100; }
  .da-stat .icon.red    { background: #fde8e8; color: #b42318; }
  .da-title { font-weight: 600; margin-bottom: 1rem; }
  .da-bar { height: 8px; border-radius: 999px; background: #e5e7eb; overflow: hidden; }
  .da-bar > div { height: 100%; border-radius: 999px; }
  .da-bar .ok  { background: #22c55e; }
  .da-bar .low { background: #ef4444; }
  .da-row { display: flex; align-items: center; gap: .75rem; padding: .6rem 0; border-bottom: 1px solid #f1f3f5; }
  .da-row:last-child { border-bottom: 0; }
  .da-row .name { flex: 1; min-width: 0; }
  .da-row .name small { color: #6b7280; }
  .da-row .barcol { width: 110px; }
  .da-row .left { width: 70px; text-align: right; font-weight: 600; color: #b42318; }
  .da-rank { width: 26px; height: 26px; border-radius: 50%; background: #eef2ff; color: #3b4cca; font-size: .78rem; font-weight: 600; display: flex; align-items: center; justify-content: center; }
  .da-wrap { max-width: 1120px; }
  .da-eyebrow { letter-spacing: .06em; }
</style>

<div class="container py-5 px-4 da-wrap">

  {{-- Header --}}
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
      <div class="text-uppercase text-muted da-eyebrow">Admin</div>
      <h2 class="fw-bold mb-0">Dashboard analytics</h2>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i> Dashboard
    </a>
  </div>

  {{-- Stat cards --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
      <div class="da-card da-stat d-flex justify-content-between align-items-start">
        <div>
          <div class="label">Total sales</div>
          <div class="value">RM {{ number_format($totalSales, 2) }}</div>
        </div>
        <div class="icon green"><i class="bi bi-cash-stack"></i></div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="da-card da-stat d-flex justify-content-between align-items-start">
        <div>
          <div class="label">Total orders</div>
          <div class="value">{{ $totalOrders }}</div>
        </div>
        <div class="icon blue"><i class="bi bi-receipt"></i></div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="da-card da-stat d-flex justify-content-between align-items-start">
        <div>
          <div class="label">Pending orders</div>
          <div class="value">{{ $pendingOrders }}</div>
        </div>
        <div class="icon amber"><i class="bi bi-hourglass-split"></i></div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="da-card da-stat d-flex justify-content-between align-items-start">
        <div>
          <div class="label">Low stock sizes</div>
          <div class="value {{ $lowStockCount ? 'text-danger' : '' }}">{{ $lowStockCount }}</div>
        </div>
        <div class="icon red"><i class="bi bi-exclamation-triangle"></i></div>
      </div>
    </div>
  </div>

  {{-- Charts --}}
  <div class="row g-3 mb-4">
    <div class="col-lg-8">
      <div class="da-card">
        <div class="da-title">Sales, last 14 days (RM)</div>
        <canvas id="salesChart" height="110"
                data-labels="{{ json_encode($salesLabels) }}"
                data-values="{{ json_encode($salesData) }}"></canvas>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="da-card">
        <div class="da-title">Orders by status</div>
        @if ($statusCounts->sum() > 0)
          <canvas id="statusChart"
                  data-labels="{{ json_encode($statusCounts->keys()->map(fn ($s) => ucfirst($s))->values()) }}"
                  data-values="{{ json_encode($statusCounts->values()) }}"></canvas>
        @else
          <div class="text-muted">No orders yet.</div>
        @endif
      </div>
    </div>
  </div>

  {{-- Low stock + top products --}}
  <div class="row g-3">
    <div class="col-lg-6">
      <div class="da-card">
        <div class="da-title">Low-stock alerts</div>
        @forelse ($lowStock as $row)
          @php $w = max($row->stock * 5, $row->stock > 0 ? 4 : 0); @endphp
          <div class="da-row">
            <div class="name">
              <div class="fw-semibold">{{ $row->product->name ?? 'Deleted product' }}</div>
              <small>Size: {{ $row->size }}</small>
            </div>
            <div class="barcol">
              <div class="da-bar"><div class="low" @style(["width: {$w}%"])></div></div>
            </div>
            <div class="left">{{ $row->stock == 0 ? 'Out' : $row->stock . ' left' }}</div>
          </div>
        @empty
          <div class="text-muted">All products are well stocked.</div>
        @endforelse
      </div>
    </div>

    <div class="col-lg-6">
      <div class="da-card">
        <div class="da-title">Top selling products</div>
        @forelse ($topProducts as $i => $p)
          <div class="da-row">
            <div class="da-rank">{{ $i + 1 }}</div>
            <div class="name fw-semibold">{{ $p->name }}</div>
            <div class="text-muted">{{ $p->qty }} sold</div>
          </div>
        @empty
          <div class="text-muted">No sales yet.</div>
        @endforelse
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const salesEl = document.getElementById('salesChart');
  new Chart(salesEl, {
    type: 'line',
    data: {
      labels: JSON.parse(salesEl.dataset.labels),
      datasets: [{
        label: 'Sales (RM)',
        data: JSON.parse(salesEl.dataset.values),
        borderColor: '#3b82f6',
        backgroundColor: 'rgba(59,130,246,.12)',
        fill: true,
        tension: 0.35,
        pointRadius: 3,
      }]
    },
    options: {
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true } }
    }
  });

  const statusEl = document.getElementById('statusChart');
  if (statusEl) {
    new Chart(statusEl, {
      type: 'doughnut',
      data: {
        labels: JSON.parse(statusEl.dataset.labels),
        datasets: [{
          data: JSON.parse(statusEl.dataset.values),
          backgroundColor: ['#f59e0b', '#3b82f6', '#8b5cf6', '#22c55e', '#ef4444', '#6b7280'],
        }]
      },
      options: { plugins: { legend: { position: 'bottom' } }, cutout: '62%' }
    });
  }
</script>
@endsection