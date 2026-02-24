@include('partials.header')
<div class="wrapper">
    @include('partials.menu', ['side' => true])
    <div class="main-panel">
        @include('partials.menu', ['nav' => true])
        <div class="container">
            <div class="page-inner">
                <div class="page-header">
                    <h4 class="page-title">History / Activity Log</h4>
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
                            <a href="#">Activity Log</a>
                        </li>
                    </ul>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <h4 class="card-title">Jejak Aktivitas Sistem</h4>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover mt-3">
                                        <thead class="bg-light">
                                            <tr>
                                                <th scope="col" style="width: 15%">Waktu</th>
                                                <th scope="col" style="width: 15%">User</th>
                                                <th scope="col" style="width: 10%">Aksi</th>
                                                <th scope="col" style="width: 12%">IP Address</th>
                                                <th scope="col">Keterangan / Detail Perubahan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($logs as $log)
                                                <tr>
                                                    <td>
                                                        <span class="text-muted fw-bold">{{ $log->created_at->format('d M Y') }}</span><br>
                                                        <small class="text-muted">{{ $log->created_at->format('H:i:s') }}</small>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar avatar-xs me-2">
                                                                <img src="{{ $log->user->profile_photo_url ?? asset('assets/img/profile.jpg') }}" alt="..." class="avatar-img rounded-circle">
                                                            </div>
                                                            <div>
                                                                <span class="fw-bold">{{ $log->user->name ?? 'System' }}</span><br>
                                                                <small class="text-muted">{{ $log->user->role ?? '-' }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if($log->action == 'created')
                                                            <span class="badge badge-success">CREATED</span>
                                                        @elseif($log->action == 'updated')
                                                            <span class="badge badge-primary">UPDATED</span>
                                                        @elseif($log->action == 'deleted')
                                                            <span class="badge badge-danger">DELETED</span>
                                                        @endif
                                                    </td>
                                                    <td class="small fw-bold text-info">
                                                        <i class="fas fa-network-wired me-1"></i> {{ $log->ip_address }}
                                                    </td>
                                                    <td>
                                                        <p class="mb-1 fw-bold text-dark">{{ $log->description }}</p>
                                                        @if($log->details)
                                                            <div class="bg-light p-2 rounded border">
                                                                @if($log->action == 'updated')
                                                                    <div class="row small">
                                                                        <div class="col-md-6 border-end">
                                                                            <strong class="text-danger">Sebelum:</strong><br>
                                                                            <ul class="mb-0 ps-3">
                                                                                @foreach($log->details['old'] as $key => $val)
                                                                                    <li>{{ ucfirst($key) }}: <span class="text-muted">{{ is_array($val) ? json_encode($val) : $val }}</span></li>
                                                                                @endforeach
                                                                            </ul>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <strong class="text-success">Sesudah:</strong><br>
                                                                            <ul class="mb-0 ps-3">
                                                                                @foreach($log->details['new'] as $key => $val)
                                                                                    <li>{{ ucfirst($key) }}: <span class="fw-bold">{{ is_array($val) ? json_encode($val) : $val }}</span></li>
                                                                                @endforeach
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                @else
                                                                    <small class="text-muted">
                                                                        @foreach($log->details as $key => $val)
                                                                            <strong>{{ ucfirst($key) }}:</strong> {{ is_array($val) ? json_encode($val) : $val }}@if(!$loop->last), @endif
                                                                        @endforeach
                                                                    </small>
                                                                @endif
                                                            </div>
                                                        @endif
                                                        <div class="mt-2 small text-muted">
                                                            <i class="fas fa-laptop me-1"></i> <span title="{{ $log->user_agent }}">{{ Str::limit($log->user_agent, 70) }}</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center py-5">
                                                        <i class="fas fa-history fa-3x text-light mb-3"></i><br>
                                                        Belum ada log aktivitas.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="d-flex justify-content-center mt-3">
                                    {{ $logs->links() }}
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
