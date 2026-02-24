@include('partials.header')
<div class="wrapper">
    @include('partials.menu', ['side' => true])
    <div class="main-panel">
        @include('partials.menu', ['nav' => true])
        <div class="container">
            <div class="page-inner">
                <div class="page-header">
                    <h4 class="page-title">
                        Data Murid: <span class="text-primary">{{ $rombelName ?? 'Semua Kelas' }}</span>
                    </h4>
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
                            <a href="{{ route('rombels.index') }}">Data Murid (List Kelas)</a>
                        </li>
                        @if(isset($rombelName))
                        <li class="separator">
                            <i class="fas fa-angle-right"></i>
                        </li>
                        <li class="nav-item">
                            <a href="#">{{ $rombelName }}</a>
                        </li>
                        @endif
                    </ul>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <h4 class="card-title">
                                        @if(isset($rombelName))
                                            Daftar Siswa Kelas: <span class="text-primary">{{ $rombelName }}</span>
                                        @else
                                            Daftar Semua Murid
                                        @endif
                                    </h4>
                                    <div class="ms-auto d-flex">
                                        @if(isset($rombelName))
                                            <a href="{{ route('students.index') }}" class="btn btn-secondary btn-round btn-sm me-2">
                                                <i class="fas fa-users"></i> Lihat Semua Siswa
                                            </a>
                                        @endif
                                        <a href="{{ route('rombels.index') }}" class="btn btn-info btn-round btn-sm me-2">
                                            <i class="fas fa-school"></i> Kelola Rombel
                                        </a>
                                        <button class="btn btn-primary btn-round btn-sm" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                                            <i class="fa fa-plus"></i> Tambah Murid
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Student List View -->
                                <div class="table-responsive">
                                    <table id="students-datatables" class="display table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>NIS</th>
                                                <th>Nama</th>
                                                <th>Email</th>
                                                <th>Jurusan</th>
                                                <th>Kelas</th>
                                                <th style="width: 10%">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($students as $student)
                                                <tr>
                                                    <td>{{ $student->nis ?? '-' }}</td>
                                                    <td>{{ $student->name }}</td>
                                                    <td>{{ $student->email }}</td>
                                                    <td>
                                                        <span class="badge badge-info">{{ $student->jurusan ?? '-' }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-secondary">{{ $student->kelas ?? '-' }}</span>
                                                    </td>
                                                    <td>
                                                        <div class="form-button-action">
                                                            <button type="button" class="btn btn-link btn-primary edit-btn" 
                                                                    data-id="{{ $student->id }}" 
                                                                    data-url="{{ route('students.edit', $student->id) }}"
                                                                    data-update-url="{{ route('students.update', $student->id) }}">
                                                                <i class="fa fa-edit"></i>
                                                            </button>
                                                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="delete-form d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button" class="btn btn-link btn-danger delete-btn">
                                                                    <i class="fa fa-times"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center">Data tidak ditemukan</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-3">
                                    {{ $students->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Student Modal -->
        <div class="modal fade" id="addStudentModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> Tambah</span> 
                            <span class="fw-light"> Murid </span>
                        </h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="addStudentForm" action="{{ route('students.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group form-group-default">
                                        <label>NIS</label>
                                        <input name="nis" type="text" class="form-control" placeholder="Isi NIS" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Nama Lengkap</label>
                                        <input name="name" type="text" class="form-control" placeholder="Isi Nama Lengkap" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Jurusan</label>
                                        <select name="jurusan" class="form-control" required>
                                            <option value="">Pilih Jurusan</option>
                                            @foreach($jurusans as $j)
                                                <option value="{{ $j }}">{{ $j }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Kelas</label>
                                        <select name="kelas" class="form-control" required>
                                            <option value="">Pilih Kelas</option>
                                            @foreach($rombels as $r)
                                                <option value="{{ $r->name }}" {{ isset($rombelName) && $rombelName == $r->name ? 'selected' : '' }}>{{ $r->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> Edit</span> 
                            <span class="fw-light"> Murid </span>
                        </h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="editForm">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group form-group-default">
                                        <label>NIS</label>
                                        <input id="edit_nis" name="nis" type="text" class="form-control" placeholder="Isi NIS">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Nama</label>
                                        <input id="edit_name" name="name" type="text" class="form-control" placeholder="Isi Nama">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Email</label>
                                        <input id="edit_email" name="email" type="email" class="form-control" placeholder="Isi Email">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Jurusan</label>
                                        <select id="edit_jurusan" name="jurusan" class="form-control">
                                            @foreach($jurusans as $j)
                                                <option value="{{ $j }}">{{ $j }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Kelas</label>
                                        <select id="edit_kelas" name="kelas" class="form-control">
                                            @foreach($rombels as $r)
                                                <option value="{{ $r->name }}">{{ $r->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="submit" id="updateBtn" class="btn btn-primary">Update</button>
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
        // Handle Edit Button Click
        $('.edit-btn').on('click', function() {
            var url = $(this).data('url');
            var updateUrl = $(this).data('update-url');
            
            $.get(url, function(data) {
                $('#edit_nis').val(data.nis);
                $('#edit_name').val(data.name);
                $('#edit_email').val(data.email);
                $('#edit_jurusan').val(data.jurusan);
                $('#edit_kelas').val(data.kelas);
                $('#editForm').attr('action', updateUrl);
                var modal = new bootstrap.Modal(document.getElementById('editModal'));
                modal.show();
            });
        });

        $('#updateBtn').on('click', function() {
            $('#editForm').submit();
        });

        // Handle Add Student Form Submission
        $('#addStudentForm').on('submit', function(e) {
            e.preventDefault();
            var actionUrl = $(this).attr('action');
            
            $.ajax({
                url: actionUrl,
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    bootstrap.Modal.getInstance(document.getElementById('addStudentModal')).hide();
                    swal("Success!", response.success, {
                        icon : "success",
                        buttons: {
                            confirm: {
                                className : 'btn btn-success'
                            }
                        },
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    var errors = xhr.responseJSON.errors;
                    var errorMsg = '';
                    $.each(errors, function(key, value) {
                        errorMsg += value + '\n';
                    });
                    swal("Error!", errorMsg, {
                        icon : "error",
                        buttons: {
                            confirm: {
                                className : 'btn btn-danger'
                            }
                        },
                    });
                }
            });
        });

        // Handle Update Form Submission
        $('#editForm').on('submit', function(e) {
            e.preventDefault();
            var actionUrl = $(this).attr('action');
            
            $.ajax({
                url: actionUrl,
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
                    swal("Success!", response.success, {
                        icon : "success",
                        buttons: {
                            confirm: {
                                className : 'btn btn-success'
                            }
                        },
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    var errors = xhr.responseJSON.errors;
                    var errorMsg = '';
                    $.each(errors, function(key, value) {
                        errorMsg += value + '\n';
                    });
                    swal("Error!", errorMsg, {
                        icon : "error",
                        buttons: {
                            confirm: {
                                className : 'btn btn-danger'
                            }
                        },
                    });
                }
            });
        });

        // Handle Delete Button Click
        $('.delete-btn').on('click', function() {
            var form = $(this).closest('.delete-form');
            
            swal({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                type: 'warning',
                buttons:{
                    confirm: {
                        text : 'Ya, hapus!',
                        className : 'btn btn-success'
                    },
                    cancel: {
                        visible: true,
                        text : 'Batal',
                        className: 'btn btn-danger'
                    }
                }
            }).then((Delete) => {
                if (Delete) {
                    $.ajax({
                        url: form.attr('action'),
                        type: 'POST',
                        data: form.serialize(),
                        success: function(response) {
                            swal("Terhapus!", response.success, {
                                icon : "success",
                                buttons: {
                                    confirm: {
                                        className : 'btn btn-success'
                                    }
                                },
                            }).then(() => {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            swal("Error!", "Terjadi kesalahan saat menghapus data.", {
                                icon : "error",
                                buttons: {
                                    confirm: {
                                        className : 'btn btn-danger'
                                    }
                                },
                            });
                        }
                    });
                }
            });
        });
    });
</script>
