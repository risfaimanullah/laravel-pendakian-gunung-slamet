@extends('layouts.admin')

@section('title', 'Manajemen Pendaki')

@section('content')
<div class="container-fluid">


    {{-- Tabel Data Pendaki --}}
    <div class="card card-outline card-primary">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h3 class="card-title mb-0">Pendaki</h3>
                <small class="text-muted">Pendaki {{ $status === 'pending' ? 'pendaftar (belum terverifikasi)' : 'terverifikasi' }}.</small>
            </div>
            <form method="GET" action="{{ route('admin.pendaki.index') }}" class="d-flex align-items-center gap-2">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama/email/identitas..." value="{{ request('search') }}">
                <button class="btn btn-sm btn-primary" type="submit"><i class="fas fa-search me-1"></i> Cari</button>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No. Identitas</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Status</th>
                            <th style="width: 40%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendakis as $pendaki)
                            <tr>                                
                                <td>{{ $pendaki->nomor_identitas }}</td>
                                <td>{{ $pendaki->nama_lengkap }}</td>
                                <td>{{ $pendaki->email }}</td>
                                <td>{{ $pendaki->no_telepon }}</td>
                                <td>
                                    @if($pendaki->is_verified == 1)
                                        <span class="badge bg-success">Terverifikasi</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-primary" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#detailPendakiModal"
                                                data-nama="{{ $pendaki->nama_lengkap }}"
                                                data-email="{{ $pendaki->email }}"
                                                data-identitas="{{ $pendaki->nomor_identitas }}"
                                                data-kewarganegaraan="{{ $pendaki->id_kewarganegaraan }}"
                                                data-ididentitas="{{ $pendaki->id_identitas }}"
                                                data-kelamin="{{ $pendaki->jenis_kelamin }}"
                                                data-usia="{{ $pendaki->usia }}"
                                                data-tinggi="{{ $pendaki->tinggi_badan }}"
                                                data-berat="{{ $pendaki->berat_badan }}"
                                                data-alamat="{{ $pendaki->alamat }}"
                                                data-nohp="{{ $pendaki->no_telepon }}"
                                                data-foto="{{ $pendaki->foto_identitas ? asset('storage/' . $pendaki->foto_identitas) : '' }}"
                                                data-kode="{{ $pendaki->kode_pendaki }}">
                                            Detail
                                        </button>

                                        @if($status === 'verified')
                                            <a href="{{ route('admin.blacklist.create', ['pendaki_id' => $pendaki->id]) }}" 
                                               class="btn btn-sm btn-danger">
                                                Blacklist
                                            </a>
                                        @endif

                                        @if($status === 'pending')
                                            <form action="{{ route('admin.pendaki.verify', $pendaki) }}" method="POST" class="d-inline" onsubmit="return confirm('Verifikasi pendaki ini?')">
                                                @csrf @method('PUT')
                                                <button class="btn btn-sm btn-success">Verifikasi</button>
                                            </form>
                                            <form action="{{ route('admin.pendaki.reject', $pendaki) }}" method="POST" class="d-inline" onsubmit="return confirm('Tolak pendaki ini?')">
                                                @csrf @method('PUT')
                                                <button class="btn btn-sm btn-outline-danger">Tolak</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Data tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end">
            {{ $pendakis->appends(['status' => $status, 'search' => request('search')])->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

{{-- Modal Detail Pendaki --}}
<div class="modal fade" id="detailPendakiModal" tabindex="-1" aria-labelledby="detailPendakiModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="detailPendakiModalLabel">Detail Pendaki</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="row">
            <div class="col-md-7">
                <dl class="row">
                  <dt class="col-sm-5">Kode Pendaki</dt>
                  <dd class="col-sm-7" id="modal-kode"></dd>

                  <dt class="col-sm-5">Nama Lengkap</dt>
                  <dd class="col-sm-7" id="modal-nama"></dd>

                  <dt class="col-sm-5">Email</dt>
                  <dd class="col-sm-7" id="modal-email"></dd>

                  <dt class="col-sm-5">Kewarganegaraan</dt>
                  <dd class="col-sm-7" id="modal-kewarganegaraan"></dd>

                  <dt class="col-sm-5">Jenis Identitas</dt>
                  <dd class="col-sm-7" id="modal-ididentitas"></dd>

                  <dt class="col-sm-5">Nomor Identitas</dt>
                  <dd class="col-sm-7" id="modal-identitas"></dd>

                  <dt class="col-sm-5">Jenis Kelamin</dt>
                  <dd class="col-sm-7" id="modal-kelamin"></dd>

                  <dt class="col-sm-5">Usia</dt>
                  <dd class="col-sm-7" id="modal-usia"></dd>

                  <dt class="col-sm-5">Tinggi / Berat</dt>
                  <dd class="col-sm-7" id="modal-tinggi-berat"></dd>

                  <dt class="col-sm-5">No. Telepon</dt>
                  <dd class="col-sm-7" id="modal-nohp"></dd>

                  <dt class="col-sm-5">Alamat</dt>
                  <dd class="col-sm-7" id="modal-alamat"></dd>
                </dl>
            </div>
            <div class="col-md-5 text-center">
                <h6>Foto Identitas</h6>
                <img id="modal-foto" src="" alt="Foto Identitas" 
                     class="img-fluid rounded border p-1" style="max-height: 250px;">
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('detailPendakiModal').addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const modal = this;

    modal.querySelector('#modal-kode').textContent          = button.getAttribute('data-kode');
    modal.querySelector('#modal-nama').textContent          = button.getAttribute('data-nama');
    modal.querySelector('#modal-email').textContent         = button.getAttribute('data-email');
    modal.querySelector('#modal-kewarganegaraan').textContent = button.getAttribute('data-kewarganegaraan');
    modal.querySelector('#modal-ididentitas').textContent   = button.getAttribute('data-ididentitas');
    modal.querySelector('#modal-identitas').textContent     = button.getAttribute('data-identitas');
    modal.querySelector('#modal-kelamin').textContent       = button.getAttribute('data-kelamin');
    modal.querySelector('#modal-usia').textContent          = button.getAttribute('data-usia');
    modal.querySelector('#modal-tinggi-berat').textContent  = button.getAttribute('data-tinggi') + ' cm / ' + button.getAttribute('data-berat') + ' kg';
    modal.querySelector('#modal-alamat').textContent        = button.getAttribute('data-alamat');
    modal.querySelector('#modal-nohp').textContent          = button.getAttribute('data-nohp');
    modal.querySelector('#modal-foto').src                  = button.getAttribute('data-foto');

    modal.querySelector('.modal-title').textContent = 'Detail Pendaki: ' + button.getAttribute('data-nama');
});
</script>
@endpush
