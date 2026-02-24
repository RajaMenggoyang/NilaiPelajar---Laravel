@include('partials.header')

<div class="wrapper">
  @include('partials.menu', ['side' => true])

  <div class="main-panel">
    @include('partials.menu', ['nav' => true])

    <div class="container">
      <div class="page-inner">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
          <div>
            <h3 class="fw-bold mb-3">Dashboard</h3>
            <h6 class="op-7 mb-2">Akademika</h6>
          </div>
        </div>

        <div class="row">
          <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
              <div class="card-body">
                <div class="row align-items-center">
                  <div class="col-icon">
                    <div class="icon-big text-center icon-primary bubble-shadow-small">
                      <i class="fas fa-user-graduate"></i>
                    </div>
                  </div>
                  <div class="col col-stats ms-3 ms-sm-0">
                    <div class="numbers">
                      <p class="card-category">Total Siswa</p>
                      <h4 class="card-title">{{ $counts['siswa'] }}</h4>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
              <div class="card-body">
                <div class="row align-items-center">
                  <div class="col-icon">
                    <div class="icon-big text-center icon-success bubble-shadow-small">
                      <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                  </div>
                  <div class="col col-stats ms-3 ms-sm-0">
                    <div class="numbers">
                      <p class="card-category">Total Guru</p>
                      <h4 class="card-title">{{ $counts['guru'] }}</h4>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
              <div class="card-body">
                <div class="row align-items-center">
                  <div class="col-icon">
                    <div class="icon-big text-center icon-warning bubble-shadow-small">
                      <i class="fas fa-school"></i>
                    </div>
                  </div>
                  <div class="col col-stats ms-3 ms-sm-0">
                    <div class="numbers">
                      <p class="card-category">Total Kelas</p>
                      <h4 class="card-title">{{ $counts['rombel'] }}</h4>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
              <div class="card-body">
                <div class="row align-items-center">
                  <div class="col-icon">
                    <div class="icon-big text-center icon-danger bubble-shadow-small">
                      <i class="fas fa-user-tie"></i>
                    </div>
                  </div>
                  <div class="col col-stats ms-3 ms-sm-0">
                    <div class="numbers">
                      <p class="card-category">Kepsek/Wakil</p>
                      <h4 class="card-title">{{ $counts['kepsek'] }}</h4>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-sm-6 col-md-4">
            <div class="card card-stats card-round">
              <div class="card-body">
                <div class="row align-items-center">
                  <div class="col-icon">
                    <div class="icon-big text-center icon-primary bubble-shadow-small">
                      <i class="fas fa-calendar-day"></i>
                    </div>
                  </div>
                  <div class="col col-stats ms-3 ms-sm-0">
                    <div class="numbers">
                      <p class="card-category">Rata-rata Hari Ini</p>
                      <h4 class="card-title">{{ $stats['today']['avg'] }}</h4>
                      <small class="{{ $stats['today']['diff'] >= 0 ? 'text-success' : 'text-danger' }}">
                        <i class="fas fa-{{ $stats['today']['diff'] >= 0 ? 'caret-up' : 'caret-down' }}"></i>
                        {{ abs($stats['today']['diff']) }}% dr kemarin
                      </small>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-md-4">
            <div class="card card-stats card-round">
              <div class="card-body">
                <div class="row align-items-center">
                  <div class="col-icon">
                    <div class="icon-big text-center icon-info bubble-shadow-small">
                      <i class="fas fa-history"></i>
                    </div>
                  </div>
                  <div class="col col-stats ms-3 ms-sm-0">
                    <div class="numbers">
                      <p class="card-category">Rata-rata Kemarin</p>
                      <h4 class="card-title">{{ $stats['yesterday']['avg'] }}</h4>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-md-4">
            <div class="card card-stats card-round">
              <div class="card-body">
                <div class="row align-items-center">
                  <div class="col-icon">
                    <div class="icon-big text-center icon-secondary bubble-shadow-small">
                      <i class="fas fa-calendar-alt"></i>
                    </div>
                  </div>
                  <div class="col col-stats ms-3 ms-sm-0">
                    <div class="numbers">
                      <p class="card-category">Rata-rata Bulan Ini</p>
                      <h4 class="card-title">{{ $stats['month']['avg'] }}</h4>
                      <small class="{{ $stats['month']['diff'] >= 0 ? 'text-success' : 'text-danger' }}">
                        <i class="fas fa-{{ $stats['month']['diff'] >= 0 ? 'caret-up' : 'caret-down' }}"></i>
                        {{ abs($stats['month']['diff']) }}% dr bln lalu
                      </small>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="row">
          <div class="col-md-12">
            <div class="card card-round">
              <div class="card-header">
                <div class="card-head-row">
                  <div class="card-title">Trend Nilai (Today vs Yesterday)</div>
                </div>
              </div>
              <div class="card-body">
                <div class="chart-container" style="min-height: 375px">
                  <canvas id="lineChart"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="card card-round">
              <div class="card-header">
                <div class="card-title">Perbandingan Mata Pelajaran (Monthly)</div>
              </div>
              <div class="card-body">
                <div class="chart-container">
                  <canvas id="barChart"></canvas>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card card-round">
              <div class="card-header">
                <div class="card-title">Profil Kemampuan (Radar)</div>
              </div>
              <div class="card-body">
                <div class="chart-container">
                  <canvas id="radarChart"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-12">
            <div class="card card-round">
              <div class="card-header">
                <div class="card-title">Distribusi Nilai (Histogram)</div>
              </div>
              <div class="card-body">
                <div class="chart-container">
                  <canvas id="histogramChart"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-12">
            <div class="card card-round">
              <div class="card-header">
                <div class="card-head-row">
                  <div class="card-title">Jejak Aktivitas Terakhir</div>
                  <div class="card-tools">
                    <a href="{{ route('logs.index') }}" class="btn btn-label-info btn-round btn-sm">
                      <span class="btn-label">
                        <i class="fa fa-history"></i>
                      </span>
                      Lihat Semua
                    </a>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-hover table-head-bg-light">
                    <thead>
                      <tr>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Aksi</th>
                        <th>Keterangan</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($recentActivities as $activity)
                      <tr>
                        <td>{{ $activity->created_at->diffForHumans() }}</td>
                        <td>
                          <div class="avatar-sm me-2 d-inline-block">
                            <img src="{{ $activity->user->profile_photo_url ?? asset('assets/img/profile.jpg') }}" alt="..." class="avatar-img rounded-circle">
                          </div>
                          {{ $activity->user->name ?? 'System' }}
                        </td>
                        <td>
                          @php
                            $badge = match($activity->action) {
                              'created' => 'badge-success',
                              'updated' => 'badge-primary',
                              'deleted' => 'badge-danger',
                              default => 'badge-secondary'
                            };
                          @endphp
                          <span class="badge {{ $badge }}">{{ strtoupper($activity->action) }}</span>
                        </td>
                        <td>{{ $activity->description }}</td>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="4" class="text-center">Belum ada aktivitas.</td>
                      </tr>
                      @endforelse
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

