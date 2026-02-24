@include('partials.header')
<div class="wrapper">
    @include('partials.menu', ['side' => true])
    <div class="main-panel">
        @include('partials.menu', ['nav' => true])
        <div class="container">
            <div class="page-inner">
                <div class="page-header">
                    <h4 class="page-title">Website Settings</h4>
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
                            <a href="#">Settings</a>
                        </li>
                    </ul>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="card-title">General & Branding Settings</div>
                            </div>
                            <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="card-body">
                                    @if(session('success') && !session('permission_success'))
                                        <div class="alert alert-success">
                                            {{ session('success') }}
                                        </div>
                                    @endif

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="website_name">Website Name</label>
                                                <input type="text" class="form-control @error('website_name') is-invalid @enderror" id="website_name" name="website_name" value="{{ old('website_name', $settings['website_name'] ?? '') }}" placeholder="Enter Website Name">
                                                @error('website_name')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="logo_header_color">Logo Header Color</label>
                                                <select class="form-control @error('logo_header_color') is-invalid @enderror" id="logo_header_color" name="logo_header_color">
                                                    @php
                                                        $colors = [
                                                            'dark' => 'Dark', 'blue' => 'Blue', 'purple' => 'Purple', 
                                                            'light-blue' => 'Light Blue', 'green' => 'Green', 'orange' => 'Orange', 
                                                            'red' => 'Red', 'white' => 'White', 'dark2' => 'Dark 2', 
                                                            'blue2' => 'Blue 2', 'purple2' => 'Purple 2', 
                                                            'light-blue2' => 'Light Blue 2', 'green2' => 'Green 2', 
                                                            'orange2' => 'Orange 2', 'red2' => 'Red 2'
                                                        ];
                                                    @endphp
                                                    @foreach($colors as $value => $label)
                                                        <option value="{{ $value }}" {{ (old('logo_header_color', $settings['logo_header_color'] ?? 'dark') == $value) ? 'selected' : '' }}>{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                                @error('logo_header_color')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6 border-start">
                                            <div class="form-group">
                                                <label for="website_logo">Website Logo</label>
                                                <div class="mb-3 d-flex align-items-center">
                                                    @if(isset($settings['website_logo']))
                                                        <div class="bg-light p-2 rounded me-3">
                                                            <img src="{{ asset('storage/' . $settings['website_logo']) }}" alt="Logo" style="max-height: 50px;">
                                                        </div>
                                                    @endif
                                                    <input type="file" class="form-control @error('website_logo') is-invalid @enderror" id="website_logo" name="website_logo">
                                                </div>
                                                <small class="form-text text-muted text-italic">Recommended: PNG transparent, max 2MB.</small>
                                                @error('website_logo')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-action text-right">
                                    <button class="btn btn-primary btn-round" type="submit">
                                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    @can('permissions.manage')
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex align-items-center">
                                <div class="card-title">Manajemen Hak Akses (Permissions)</div>
                                <div class="ms-auto d-flex align-items-center">
                                    <div class="input-icon">
                                        <span class="input-icon-addon">
                                            <i class="fa fa-search"></i>
                                        </span>
                                        <input type="text" id="permissionSearch" class="form-control form-control-sm" placeholder="Search permissions...">
                                    </div>
                                    <span class="badge badge-info ms-2">Auto-saving enabled</span>
                                </div>
                            </div>
                            <div class="card-body">
                                <p class="text-muted mb-4 text-italic">Tarik switch ke kanan untuk mengizinkan akses. Perubahan disimpan secara otomatis.</p>
                                <div class="table-responsive">
                                    <table class="table table-hover mt-3" id="permissionsTable">
                                        <thead class="bg-dark text-white text-center">
                                            <tr>
                                                <th style="width: 300px" class="text-start">Modul / Permission</th>
                                                @foreach($roles as $role)
                                                    <th>{{ strtoupper($role) }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($permissions as $p)
                                                <tr class="permission-row" data-name="{{ strtolower($p->name) }} {{ strtolower($p->slug) }}">
                                                    <td>
                                                        <div class="d-flex flex-column">
                                                            <span class="fw-bold text-primary">{{ $p->name }}</span>
                                                            <code class="small text-muted" style="background: transparent">{{ $p->slug }}</code>
                                                        </div>
                                                    </td>
                                                    @foreach($roles as $role)
                                                        <td class="text-center">
                                                            <div class="form-check form-switch d-flex justify-content-center p-0">
                                                                <input class="form-check-input permission-toggle" type="checkbox" 
                                                                    data-permission-id="{{ $p->id }}" 
                                                                    data-role-name="{{ $role }}"
                                                                    {{ isset($matrix[$p->id][$role]) ? 'checked' : '' }}
                                                                    style="cursor: pointer; width: 2.5em; height: 1.25em;">
                                                            </div>
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endcan
                </div>
            </div>
        </div>
        @include('partials.footer')
    </div>
</div>
@include('partials.menu', ['script' => true])

<script>
$(document).ready(function() {
    // 1. Live Search functionality
    $('#permissionSearch').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $("#permissionsTable tbody tr").filter(function() {
            $(this).toggle($(this).data('name').indexOf(value) > -1)
        });
    });

    // 2. AJAX Permission Toggling
    $('.permission-toggle').on('change', function() {
        var checkbox = $(this);
        var permissionId = checkbox.data('permission-id');
        var roleName = checkbox.data('role-name');
        var status = checkbox.is(':checked') ? 1 : 0;
        
        // Visual feedback
        checkbox.prop('disabled', true);
        
        $.ajax({
            url: "{{ route('settings.permissions') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                permission_id: permissionId,
                role_name: roleName,
                status: status
            },
            success: function(response) {
                checkbox.prop('disabled', false);
                // Premium toast feedback (if sweetalert is available)
                if (typeof swal !== "undefined") {
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 1500,
                        timerProgressBar: true
                    });
                    Toast.fire({
                        icon: 'success',
                        title: 'Permission updated successfully'
                    });
                }
            },
            error: function(xhr) {
                checkbox.prop('disabled', false);
                checkbox.prop('checked', !status); // Revert on error
                if (typeof swal !== "undefined") {
                    Swal.fire('Error', 'Failed to update permission. Please try again.', 'error');
                }
            }
        });
    });
});
</script>
