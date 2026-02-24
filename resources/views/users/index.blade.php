@include('partials.header')
<div class="wrapper">
    @include('partials.menu', ['side' => true])
    <div class="main-panel">
        @include('partials.menu', ['nav' => true])
        <div class="container">
            <div class="page-inner">
                <div class="page-header">
                    <h4 class="page-title">{{ $pageTitle }}</h4>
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
                            <a href="{{ route('users.index') }}">User Management</a>
                        </li>
                        @if(isset($targetRole) && $targetRole != 'all')
                        <li class="separator">
                            <i class="fas fa-angle-right"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">{{ ucfirst($targetRole) }}</a>
                        </li>
                        @endif
                    </ul>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <h4 class="card-title">Daftar {{ $pageTitle }}</h4>
                                    <button class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal" data-bs-target="#addRowModal">
                                        <i class="fa fa-plus"></i>
                                        Tambah {{ isset($targetRole) ? ucfirst($targetRole) : 'User' }}
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Filter Section -->
                                <form action="{{ route('users.index') }}" method="GET" class="mb-4">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Role</label>
                                                <select name="role" class="form-control">
                                                    <option value="">Semua Role</option>
                                                    @foreach($roles as $role)
                                                        <option value="{{ $role }}" {{ request('role') == $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label>Cari (Nama, Email, NIS)</label>
                                                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Cari user...">
                                            </div>
                                        </div>
                                        <div class="col-md-3 d-flex align-items-end">
                                            <div class="form-group w-100">
                                                <button type="submit" class="btn btn-primary w-100">
                                                    <i class="fas fa-search"></i> Filter
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>

                                <div class="table-responsive">
                                    <table id="user-datatables" class="display table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>Nama</th>
                                                <th>Email</th>
                                                <th>Identitas</th>
                                                <th>Role</th>
                                                <th>Mulai Bertugas</th>
                                                <th style="width: 10%">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($users as $user)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-sm me-2">
                                                                <img src="{{ $user->profile_photo_url }}" alt="..." class="avatar-img rounded-circle">
                                                            </div>
                                                            {{ $user->name }}
                                                        </div>
                                                    </td>
                                                    <td>{{ $user->email }}</td>
                                                    <td>
                                                        <small class="text-muted d-block">{{ $roleLabels[$user->role] ?? 'ID' }}</small>
                                                        {{ $user->nis ?? '-' }}
                                                    </td>
                                                    <td>
                                                        @php
                                                            $badgeClass = match($user->role) {
                                                                'superadmin' => 'badge-danger',
                                                                'admin' => 'badge-warning',
                                                                'siswa' => 'badge-info',
                                                                'guru' => 'badge-success',
                                                                'kepsek' => 'badge-primary',
                                                                'wakil' => 'badge-secondary',
                                                                default => 'badge-count'
                                                            };
                                                        @endphp
                                                        <span class="badge {{ $badgeClass }}">{{ ucfirst($user->role) }}</span>
                                                    </td>
                                                    <td>{{ $user->created_at->format('d M Y') }}</td>
                                                    <td>
                                                        <div class="form-button-action">
                                                            <button type="button" class="btn btn-link btn-primary edit-user-btn" 
                                                                    data-id="{{ $user->id }}" 
                                                                    data-url="{{ route('users.edit', $user->id) }}"
                                                                    data-update-url="{{ route('users.update', $user->id) }}">
                                                                <i class="fa fa-edit"></i>
                                                            </button>
                                                            @if($user->id !== auth()->id())
                                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="delete-user-form d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button" class="btn btn-link btn-danger delete-user-btn">
                                                                    <i class="fa fa-times"></i>
                                                                </button>
                                                            </form>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center">Data user tidak ditemukan</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="mt-3">
                                    {{ $users->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Modal -->
        <div class="modal fade" id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> New</span> 
                            <span class="fw-light"> User </span>
                        </h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="addUserForm" action="{{ route('users.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group form-group-default">
                                        <label>Nama Lengkap</label>
                                        <input name="name" type="text" class="form-control" placeholder="Isi nama lengkap" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Email</label>
                                        <input name="email" type="email" class="form-control" placeholder="Isi email" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Password</label>
                                        <input name="password" type="password" class="form-control" placeholder="Minimal 8 karakter" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Role</label>
                                        <select name="role" class="form-control" id="add_role_select" required>
                                            @foreach($roles as $role)
                                                <option value="{{ $role }}" {{ (isset($targetRole) && $targetRole == $role) ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label id="add_id_label">Identitas (NIS/NIP/NRKS)</label>
                                        <input name="nis" type="text" class="form-control" placeholder="Isi nomor identitas">
                                    </div>
                                </div>
                                <div class="col-md-12 student-fields d-none">
                                <div class="col-md-6 student-fields d-none">
                                    <div class="form-group form-group-default">
                                        <label>Jurusan</label>
                                        <input name="jurusan" type="text" class="form-control" placeholder="Contoh: RPL">
                                    </div>
                                </div>
                                <div class="col-md-6 student-fields d-none">
                                    <div class="form-group form-group-default">
                                        <label>Kelas</label>
                                        <input name="kelas" type="text" class="form-control" placeholder="Contoh: XII-RPL-1">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="submit" id="addRowButton" class="btn btn-primary">Add</button>
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div class="modal fade" id="editUserModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> Edit</span> 
                            <span class="fw-light"> User </span>
                        </h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="editUserForm">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group form-group-default">
                                        <label>Nama Lengkap</label>
                                        <input id="edit_user_name" name="name" type="text" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Email</label>
                                        <input id="edit_user_email" name="email" type="email" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Password (Kosongkan jika tidak ganti)</label>
                                        <input name="password" type="password" class="form-control" placeholder="Ketik password baru">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Role</label>
                                        <select id="edit_user_role" name="role" class="form-control" required>
                                            @foreach($roles as $role)
                                                <option value="{{ $role }}">{{ ucfirst($role) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label id="edit_id_label">Identitas (NIS/NIP/NRKS)</label>
                                        <input id="edit_user_nis" name="nis" type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-12 edit-student-fields d-none">
                                <div class="col-md-6 edit-student-fields d-none">
                                    <div class="form-group form-group-default">
                                        <label>Jurusan</label>
                                        <input id="edit_user_jurusan" name="jurusan" type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6 edit-student-fields d-none">
                                    <div class="form-group form-group-default">
                                        <label>Kelas</label>
                                        <input id="edit_user_kelas" name="kelas" type="text" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @include('partials.footer')
    </div>
</div>
@include('partials.menu', ['script' => true])

<script>
    $(document).ready(function() {
        const roleLabels = @json($roleLabels);

        // Toggle student fields and update label based on role selection
        function updateRoleFields(selectId, fieldsClass, labelId) {
            const role = $(selectId).val();
            const label = roleLabels[role] || 'ID';
            $(labelId).text(label);

            if (role === 'siswa') {
                $(fieldsClass).removeClass('d-none');
            } else {
                $(fieldsClass).addClass('d-none');
            }
        }

        $('#add_role_select').on('change', function() {
            updateRoleFields('#add_role_select', '.student-fields', '#add_id_label');
        });

        $('#edit_user_role').on('change', function() {
            updateRoleFields('#edit_user_role', '.edit-student-fields', '#edit_id_label');
        });

        // Add User via AJAX
        $('#addUserForm').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    bootstrap.Modal.getInstance(document.getElementById('addRowModal')).hide();
                    swal("Success!", response.success, "success").then(() => location.reload());
                },
                error: function(xhr) {
                    var errors = xhr.responseJSON.errors;
                    var errorMsg = '';
                    $.each(errors, function(key, value) { errorMsg += value + '\n'; });
                    swal("Error!", errorMsg, "error");
                }
            });
        });

        // Edit User
        $('.edit-user-btn').on('click', function() {
            var url = $(this).data('url');
            var updateUrl = $(this).data('update-url');
            $.get(url, function(data) {
                $('#edit_user_name').val(data.name);
                $('#edit_user_email').val(data.email);
                $('#edit_user_role').val(data.role).trigger('change');
                $('#edit_user_nis').val(data.nis);
                $('#edit_user_jurusan').val(data.jurusan);
                $('#edit_user_kelas').val(data.kelas);
                $('#editUserForm').attr('action', updateUrl);
                var modal = new bootstrap.Modal(document.getElementById('editUserModal'));
                modal.show();
            });
        });

        // Update User via AJAX
        $('#editUserForm').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    bootstrap.Modal.getInstance(document.getElementById('editUserModal')).hide();
                    swal("Success!", response.success, "success").then(() => location.reload());
                },
                error: function(xhr) {
                    var errors = xhr.responseJSON.errors;
                    var errorMsg = '';
                    $.each(errors, function(key, value) { errorMsg += value + '\n'; });
                    swal("Error!", errorMsg, "error");
                }
            });
        });

        // Delete User via AJAX
        $('.delete-user-btn').on('click', function() {
            var form = $(this).closest('.delete-user-form');
            swal({
                title: 'Konfirmasi Hapus',
                text: "User ini akan dihapus permanen!",
                icon: 'warning',
                buttons: {
                    cancel: { visible: true, text: 'Batal', className: 'btn btn-danger' },
                    confirm: { text: 'Ya, Hapus!', className: 'btn btn-success' }
                }
            }).then((Delete) => {
                if (Delete) {
                    $.ajax({
                        url: form.attr('action'),
                        type: 'POST',
                        data: form.serialize(),
                        success: function(response) {
                            swal("Dihapus!", response.success, "success").then(() => location.reload());
                        },
                        error: function(xhr) {
                            var msg = xhr.responseJSON.error || "Terjadi kesalahan saat menghapus user.";
                            swal("Error!", msg, "error");
                        }
                    });
                }
            });
        });
    });
</script>
