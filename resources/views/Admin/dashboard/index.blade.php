@extends('layouts.app')

@section('title', 'Dashboard Analytics - UTHM MerchHub')

@section('content')
{{-- Bootstrap Icons (remove this line if your layout already loads them) --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
  @keyframes daFade { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }

  .da-wrap { max-width: 1120px; }
  .da-eyebrow { letter-spacing: .06em; }
  .da-card { border: 1px solid #e5e7eb; border-radius: 18px; background: #fff; padding: 1.25rem 1.5rem; height: 100%; animation: daFade .4s ease both; }
  .da-title { font-weight: 600; margin-bottom: 1rem; }

  /* date range bar */
  .da-toolbar { height: auto; padding: .85rem 1rem; }
  .da-pills { display: flex; flex-wrap: wrap; gap: .4rem; }
  .da-pill { padding: .4rem .9rem; border-radius: 999px; border: 1px solid #e5e7eb; color: #374151; text-decoration: none; font-size: .88rem; transition: all .15s; }
  .da-pill:hover { background: #f3f4f6; color: #111827; }
  .da-pill.active { background: #111827; border-color: #111827; color: #fff; }

  /* segmented toggles */
  .da-seg { display: inline-flex; background: #f3f4f6; border-radius: 10px; padding: 3px; }
  .da-seg button { border: 0; background: transparent; padding: .3rem .8rem; border-radius: 8px; font-size: .82rem; color: #6b7280; transition: all .15s; }
  .da-seg button.active { background: #fff; color: #111827; box-shadow: 0 1px 3px rgba(0,0,0,.12); }

  /* stat cards */
  .da-stat { transition: transform .15s, box-shadow .15s; }
  .da-stat:hover { transform: translateY(-3px); box-shadow: 0 8px 22px rgba(33,37,41,.08); }
  .da-stat .label { font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; color: #6b7280; }
  .da-stat .value { font-size: 1.8rem; font-weight: 700; line-height: 1.3; }
  .da-stat .icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; }
  .da-stat .icon.green { background: #e3f6ea; color: #15803d; }
  .da-stat .icon.blue  { background: #e0ecff; color: #1e40af; }
  .da-stat .icon.violet{ background: #ede9fe; color: #6d28d9; }
  .da-stat .icon.amber { background: #fff3cd; color: #8a6100; }
  .da-delta { display: inline-block; padding: .1rem .5rem; border-radius: 999px; font-size: .75rem; font-weight: 600; }
  .da-delta.up   { background: #e3f6ea; color: #15803d; }
  .da-delta.down { background: #fde8e8; color: #b42318; }

  /* bars and rows */
  .da-bar { height: 8px; border-radius: 999px; background: #e5e7eb; overflow: hidden; }
  .da-bar > div { height: 100%; border-radius: 999px; transition: width .6s ease; }
  .da-bar .low  { background: #ef4444; }
  .da-bar .blue { background: #3b82f6; }
  .da-row { display: flex; align-items: center; gap: .75rem; padding: .65rem .5rem; margin: 0 -.5rem; border-radius: 10px; border-bottom: 1px solid #f1f3f5; color: inherit; text-decoration: none; transition: background .15s; }
  a.da-row:hover { background: #f8fafc; color: inherit; }
  .da-row:last-child { border-bottom: 0; }
  .da-row .name { flex: 1; min-width: 0; }
  .da-row .name small { color: #6b7280; }
  .da-row .barcol { width: 110px; }
  .da-row .left { width: 70px; text-align: right; font-weight: 600; color: #b42318; }
  .da-rank { width: 26px; height: 26px; border-radius: 50%; background: #eef2ff; color: #3b4cca; font-size: .78rem; font-weight: 600; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
  .da-status { display: inline-block; padding: .2rem .65rem; border-radius: 999px; font-size: .75rem; font-weight: 600; text-transform: capitalize; }
  .da-status.amber  { background: #fff3cd; color: #8a6100; }
  .da-status.blue   { background: #e0ecff; color: #1e40af; }
  .da-status.violet { background: #ede9fe; color: #6d28d9; }
  .da-status.green  { background: #e3f6ea; color: #15803d; }
  .da-status.grey   { background: #f3f4f6; color: #4b5563; }
</style>

@php
  $presets = ['7' => '7 days', '14' => '14 days', '30' => '30 days', '90' => '90 days', 'month' => 'This month'];
  $topMax  = $topProducts->max('qty') ?: 1;
@endphp

<div class="container py-5 px-4 da-wrap">

  {{-- Header --}}
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
      <div class="text-uppercase text-muted da-eyebrow">Admin</div>
      <h2 class="fw-bold mb-1">Dashboard analytics</h2>
      <div class="text-muted">{{ $from->format('d M Y') }} – {{ $to->format('d M Y') }}</div>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i> Dashboard
    </a>
  </div>

  {{-- Date range bar --}}
  <div class="da-card da-toolbar d-flex flex-wrap align-items-center gap-3 mb-4">
    <div class="da-pills">
      @foreach ($presets as $key => $label)
        <a href="{{ route('admin.dashboard.index', ['range' => $key]) }}"
           class="da-pill {{ $range === (string) $key ? 'active' : '' }}">{{ $label }}</a>
      @endforeach
    </div>

    <form method="GET" action="{{ route('admin.dashboard.index') }}" class="d-flex flex-wrap align-items-center gap-2 ms-auto">
      <input type="date" name="from" class="form-control form-control-sm" value="{{ $from->toDateString() }}" max="{{ now()->toDateString() }}" required>
      <span class="text-muted small">to</span>
      <input type="date" name="to" class="form-control form-control-sm" value="{{ $to->toDateString() }}" max="{{ now()->toDateString() }}" required>
      <button type="submit" class="btn btn-dark btn-sm px-3">Apply</button>
    </form>
  </div>

  {{-- Stat cards --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
      <div class="da-card da-stat">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="label">Total sales</div>
            <div class="value" data-count="{{ $cur['sales'] }}" data-decimals="2" data-prefix="RM ">RM {{ number_format($cur['sales'], 2) }}</div>
          </div>
          <div class="icon green"><i class="bi bi-cash-stack"></i></div>
        </div>
        <div class="mt-2">
          @if ($deltas['sales'] !== null)
            <span class="da-delta {{ $deltas['sales'] >= 0 ? 'up' : 'down' }}">
              <i class="bi {{ $deltas['sales'] >= 0 ? 'bi-arrow-up-right' : 'bi-arrow-down-right' }}"></i> {{ abs($deltas['sales']) }}%
            </span>
            <span class="text-muted small">vs previous</span>
          @else
            <span class="text-muted small">No previous data</span>
          @endif
        </div>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="da-card da-stat">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="label">Orders</div>
            <div class="value" data-count="{{ $cur['orders'] }}" data-decimals="0">{{ $cur['orders'] }}</div>
          </div>
          <div class="icon blue"><i class="bi bi-receipt"></i></div>
        </div>
        <div class="mt-2">
          @if ($deltas['orders'] !== null)
            <span class="da-delta {{ $deltas['orders'] >= 0 ? 'up' : 'down' }}">
              <i class="bi {{ $deltas['orders'] >= 0 ? 'bi-arrow-up-right' : 'bi-arrow-down-right' }}"></i> {{ abs($deltas['orders']) }}%
            </span>
            <span class="text-muted small">vs previous</span>
          @else
            <span class="text-muted small">No previous data</span>
          @endif
        </div>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="da-card da-stat">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="label">Avg order value</div>
            <div class="value" data-count="{{ $cur['avg'] }}" data-decimals="2" data-prefix="RM ">RM {{ number_format($cur['avg'], 2) }}</div>
          </div>
          <div class="icon violet"><i class="bi bi-graph-up-arrow"></i></div>
        </div>
        <div class="mt-2">
          @if ($deltas['avg'] !== null)
            <span class="da-delta {{ $deltas['avg'] >= 0 ? 'up' : 'down' }}">
              <i class="bi {{ $deltas['avg'] >= 0 ? 'bi-arrow-up-right' : 'bi-arrow-down-right' }}"></i> {{ abs($deltas['avg']) }}%
            </span>
            <span class="text-muted small">vs previous</span>
          @else
            <span class="text-muted small">No previous data</span>
          @endif
        </div>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="da-card da-stat">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="label">Pending orders</div>
            <div class="value" data-count="{{ $cur['pending'] }}" data-decimals="0">{{ $cur['pending'] }}</div>
          </div>
          <div class="icon amber"><i class="bi bi-hourglass-split"></i></div>
        </div>
        <div class="mt-2">
          <a href="{{ route('admin.orders.index') }}" class="small text-decoration-none">Manage orders <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>
    </div>
  </div>

  {{-- Trend chart + status doughnut --}}
  <div class="row g-3 mb-4">
    <div class="col-lg-8">
      <div class="da-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div class="da-title mb-0">Performance</div>
          <div class="d-flex flex-wrap gap-2">
            <div class="da-seg" id="metricSeg">
              <button type="button" class="active" data-metric="sales">Sales (RM)</button>
              <button type="button" data-metric="orders">Orders</button>
            </div>
            <div class="da-seg" id="typeSeg">
              <button type="button" class="active" data-type="line">Line</button>
              <button type="button" data-type="bar">Bar</button>
            </div>
          </div>
        </div>
        <canvas id="trendChart" height="115"
                data-labels="{{ json_encode($salesLabels) }}"
                data-sales="{{ json_encode($salesData) }}"
                data-orders="{{ json_encode($orderData) }}"></canvas>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="da-card">
        <div class="da-title">Orders by status</div>
        @if ($statusCounts->sum() > 0)
          <canvas id="statusChart"
                  data-labels="{{ json_encode($statusCounts->keys()->map(fn ($s) => ucfirst($s))->values()) }}"
                  data-values="{{ json_encode($statusCounts->values()) }}"></canvas>
          <div class="text-muted small mt-2 text-center">Click a status in the legend to hide it.</div>
        @else
          <div class="text-muted">No orders in this period.</div>
        @endif
      </div>
    </div>
  </div>

  {{-- Low stock + top products --}}
  <div class="row g-3 mb-4">
    <div class="col-lg-6">
      <div class="da-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="da-title mb-0">
            Low-stock alerts
            @if ($lowStockCount)
              <span class="da-delta down ms-1">{{ $lowStockCount }}</span>
            @endif
          </div>
          <a href="{{ route('admin.products.index', ['stock' => 'low']) }}" class="small text-decoration-none">View all <i class="bi bi-arrow-right"></i></a>
        </div>
        @forelse ($lowStock as $row)
          @php $w = max($row->stock * 5, $row->stock > 0 ? 4 : 0); @endphp
          <a class="da-row" href="{{ route('admin.products.index', ['q' => $row->product->name ?? '']) }}">
            <div class="name">
              <div class="fw-semibold">{{ $row->product->name ?? 'Deleted product' }}</div>
              <small>Size: {{ $row->size }}</small>
            </div>
            <div class="barcol">
              <div class="da-bar"><div class="low" @style(["width: {$w}%"])></div></div>
            </div>
            <div class="left">{{ $row->stock == 0 ? 'Out' : $row->stock . ' left' }}</div>
          </a>
        @empty
          <div class="text-muted">All products are well stocked.</div>
        @endforelse
      </div>
    </div>

    <div class="col-lg-6">
      <div class="da-card">
        <div class="da-title">Top selling products</div>
        @forelse ($topProducts as $i => $p)
          @php $w = max(round($p->qty / $topMax * 100), 6); @endphp
          <a class="da-row" href="{{ route('admin.products.index', ['q' => $p->name]) }}">
            <div class="da-rank">{{ $i + 1 }}</div>
            <div class="name fw-semibold">{{ $p->name }}</div>
            <div class="barcol">
              <div class="da-bar"><div class="blue" @style(["width: {$w}%"])></div></div>
            </div>
            <div class="text-muted text-end" style="min-width: 64px;">{{ $p->qty }} sold</div>
          </a>
        @empty
          <div class="text-muted">No sales in this period.</div>
        @endforelse
      </div>
    </div>
  </div>

  {{-- Recent orders --}}
  <div class="da-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div class="da-title mb-0">Recent orders</div>
      <a href="{{ route('admin.orders.index') }}" class="small text-decoration-none">View all <i class="bi bi-arrow-right"></i></a>
    </div>
    @forelse ($recent as $o)
      @php
        $cls = ['pending' => 'amber', 'paid' => 'blue', 'shipped' => 'violet', 'completed' => 'green'][strtolower($o->status)] ?? 'grey';
      @endphp
      <a class="da-row" href="{{ route('admin.orders.show', $o) }}">
        <div class="name">
          <div class="fw-semibold">#{{ $o->id }} · {{ $o->shipping_name ?: 'Customer' }}</div>
          <small>{{ $o->created_at->format('d M Y, h:i A') }}</small>
        </div>
        <span class="da-status {{ $cls }}">{{ $o->status }}</span>
        <div class="fw-semibold text-end" style="min-width: 90px;">RM {{ number_format($o->total, 2) }}</div>
      </a>
    @empty
      <div class="text-muted">No orders in this period.</div>
    @endforelse
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // count-up animation for the stat numbers
  document.querySelectorAll('[data-count]').forEach((el) => {
    const end = parseFloat(el.dataset.count) || 0;
    const dec = parseInt(el.dataset.decimals || '0', 10);
    const prefix = el.dataset.prefix || '';
    const t0 = performance.now();
    const dur = 800;
    const step = (now) => {
      const p = Math.min((now - t0) / dur, 1);
      const v = end * (1 - Math.pow(1 - p, 3));
      el.textContent = prefix + v.toLocaleString('en-MY', { minimumFractionDigits: dec, maximumFractionDigits: dec });
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  });

  // sales / orders trend chart with metric and type toggles
  const trendEl = document.getElementById('trendChart');
  const trend = {
    labels: JSON.parse(trendEl.dataset.labels),
    sales: JSON.parse(trendEl.dataset.sales),
    orders: JSON.parse(trendEl.dataset.orders),
  };
  const colors = { sales: '#3b82f6', orders: '#8b5cf6' };
  let metric = 'sales';
  let type = 'line';
  let trendChart = null;

  function drawTrend() {
    if (trendChart) trendChart.destroy();
    trendChart = new Chart(trendEl, {
      type: type,
      data: {
        labels: trend.labels,
        datasets: [{
          label: metric === 'sales' ? 'Sales (RM)' : 'Orders',
          data: trend[metric],
          borderColor: colors[metric],
          backgroundColor: type === 'line' ? colors[metric] + '22' : colors[metric],
          fill: type === 'line',
          tension: 0.35,
          pointRadius: trend.labels.length > 40 ? 0 : 3,
          pointHoverRadius: 6,
          borderRadius: 6,
        }]
      },
      options: {
        interaction: { mode: 'index', intersect: false },
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
      }
    });
  }

  function bindSeg(id, attr, onPick) {
    document.querySelectorAll('#' + id + ' button').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('#' + id + ' button').forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        onPick(btn.dataset[attr]);
        drawTrend();
      });
    });
  }
  bindSeg('metricSeg', 'metric', (v) => { metric = v; });
  bindSeg('typeSeg', 'type', (v) => { type = v; });
  drawTrend();

  // orders by status doughnut
  const statusEl = document.getElementById('statusChart');
  if (statusEl) {
    new Chart(statusEl, {
      type: 'doughnut',
      data: {
        labels: JSON.parse(statusEl.dataset.labels),
        datasets: [{
          data: JSON.parse(statusEl.dataset.values),
          backgroundColor: ['#f59e0b', '#3b82f6', '#8b5cf6', '#22c55e', '#ef4444', '#6b7280'],
          hoverOffset: 8,
        }]
      },
      options: { plugins: { legend: { position: 'bottom' } }, cutout: '62%' }
    });
  }
</script>
@endsection