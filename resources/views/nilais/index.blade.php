@include('partials.header')
<div class="wrapper">
    @include('partials.menu', ['side' => true])
    <div class="main-panel">
        @include('partials.menu', ['nav' => true])
        <div class="container">
            <div class="page-inner">
                <div class="page-header">
                    <h4 class="page-title">Manajemen Nilai</h4>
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
                            <a href="#">Data Nilai</a>
                        </li>
                    </ul>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <h4 class="card-title">Daftar Nilai Murid</h4>
                                    <button class="btn btn-primary btn-round ms-auto" data-bs-toggle="modal" data-bs-target="#addNilaiModal">
                                        <i class="fa fa-plus"></i>
                                        Tambah Nilai
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Search Section -->
                                <form action="{{ route('nilais.index') }}" method="GET" class="mb-4">
                                    <div class="row">
                                        <div class="col-md-10">
                                            <div class="form-group">
                                                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Cari Nama Siswa atau Mata Pelajaran...">
                                            </div>
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <div class="form-group w-100">
                                                <button type="submit" class="btn btn-primary w-100">
                                                    <i class="fas fa-search"></i> Cari
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>

                                <div class="table-responsive">
                                    <table class="display table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>Nama Siswa</th>
                                                <th>Mata Pelajaran</th>
                                                <th>Nilai</th>
                                                <th>Tanggal Input</th>
                                                <th style="width: 10%">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($nilais as $n)
                                                <tr>
                                                    <td>{{ $n->student_name }}</td>
                                                    <td>{{ $n->subject }}</td>
                                                    <td>
                                                        <span class="badge {{ $n->score >= 75 ? 'badge-success' : 'badge-danger' }}">
                                                            {{ $n->score }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $n->created_at->format('d M Y') }}</td>
                                                    <td>
                                                        <div class="form-button-action">
                                                            <button type="button" class="btn btn-link btn-primary edit-btn" 
                                                                    data-id="{{ $n->id }}" 
                                                                    data-url="{{ route('nilais.edit', $n->id) }}"
                                                                    data-update-url="{{ route('nilais.update', $n->id) }}">
                                                                <i class="fa fa-edit"></i>
                                                            </button>
                                                            <form action="{{ route('nilais.destroy', $n->id) }}" method="POST" class="delete-form d-inline">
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
                                                    <td colspan="5" class="text-center">Data tidak ditemukan</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="mt-3">
                                    {{ $nilais->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Nilai Modal -->
        <div class="modal fade" id="addNilaiModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title">
                            <span class="fw-mediumbold"> Tambah</span> 
                            <span class="fw-light"> Nilai </span>
                        </h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="addNilaiForm" action="{{ route('nilais.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Pilih Siswa</label>
                                        <select name="user_id" class="form-control" required>
                                            <option value="">-- Pilih Siswa --</option>
                                            @foreach($students as $s)
                                                <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->nis }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Mata Pelajaran</label>
                                        <select name="subject" class="form-control" required>
                                            <option value="">-- Pilih Mapel --</option>
                                            @foreach($subjects as $sub)
                                                <option value="{{ $sub }}">{{ $sub }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Nilai (0-100)</label>
                                        <input name="score" type="number" class="form-control" placeholder="Isi Nilai" min="0" max="100" required>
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
                            <span class="fw-light"> Nilai </span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="editForm">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Pilih Siswa</label>
                                        <select id="edit_user_id" name="user_id" class="form-control" required>
                                            @foreach($students as $s)
                                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Mata Pelajaran</label>
                                        <select id="edit_subject" name="subject" class="form-control" required>
                                            @foreach($subjects as $sub)
                                                <option value="{{ $sub }}">{{ $sub }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group form-group-default">
                                        <label>Nilai</label>
                                        <input id="edit_score" name="score" type="number" class="form-control" min="0" max="100" required>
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
        // Handle Edit Button Click
        $('.edit-btn').on('click', function() {
            var url = $(this).data('url');
            var updateUrl = $(this).data('update-url');
            
            $.get(url, function(data) {
                $('#edit_user_id').val(data.user_id);
                $('#edit_subject').val(data.subject);
                $('#edit_score').val(data.score);
                $('#editForm').attr('action', updateUrl);
                var modal = new bootstrap.Modal(document.getElementById('editModal'));
                modal.show();
            });
        });

        // Handle Add Form Submission
        $('#addNilaiForm').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    bootstrap.Modal.getInstance(document.getElementById('addNilaiModal')).hide();
                    swal("Success!", response.success, "success").then(() => location.reload());
                },
                error: function(xhr) {
                    swal("Error!", "Terjadi kesalahan. Pastikan semua data terisi dengan benar.", "error");
                }
            });
        });

        // Handle Update Form Submission
        $('#editForm').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
                    swal("Updated!", response.success, "success").then(() => location.reload());
                },
                error: function(xhr) {
                    swal("Error!", "Gagal memperbarui data.", "error");
                }
            });
        });

        // Handle Delete Button Click
        $('.delete-btn').on('click', function() {
            var form = $(this).closest('.delete-form');
            swal({
                title: 'Apakah Anda yakin?',
                text: "Data nilai akan dihapus secara permanen!",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        url: form.attr('action'),
                        type: 'POST',
                        data: form.serialize(),
                        success: function(response) {
                            swal("Terhapus!", response.success, "success").then(() => location.reload());
                        }
                    });
                }
            });
        });
    });
</script>
