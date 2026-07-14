@extends('layouts.staff')
@section('title', 'Dashboard - Portal Staff')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">Dashboard</h4>
        <p class="text-muted mb-0 small">Selamat datang, {{ auth()->user()->name }} 👋</p>
    </div>
    <span class="text-muted small">{{ now()->translatedFormat('l, d F Y') }}</span>
</div>

<!-- STAT CARDS -->
<div class="row g-3 mb-4">
    @foreach([
        ['label'=>'Kunjungan Bulan Ini','value'=>number_format($monthlyTotal),'icon'=>'bi-people','bg'=>'#e8f5ee','color'=>'text-success'],
        ['label'=>'Divisi On Target','value'=>$onTarget.'/'.$totalDivisions,'icon'=>'bi-check-circle','bg'=>'#e3f2fd','color'=>'text-primary'],
        ['label'=>'Total File','value'=>number_format($totalFiles),'icon'=>'bi-folder','bg'=>'#fff3e0','color'=>'text-warning'],
        ['label'=>'Berita Dipublikasi','value'=>number_format($totalNews),'icon'=>'bi-newspaper','bg'=>'#fce4ec','color'=>'text-danger'],
    ] as $stat)
    <div class="col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-1">{{ $stat['label'] }}</p>
                    <h3 class="fw-bold mb-0">{{ $stat['value'] }}</h3>
                </div>
                <div style="width:46px;height:46px;background:{{ $stat['bg'] }};border-radius:12px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi {{ $stat['icon'] }} fs-5 {{ $stat['color'] }}"></i>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- SPM TABLE -->
<div class="card">
    <div class="card-header py-3 px-4">
        <h6 class="fw-bold mb-0">Progress SPM per Divisi — {{ now()->format('F Y') }}</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Divisi</th>
                        <th>Cluster</th>
                        <th>Target</th>
                        <th>Realisasi</th>
                        <th>Progress</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($spmProgress as $item)
                    <tr>
                        <td class="ps-4 fw-medium">{{ $item['division'] }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $item['cluster'] }}</span></td>
                        <td>{{ number_format($item['target']) }}</td>
                        <td>{{ number_format($item['realisasi']) }}</td>
                        <td style="min-width:130px;">
                            <div class="progress mb-1" style="height:6px;border-radius:4px;">
                                <div class="progress-bar {{ $item['percentage']>=100?'bg-success':($item['percentage']>=70?'bg-warning':'bg-danger') }}"
                                     style="width:{{ min($item['percentage'],100) }}%"></div>
                            </div>
                            <small class="text-muted">{{ $item['percentage'] }}%</small>
                        </td>
                        <td>
                            @if($item['percentage']>=100)
                                <span class="badge bg-success">On Target ✓</span>
                            @elseif($item['percentage']>=70)
                                <span class="badge bg-warning text-dark">Hampir</span>
                            @else
                                <span class="badge bg-danger">Belum</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">Belum ada data SPM bulan ini</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
