@include('partials.header')
<div class="wrapper">
    @include('partials.menu', ['side' => true])
    <div class="main-panel">
        @include('partials.menu', ['nav' => true])
        <div class="container">
            <div class="page-inner">
                <div class="page-header">
                    <h4 class="page-title">Data Rombongan Belajar (Rombel)</h4>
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
                            <a href="#">Data Rombel</a>
                        </li>
                    </ul>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <form action="{{ route('rombels.index') }}" method="GET" class="row align-items-end">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Filter Jurusan</label>
                                            <select name="jurusan" class="form-control" onchange="this.form.submit()">
                                                <option value="">Semua Jurusan</option>
                                                @foreach($jurusans as $j)
                                                    <option value="{{ $j }}" {{ request('jurusan') == $j ? 'selected' : '' }}>{{ $j }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Filter Tingkat</label>
                                            <select name="tingkat" class="form-control" onchange="this.form.submit()">
                                                <option value="">Semua Tingkat</option>
                                                <option value="10" {{ request('tingkat') == '10' ? 'selected' : '' }}>10</option>
                                                <option value="11" {{ request('tingkat') == '11' ? 'selected' : '' }}>11</option>
                                                <option value="12" {{ request('tingkat') == '12' ? 'selected' : '' }}>12</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <a href="{{ route('rombels.index') }}" class="btn btn-secondary w-100">Reset</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <h4 class="card-title">Daftar Rombel</h4>
                                    <div class="ms-auto d-flex">
                                        <a href="{{ route('students.index') }}" class="btn btn-secondary btn-round btn-sm me-2">
                                            <i class="fas fa-arrow-left"></i> Kembali ke Data Murid
                                        </a>
                                        @can('rombel.create')
                                        <button class="btn btn-primary btn-round btn-sm" data-bs-toggle="modal" data-bs-target="#addRombelModal">
                                            <i class="fa fa-plus"></i> Tambah Rombel
                                        </button>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="rombel-table" class="display table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Rombel</th>
                                                <th>Wali Kelas</th>
                                                <th>Tingkat</th>
                                                <th>Jurusan</th>
                                                <th style="width: 10%">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($rombels as $index => $rombel)
                                                <tr>
                                                    <td>{{ $index + $rombels->firstItem() }}</td>
                                                    <td>{{ $rombel->name }}</td>
                                                    <td class="fw-bold text-primary">{{ $rombel->wali_kelas ?? '-' }}</td>
                                                    <td>{{ $rombel->tingkat }}</td>
                                                    <td>{{ $rombel->jurusan }}</td>
                                                    <td>
                                                        <div class="form-button-action">
                                                            <a href="{{ route('students.index', ['rombel' => $rombel->name]) }}" class="btn btn-link btn-info btn-lg" title="Lihat Siswa">
                                                                <i class="fa fa-eye"></i>
                                                            </a>
                                                            @can('rombel.edit')
                                                            <button type="button" class="btn btn-link btn-primary btn-lg edit-btn" data-id="{{ $rombel->id }}">
                                                                <i class="fa fa-edit"></i>
                                                            </button>
                                                            @endcan
                                                            @can('rombel.delete')
                                                            <button type="button" class="btn btn-link btn-danger delete-btn" data-id="{{ $rombel->id }}">
                                                                <i class="fa fa-times"></i>
                                                            </button>
                                                            @endcan
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="d-flex justify-content-center mt-3">
                                    {{ $rombels->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Modal -->
        <div class="modal fade" id="addRombelModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">Tambah Rombel</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="addRombelForm">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group form-group-default">
                                        <label>Nama Rombel</label>
                                        <input name="name" type="text" class="form-control" placeholder="Contoh: XII RPL 1" required>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group form-group-default">
                                        <label>Wali Kelas</label>
                                        <input name="wali_kelas" type="text" class="form-control" placeholder="Nama Guru Wali Kelas" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Tingkat</label>
                                        <select name="tingkat" class="form-control" required>
                                            <option value="10">10</option>
                                            <option value="11">11</option>
                                            <option value="12">12</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Jurusan</label>
                                        <select name="jurusan" class="form-control" required>
                                            @foreach($jurusans as $j)
                                                <option value="{{ $j }}">{{ $j }}</option>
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
        <div class="modal fade" id="editRombelModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">Edit Rombel</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="editRombelForm">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="edit_id">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group form-group-default">
                                        <label>Nama Rombel</label>
                                        <input id="edit_name" name="name" type="text" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group form-group-default">
                                        <label>Wali Kelas</label>
                                        <input id="edit_wali_kelas" name="wali_kelas" type="text" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Tingkat</label>
                                        <select id="edit_tingkat" name="tingkat" class="form-control" required>
                                            <option value="10">10</option>
                                            <option value="11">11</option>
                                            <option value="12">12</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group form-group-default">
                                        <label>Jurusan</label>
                                        <select id="edit_jurusan" name="jurusan" class="form-control" required>
                                            @foreach($jurusans as $j)
                                                <option value="{{ $j }}">{{ $j }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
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
        // Add
        $('#addRombelForm').submit(function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('rombels.store') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    $('#addRombelModal').modal('hide');
                    swal("Success", response.success, {
                        icon: "success",
                        buttons: { confirm: { className: 'btn btn-success' } }
                    }).then(() => location.reload());
                },
                error: function(xhr) {
                    swal("Error", "Gagal menambahkan rombel", "error");
                }
            });
        });

        // Edit
        $('.edit-btn').click(function() {
            var id = $(this).data('id');
            $.get("/rombels/" + id + "/edit", function(data) {
                $('#edit_id').val(data.id);
                $('#edit_name').val(data.name);
                $('#edit_wali_kelas').val(data.wali_kelas);
                $('#edit_tingkat').val(data.tingkat);
                $('#edit_jurusan').val(data.jurusan);
                
                var myModal = new bootstrap.Modal(document.getElementById('editRombelModal'));
                myModal.show();
            });
        });

        $('#editRombelForm').submit(function(e) {
            e.preventDefault();
            var id = $('#edit_id').val();
            $.ajax({
                url: "/rombels/" + id,
                type: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    $('#editRombelModal').modal('hide');
                    swal("Success", response.success, {
                        icon: "success",
                        buttons: { confirm: { className: 'btn btn-success' } }
                    }).then(() => location.reload());
                }
            });
        });

        // Delete
        $('.delete-btn').click(function() {
            var id = $(this).data('id');
            swal({
                title: 'Apakah anda yakin?',
                text: "Data rombel akan dihapus permanen!",
                type: 'warning',
                buttons: {
                    confirm: { text: 'Ya, hapus!', className: 'btn btn-success' },
                    cancel: { visible: true, className: 'btn btn-danger' }
                }
            }).then((Delete) => {
                if (Delete) {
                    $.ajax({
                        url: "/rombels/" + id,
                        type: "DELETE",
                        data: { _token: "{{ csrf_token() }}" },
                        success: function(response) {
                            swal("Deleted!", response.success, "success").then(() => location.reload());
                        }
                    });
                }
            });
        });
    });
</script>
