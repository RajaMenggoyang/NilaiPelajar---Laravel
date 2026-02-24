@include('partials.header')
<div class="wrapper">
    @include('partials.menu', ['side' => true])
    <div class="main-panel">
        @include('partials.menu', ['nav' => true])
        <div class="container">
            <div class="page-inner">
                <div class="page-header">
                    <h4 class="page-title">Matrix Nilai</h4>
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
                            <a href="#">Matrix Nilai</a>
                        </li>
                    </ul>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <h4 class="card-title">Perbandingan Nilai Siswa</h4>
                                    <div class="ms-auto">
                                        <button class="btn btn-warning btn-border btn-round btn-sm" id="selectSubjects">
                                            <i class="fas fa-th-list"></i> Pilih Mapel
                                        </button>
                                        <button class="btn btn-primary btn-border btn-round btn-sm" id="exportPrint">
                                            <i class="fas fa-print"></i> Print
                                        </button>
                                        <button class="btn btn-danger btn-border btn-round btn-sm" id="exportPdf">
                                            <i class="fas fa-file-pdf"></i> PDF
                                        </button>
                                        <button class="btn btn-success btn-border btn-round btn-sm" id="exportExcel">
                                            <i class="fas fa-file-excel"></i> Excel
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Filter Section -->
                                <form action="{{ route('nilais.matrix') }}" method="GET" class="mb-4">
                                    <div class="row">
                                        <div class="col-md-9">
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
                                        <div class="col-md-3 d-flex align-items-end">
                                            <div class="form-group w-100">
                                                <a href="{{ route('nilais.matrix') }}" class="btn btn-secondary w-100">Reset</a>
                                            </div>
                                        </div>
                                    </div>
                                </form>

                                <div class="table-responsive">
                                    <table id="matrix-table" class="table table-bordered table-head-bg-primary table-bordered-bd-primary">
                                        <thead>
                                            <tr>
                                                <th rowspan="2" class="text-center align-middle" style="width: 50px">No</th>
                                                <th rowspan="2" class="align-middle">Nama Siswa</th>
                                                <th colspan="{{ count($subjects) }}" class="text-center">Mata Pelajaran</th>
                                                <th rowspan="2" class="text-center align-middle">Rata-rata</th>
                                            </tr>
                                            <tr>
                                                @foreach($subjects as $subject)
                                                    <th class="text-center" style="font-size: 10px">{{ $subject }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($students as $index => $student)
                                                <tr>
                                                    <td class="text-center">{{ $index + 1 }}</td>
                                                    <td>
                                                        <a href="{{ route('nilais.report', $student->id) }}" class="fw-bold text-primary">
                                                            {{ $student->name }}
                                                        </a>
                                                        <br>
                                                        <small class="text-muted">{{ $student->nis }} ({{ $student->jurusan }})</small>
                                                    </td>
                                                    @php $totalScore = 0; $count = 0; @endphp
                                                    @foreach($subjects as $subject)
                                                        @php 
                                                            $data = $matrix[$student->id][$subject] ?? null; 
                                                            $score = $data['score'] ?? null;
                                                            if($score !== null) {
                                                                $totalScore += $score;
                                                                $count++;
                                                            }
                                                        @endphp
                                                        <td class="text-center">
                                                            @if($score !== null)
                                                                <div class="d-flex flex-column align-items-center">
                                                                    <span class="text-{{ $score >= 75 ? 'success' : 'danger' }} fw-bold mb-1">
                                                                        {{ $score }}
                                                                    </span>
                                                                    <button type="button" class="btn btn-link btn-xs btn-danger p-0 delete-nilai-btn" 
                                                                            data-id="{{ $data['id'] }}" 
                                                                            title="Hapus Nilai {{ $subject }}">
                                                                        <i class="fa fa-times" style="font-size: 8px"></i>
                                                                    </button>
                                                                </div>
                                                            @else
                                                                <span class="text-muted italic">-</span>
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                    <td class="text-center fw-bold">
                                                        {{ $count > 0 ? round($totalScore / $count, 1) : '-' }}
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

<!-- DataTables Buttons CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

<!-- DataTables Buttons JS dependencies -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>

<script>
    $(document).ready(function() {
        var table = $('#matrix-table').DataTable({
            dom: 'lfrtipB', // Added B for Buttons
            paging: false,
            ordering: true,
            info: false,
            searching: false,
            buttons: [
                {
                    extend: 'colvis',
                    className: 'd-none',
                    columns: ':gt(1):not(:last-child)' // Only subjects (skip No, Nama and Rata-rata)
                },
                {
                    extend: 'print',
                    className: 'd-none',
                    title: '', // Remove default title
                    messageTop: function() {
                        let logoHtml = '';
                        @if(isset($settings['website_logo']))
                            logoHtml = `<img src="{{ asset('storage/' . $settings['website_logo']) }}" height="60" style="margin-bottom: 10px">`;
                        @endif
                        return `
                            <div class="text-center mb-4">
                                ${logoHtml}
                                <h2 class="fw-bold mb-0">{{ $settings['website_name'] ?? 'Akademika' }}</h2>
                                <h4 class="mb-0">LAPORAN MATRIX NILAI SISWA</h4>
                                <p class="mb-0">Jurusan: {{ request('jurusan') ?: 'Semua Jurusan' }} | Tanggal: {{ date('d/m/Y') }}</p>
                                <hr style="border-top: 2px solid #000; margin-top: 10px">
                            </div>
                        `;
                    },
                    messageBottom: `
                        <div class="mt-5" style="display: flex; justify-content: flex-end;">
                            <div class="text-center" style="width: 250px;">
                                <p>Mengetahui,</p>
                                <p class="mb-5">Kepala Sekolah</p>
                                <br><br>
                                <p class="fw-bold">( ........................................ )</p>
                                <p>NIP. ........................................</p>
                            </div>
                        </div>
                    `,
                    customize: function (win) {
                        $(win.document.body).css('font-size', '10pt');
                        $(win.document.body).find('table')
                            .addClass('compact')
                            .css({'border-collapse': 'collapse', 'width': '100%'});
                        
                        $(win.document.body).find('th').css({
                            'background-color': '#f2f2f2',
                            'color': '#000',
                            'border': '1px solid #000',
                            'padding': '5px'
                        });

                        $(win.document.body).find('td').css({
                            'border': '1px solid #000',
                            'padding': '5px'
                        });

                        $(win.document.body).find('h1').css('display', 'none'); // Hide the auto-generated title
                    },
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'pdfHtml5',
                    className: 'd-none',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    title: 'Matrix Nilai Siswa - {{ request('jurusan') ?: 'Semua Jurusan' }}',
                    exportOptions: {
                        columns: ':visible'
                    },
                    customize: function (doc) {
                        doc.content[1].table.widths = 
                            Array(doc.content[1].table.body[0].length + 1).join('*').split('');
                    }
                },
                {
                    extend: 'excelHtml5',
                    className: 'd-none',
                    title: 'Matrix Nilai Siswa - {{ request('jurusan') ?: 'Semua Jurusan' }}',
                    exportOptions: {
                        columns: ':visible'
                    }
                }
            ]
        });

        // Toggle Subjects
        $('#selectSubjects').on('click', function() {
            table.button('.buttons-colvis').trigger();
        });

        // Custom Button Triggers
        $('#exportPrint').on('click', function() {
            table.button('.buttons-print').trigger();
        });

        $('#exportPdf').on('click', function() {
            table.button('.buttons-pdf').trigger();
        });

        $('#exportExcel').on('click', function() {
            table.button('.buttons-excel').trigger();
        });

        // Handle Delete Grade
        $('.delete-nilai-btn').on('click', function() {
            var id = $(this).data('id');
            var btn = $(this);
            
            swal({
                title: 'Hapus Nilai?',
                text: "Data nilai ini akan dihapus permanen!",
                icon: 'warning',
                buttons: {
                    cancel: {
                        visible: true,
                        text: 'Batal',
                        className: 'btn btn-danger'
                    },
                    confirm: {
                        text: 'Ya, Hapus',
                        className: 'btn btn-success'
                    }
                }
            }).then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        url: "/nilais/" + id,
                        type: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}",
                            _method: "DELETE"
                        },
                        success: function(response) {
                            swal("Terhapus!", "Nilai berhasil dihapus.", "success").then(() => {
                                location.reload();
                            });
                        },
                        error: function() {
                            swal("Error!", "Gagal menghapus nilai.", "error");
                        }
                    });
                }
            });
        });
    });
</script>
