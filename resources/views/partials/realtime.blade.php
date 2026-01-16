@php
    $totalPendakiAktif = $totalPendakiAktif ?? ($sedangMendaki->sum('jumlah_anggota') ?? 0);
    $genderCounts = $genderCounts ?? ['Laki-laki' => 0, 'Perempuan' => 0];
    $kuotaTotal = $kuotaTotal ?? 0;
    $kuotaSisa = $kuotaSisa ?? 0;
@endphp

<section class="py-5 bg-light" id="realtime">
  <div class="container">
    <div class="text-center mb-4">
      <div class="mb-2">
        <img src="{{ asset('images/rt.png') }}" alt="Realtime" style="height: 160px; width: auto;">
      </div>
      <span class="pill mb-2">Kondisi Pendakian</span>
      <h2 class="section-title">Pendakian Terbaru</h2>
      <p class="text-muted mb-0">Realtime jumlah pendaki yang sedang berada di jalur hari ini</p>
    </div>

    <style>
      .stat-card {
        background: #f8f8f8;
        border-radius: 10px;
        border: none;
        box-shadow: none;
        transition: transform .15s ease, box-shadow .15s ease;
      }
      .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 16px rgba(0,0,0,0.06); }
      .stat-icon {
        width: 48px; height: 48px;
        border-radius: 10px;
        display: inline-flex; align-items: center; justify-content: center;
        color: #0f172a; background: #e2e8f0;
        font-size: 1.25rem;
      }
      .weather-card {
        background: linear-gradient(135deg, #0b7a57 0%, #0a5d42 100%);
        border-radius: 16px;
        color: #fff;
        overflow: hidden;
      }
      .weather-blur {
        position: absolute; inset: 0;
        background: radial-gradient(circle at 20% 20%, rgba(255,255,255,0.08), transparent 30%),
                    radial-gradient(circle at 80% 0%, rgba(255,255,255,0.12), transparent 30%);
        pointer-events: none;
      }
      .sun-icon {
        color: #ffe27a;
        font-size: 28px;
      }
    </style>

    <div class="row g-3 mb-4 align-items-stretch realtime-grid">
      <div class="col-lg-7 col-12">
        <div class="row g-3 g-md-2">
          <div class="col-md-6 col-12">
            <div class="stat-card p-3 h-100 d-flex align-items-center gap-3 reveal-on-scroll" data-anim-delay="0.00">
              <span class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-people-fill"></i></span>
              <div>
                <p class="text-muted mb-1">Sedang Mendaki (Total)</p>
                <h3 class="fw-bold mb-0" id="total-pendaki">{{ $totalPendakiAktif }}</h3>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-12">
            <div class="stat-card p-3 h-100 d-flex align-items-center gap-3 reveal-on-scroll" data-anim-delay="0.10">
              <span class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-person-fill"></i></span>
              <div>
                <p class="text-muted mb-1">Pendaki Laki-laki</p>
                <h3 class="fw-bold mb-0" id="pendaki-laki">{{ $genderCounts['Laki-laki'] ?? 0 }}</h3>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-12">
            <div class="stat-card p-3 h-100 d-flex align-items-center gap-3 reveal-on-scroll" data-anim-delay="0.20">
              <span class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-person-fill"></i></span>
              <div>
                <p class="text-muted mb-1">Pendaki Perempuan</p>
                <h3 class="fw-bold mb-0" id="pendaki-perempuan">{{ $genderCounts['Perempuan'] ?? 0 }}</h3>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-12">
            <div class="stat-card p-3 h-100 d-flex align-items-center gap-3 reveal-on-scroll" data-anim-delay="0.30">
              <span class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-clipboard-data"></i></span>
              <div>
                <p class="text-muted mb-1">Kuota Sisa (hari ini)</p>
                <h3 class="fw-bold mb-0" id="kuota-sisa">{{ $kuotaSisa }}</h3>
              </div>
            </div>
          </div>
        </div>
      </div>

      @if ($weatherData)
      <div class="col-lg-5 col-12">
        <div class="weather-card position-relative shadow h-100 reveal-on-scroll" data-anim-delay="0.15">
          <div class="weather-blur"></div>
          <div class="p-4 position-relative">
              <div class="d-flex flex-wrap align-items-center gap-3">
                  <div>
                      <div class="text-uppercase small fw-semibold mb-1">Cuaca Realtime</div>
                      <h4 class="fw-bold mb-0">Gunung Slamet</h4>
                  </div>
                  <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-sun-fill sun-icon"></i>
                    <div class="display-6 fw-bold" data-weather-temp-main>{{ $weatherData['temperature'] ?? '-' }}°C</div>
                  </div>
              </div>
              <div class="row mt-3 gy-2">
                  <div class="col-6">
                      <div class="small text-white-50">Kecepatan Angin</div>
                      <div class="fw-semibold" data-weather-wind>{{ $weatherData['windspeed'] ?? '-' }} m/s</div>
                  </div>
                  <div class="col-6">
                      <div class="small text-white-50">Arah Angin</div>
                      <div class="fw-semibold" data-weather-dir">{{ $weatherData['winddirection'] ?? '-' }}°</div>
                  </div>
                  <div class="col-6">
                      <div class="small text-white-50">Kode Cuaca</div>
                      <div class="fw-semibold" data-weather-code>{{ $weatherData['weathercode'] ?? '-' }}</div>
                  </div>
                  <div class="col-6">
                      <div class="small text-white-50">Suhu</div>
                      <div class="fw-semibold" data-weather-temp>{{ $weatherData['temperature'] ?? '-' }}°C</div>
                  </div>
              </div>
          </div>
        </div>
      </div>
      @endif
    </div>

  </div>
</section>
@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const elTotal = document.getElementById('total-pendaki');
    const elLaki = document.getElementById('pendaki-laki');
    const elPerempuan = document.getElementById('pendaki-perempuan');
    const elTemp = document.querySelector('[data-weather-temp]');
    const elTempMain = document.querySelector('[data-weather-temp-main]');
    const elWind = document.querySelector('[data-weather-wind]');
    const elDir = document.querySelector('[data-weather-dir]');
    const elCode = document.querySelector('[data-weather-code]');
    const elKuotaTotal = document.getElementById('kuota-total');
    const elKuotaSisa = document.getElementById('kuota-sisa');
    const realtimeUrl = "{{ route('realtime.data') }}";

    async function loadRealtime() {
      try {
        const res = await fetch(`${realtimeUrl}?t=${Date.now()}`, { cache: 'no-store' });
        if (!res.ok) return;
        const data = await res.json();
        if (elTotal) elTotal.textContent = data.totalPendakiAktif ?? 0;
        if (elLaki) elLaki.textContent = data.laki ?? 0;
        if (elPerempuan) elPerempuan.textContent = data.perempuan ?? 0;
        if (elKuotaTotal) elKuotaTotal.textContent = data.kuota_total ?? 0;
        if (elKuotaSisa) elKuotaSisa.textContent = data.kuota_sisa ?? 0;
        const tempText = (data.weather?.temperature ?? '-') + '°C';
        if (elTemp) elTemp.textContent = tempText;
        if (elTempMain) elTempMain.textContent = tempText;
        if (elWind) elWind.textContent = (data.weather?.windspeed ?? '-') + ' m/s';
        if (elDir) elDir.textContent = (data.weather?.winddirection ?? '-') + '°';
        if (elCode) elCode.textContent = data.weather?.weathercode ?? '-';
      } catch (e) {
        // optional log
      }
    }

    loadRealtime();
    setInterval(loadRealtime, 30000); // refresh tiap 30 detik
  });
</script>
@endpush
