@include('partials.header')
<div class="wrapper">
    @include('partials.menu', ['side' => true])
    <div class="main-panel">
        @include('partials.menu', ['nav' => true])
        <div class="container">
            <div class="page-inner">
                <div class="page-header">
                    <h4 class="page-title">Rapor Siswa</h4>
                    <ul class="breadcrumbs">
                        <li class="nav-home">
                            <a href="{{ route('dashboard') }}">
                                <i class="fas fa-home"></i>
                            </a>
                        </li>
                        <li class="separator">
                            <i class="fas fa-angle-right"></i>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('nilais.matrix') }}">Matrix Nilai</a>
                        </li>
                        <li class="separator">
                            <i class="fas fa-angle-right"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">Rapor</a>
                        </li>
                    </ul>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-profile">
                            <div class="card-header" style="background-image: url('{{ asset('assets/img/blogpost.jpg') }}')">
                                <div class="profile-picture">
                                    <div class="avatar avatar-xl">
                                        <img src="{{ $student->profile_photo_url }}" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="user-profile text-center">
                                    <div class="name">{{ $student->name }}</div>
                                    <div class="job">NIS: {{ $student->nis }} | Kelas: {{ $student->kelas }}</div>
                                    <div class="desc">Jurusan: {{ $student->jurusan }}</div>
                                    <div class="view-profile mt-2">
                                        <button onclick="window.print()" class="btn btn-secondary btn-sm btn-round">
                                            <i class="fas fa-print"></i> Cetak Rapor
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="row user-stats text-center">
                                    <div class="col">
                                        <div class="number">{{ $nilais->count() }}</div>
                                        <div class="title">Mata Pelajaran</div>
                                    </div>
                                    <div class="col">
                                        <div class="number text-primary">{{ round($nilais->avg('score'), 1) ?? 0 }}</div>
                                        <div class="title">Rata-rata</div>
                                    </div>
                                    <div class="col">
                                        <div class="number text-success">{{ $nilais->where('score', '>=', 75)->count() }}</div>
                                        <div class="title">Lulus</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Rincian Nilai</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Mata Pelajaran</th>
                                                <th class="text-center">Nilai</th>
                                                <th class="text-center">Status</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($nilais as $n)
                                                <tr>
                                                    <td>{{ $n->subject }}</td>
                                                    <td class="text-center fw-bold">{{ $n->score }}</td>
                                                    <td class="text-center">
                                                        <span class="badge {{ $n->score >= 75 ? 'badge-success' : 'badge-danger' }}">
                                                            {{ $n->score >= 75 ? 'Lulus' : 'Remedial' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if($n->score >= 90) Terpuji
                                                        @elseif($n->score >= 80) Sangat Baik
                                                        @elseif($n->score >= 75) Baik
                                                        @else Perlu Peningkatan
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('partials.footer')
    </div>
</div>
@include('partials.menu', ['script' => true])

<style>
    @media print {
        .side-panel, .main-header, .card-profile button, .breadcrumbs, .card-footer {
            display: none !important;
        }
        .main-panel {
            width: 100% !important;
        }
    }
</style>