<script>
  // Line Chart
  var lineChart = document.getElementById('lineChart').getContext('2d');
  var myLineChart = new Chart(lineChart, {
    type: 'line',
    data: {
      labels: {!! json_encode($lineChart['labels']) !!},
      datasets: [{
        label: "Today",
        borderColor: "#1d7af3",
        pointBorderColor: "#FFF",
        pointBackgroundColor: "#1d7af3",
        pointBorderWidth: 2,
        pointHoverRadius: 4,
        pointHoverBorderWidth: 1,
        pointRadius: 4,
        backgroundColor: 'transparent',
        fill: true,
        borderWidth: 2,
        data: {!! json_encode($lineChart['today']) !!}
      }, {
        label: "Yesterday",
        borderColor: "#f3545d",
        pointBorderColor: "#FFF",
        pointBackgroundColor: "#f3545d",
        pointBorderWidth: 2,
        pointHoverRadius: 4,
        pointHoverBorderWidth: 1,
        pointRadius: 4,
        backgroundColor: 'transparent',
        fill: true,
        borderWidth: 2,
        data: {!! json_encode($lineChart['yesterday']) !!}
      }]
    },
    options : {
      responsive: true,
      maintainAspectRatio: false,
      legend: {
        position: 'bottom',
      },
      tooltips: {
        bodySpacing: 4,
        mode: "nearest",
        intersect: 0,
        position: "nearest",
        xPadding: 10,
        yPadding: 10,
        caretPadding: 10
      },
      layout:{
        padding:{left:15,right:15,top:15,bottom:15}
      }
    }
  });

  // Bar Chart
  var barChart = document.getElementById('barChart').getContext('2d');
  var myBarChart = new Chart(barChart, {
    type: 'bar',
    data: {
      labels: {!! json_encode($barChart['labels']) !!},
      datasets: [{
        label: "This Month",
        backgroundColor: 'rgb(23, 125, 255)',
        borderColor: 'rgb(23, 125, 255)',
        data: {!! json_encode($barChart['this_month']) !!},
      }, {
        label: "Last Month",
        backgroundColor: 'rgba(23, 125, 255, 0.5)',
        borderColor: 'rgba(23, 125, 255, 0.5)',
        data: {!! json_encode($barChart['last_month']) !!},
      }],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        yAxes: [{
          ticks: {
            beginAtZero: true
          }
        }]
      },
    }
  });

  // Radar Chart
  var radarChart = document.getElementById('radarChart').getContext('2d');
  var myRadarChart = new Chart(radarChart, {
    type: 'radar',
    data: {
      labels: {!! json_encode($radarChart['labels']) !!},
      datasets: [{
        label: "Average Score",
        data: {!! json_encode($radarChart['data']) !!},
        fill: true,
        backgroundColor: "rgba(31, 143, 222, 0.2)",
        borderColor: "rgb(31, 143, 222)",
        pointBackgroundColor: "rgb(31, 143, 222)",
        pointBorderColor: "#fff",
        pointHoverBackgroundColor: "#fff",
        pointHoverBorderColor: "rgb(31, 143, 222)"
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      legend: {
        position: 'bottom',
      }
    }
  });

  // Histogram Chart
  var histogramChart = document.getElementById('histogramChart').getContext('2d');
  var myHistogramChart = new Chart(histogramChart, {
    type: 'bar',
    data: {
      labels: {!! json_encode($histogramChart['labels']) !!},
      datasets: [{
        label: "Students Count",
        backgroundColor: 'rgb(255, 159, 64)',
        borderColor: 'rgb(255, 159, 64)',
        data: {!! json_encode($histogramChart['data']) !!},
      }],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        yAxes: [{
          ticks: {
            beginAtZero: true
          }
        }]
      },
    }
  });
</script>
