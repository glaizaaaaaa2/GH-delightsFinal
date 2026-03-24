@extends('layouts.admin')
@section('title', 'Charts & Analytics')
@section('page-title', 'Charts & Analytics')

@section('content')
<div class="row g-4">

  <!-- Yearly Sales Bar Chart -->
  <div class="col-12">
    <div class="card-gh">
      <div class="card-gh-header">
        <h3 class="card-gh-title">📊 Yearly Sales</h3>
        <select id="yearSelect" class="form-select" style="width:120px">
          @for ($y = now()->year; $y >= now()->year - 4; $y--)
            <option value="{{ $y }}" {{ $y == now()->year ? 'selected' : '' }}>{{ $y }}</option>
          @endfor
        </select>
      </div>
      <canvas id="yearlySalesChart" height="100"></canvas>
    </div>
  </div>

  <!-- Sales by Date Range -->
  <div class="col-md-7">
    <div class="card-gh">
      <div class="card-gh-header">
        <h3 class="card-gh-title">📅 Sales by Date Range</h3>
        <div class="d-flex gap-2">
          <input type="date" id="startDate" class="form-control form-control-sm" value="{{ now()->startOfMonth()->format('Y-m-d') }}"/>
          <span style="line-height:34px">to</span>
          <input type="date" id="endDate" class="form-control form-control-sm" value="{{ now()->format('Y-m-d') }}"/>
          <button class="btn btn-sm btn-gh btn-gh-primary" onclick="loadDateRangeChart()">Apply</button>
        </div>
      </div>
      <canvas id="dateRangeChart" height="150"></canvas>
    </div>
  </div>

  <!-- Pie Chart: % Sales per Product -->
  <div class="col-md-5">
    <div class="card-gh">
      <div class="card-gh-header">
        <h3 class="card-gh-title">🥧 Sales by Product</h3>
      </div>
      <canvas id="pieChart" height="250"></canvas>
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const colors = [
  '#c97b5a','#4a2c14','#e8c99a','#e8a0a0','#f5c6c6',
  '#7c4f2f','#fde8e8','#f5e6d0','#beaaa0','#d4a89a'
];

let yearlySalesChart, dateRangeChart, pieChart;

// ── Yearly Sales ─────────────────────────────────────────────────
async function loadYearlySales() {
  const year = document.getElementById('yearSelect').value;
  const res  = await fetch(`{{ route('admin.charts.yearly-sales') }}?year=${year}`);
  const data = await res.json();

  if (yearlySalesChart) yearlySalesChart.destroy();
  yearlySalesChart = new Chart(document.getElementById('yearlySalesChart'), {
    type: 'bar',
    data: {
      labels: data.labels,
      datasets: [
        {
          label: 'Revenue (₱)',
          data: data.totals,
          backgroundColor: '#c97b5a',
          borderRadius: 8,
        },
        {
          label: 'Orders',
          data: data.counts,
          backgroundColor: '#e8c99a',
          borderRadius: 8,
          yAxisID: 'y2',
        }
      ]
    },
    options: {
      responsive: true,
      plugins: { legend: { position: 'top' } },
      scales: {
        y:  { beginAtZero: true, title: { display: true, text: 'Revenue (₱)' } },
        y2: { beginAtZero: true, position: 'right', title: { display: true, text: 'Orders' }, grid: { drawOnChartArea: false } }
      }
    }
  });
}

// ── Date Range ───────────────────────────────────────────────────
async function loadDateRangeChart() {
  const start = document.getElementById('startDate').value;
  const end   = document.getElementById('endDate').value;
  const res   = await fetch(`{{ route('admin.charts.sales-by-date') }}?start=${start}&end=${end}`);
  const data  = await res.json();

  if (dateRangeChart) dateRangeChart.destroy();
  dateRangeChart = new Chart(document.getElementById('dateRangeChart'), {
    type: 'bar',
    data: {
      labels: data.labels,
      datasets: [{
        label: 'Daily Revenue (₱)',
        data: data.totals,
        backgroundColor: '#4a2c14',
        borderRadius: 6,
      }]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true } } }
  });
}

// ── Pie Chart ────────────────────────────────────────────────────
async function loadPieChart() {
  const res  = await fetch(`{{ route('admin.charts.sales-by-product') }}`);
  const data = await res.json();

  if (pieChart) pieChart.destroy();
  pieChart = new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
      labels: data.labels,
      datasets: [{
        data: data.totals,
        backgroundColor: colors,
        borderWidth: 2,
        borderColor: '#fff'
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'bottom' },
        tooltip: {
          callbacks: {
            label: ctx => {
              const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
              const pct   = ((ctx.raw / total) * 100).toFixed(1);
              return `${ctx.label}: ₱${parseFloat(ctx.raw).toFixed(2)} (${pct}%)`;
            }
          }
        }
      }
    }
  });
}

// Init
document.getElementById('yearSelect').addEventListener('change', loadYearlySales);
loadYearlySales();
loadDateRangeChart();
loadPieChart();
</script>
@endpush
