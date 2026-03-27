@extends('layouts.dashboard')

@section('content')

<h5 class="mb-4">Laporan Biaya Maintenance</h5>

<!-- CARD -->
<div class="row mb-3">

    <div class="col-md-6">
        <div class="small-box bg-success">
            <div>
                <h3>Rp {{ number_format($totalBiaya,0,',','.') }}</h3>
                <p>Total Biaya</p>
            </div>
            <i class="fas fa-money-bill"></i>
        </div>
    </div>

    <div class="col-md-6">
        <div class="small-box bg-info">
            <div>
                <h3>Rp {{ number_format($biayaBulanIni,0,',','.') }}</h3>
                <p>Bulan Ini</p>
            </div>
            <i class="fas fa-calendar"></i>
        </div>
    </div>

</div>

<!-- CHART + TOP BIAYA -->
<div class="row mb-3">

    <!-- BAR CHART -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white fw-semibold" style="font-size:13px;">
            Top Biaya Tertinggi
        </div>
            <div class="card-body">
                <canvas id="biayaChart"></canvas>
            </div>
        </div>
    </div>


<!-- TOP BIAYA -->
<div class="col-lg-4">
    <div class="card border-0 shadow-sm" style="border-radius:10px;">
        <div class="card-header bg-white fw-semibold" style="font-size:13px;">
            Top Biaya Tertinggi
        </div>

        <div class="card-body">

            @forelse($topBiaya as $item)
            <div class="d-flex justify-content-between align-items-center mb-3">

                <div>
                    <div style="font-size:13px; font-weight:500;">
                        {{ $item->kerusakan }}
                    </div>
                    <div style="font-size:11px; color:#888;">
                        {{ $item->departemen }}
                    </div>
                </div>

                <div style="font-size:13px; font-weight:600; color:#e74c3c;">
                    Rp {{ number_format($item->biaya,0,',','.') }}
                </div>

            </div>
            @empty
            <div class="text-muted text-center">
                Tidak ada data biaya
            </div>
            @endforelse

            <!-- 🔥 FILTER MODERN -->
            <form action="{{ route('laporan.biaya') }}" method="GET" class="mt-3">

                <div class="filter-modern">

                    <!-- LEFT -->
                    <div class="filter-group">
                        <i class="fas fa-calendar-alt"></i>

                        <select name="bulan" class="filter-dropdown">
                            <option value="">Semua</option>
                            @for($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" {{ request('bulan') == $i ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                                </option>
                            @endfor
                        </select>

                        <button class="btn btn-sm btn-primary">
                            Filter
                        </button>
                    </div>

                    <!-- RIGHT -->
                    <div class="export-group">
                        <a href="{{ route('laporan.export', ['type'=>'excel','mode'=>'biaya','bulan'=>request('bulan')]) }}"
   class="btn btn-success">
   Excel
</a>

                        <a href="{{ route('laporan.export', [
    'type' => 'pdf',
    'mode' => 'biaya',
    'bulan' => request('bulan')
]) }}"
                           class="btn-export pdf">
                            <i class="fas fa-file-pdf"></i>
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>
</div>

</div>

<!-- TABLE -->
<div class="card">
    <div class="card-header">Detail Biaya</div>
    <div class="card-body p-0">

        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Departemen</th>
                    <th>Kerusakan</th>
                    <th>Tanggal</th>
                    <th>Biaya</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @foreach($laporan as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->nama }}</td>
                    <td>{{ $row->departemen }}</td>
                    <td>{{ $row->kerusakan }}</td>

                    <td>
                        {{ \Carbon\Carbon::parse($row->created_at)->format('d-m-Y') }}
                    </td>

                    <td>
                        Rp {{ number_format($row->biaya ?? 0,0,',','.') }}
                    </td>

                    <td>
                        <span class="badge 
                            {{ $row->status == 'Selesai' ? 'bg-success' : 'bg-warning' }}">
                            {{ $row->status }}
                        </span>
                    </td>
                </tr>
                @endforeach

            </tbody>
        </table>

    </div>
</div>

<!-- SCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

new Chart(document.getElementById('biayaChart'), {
    type: 'bar',
    data: {
        labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
        datasets: [{
            label: 'Biaya',
            data: @json($grafikBiaya),
            backgroundColor: '#28a745'
        }]
    },
    options: {
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

</script>

@endsection