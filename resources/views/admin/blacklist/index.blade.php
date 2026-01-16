@extends('layouts.admin')

@section('title', 'Manajemen Blacklist')

@section('content')
<div class="card elevation-2">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Blacklist Pendaki</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                <tr>
                    <th>No.</th>
                    <th>Nama</th>
                    <th>Nomor Identitas</th>
                    <th>Alasan</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Berakhir</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($blacklists as $blacklist)
                <tr>
                    <td>{{ $loop->iteration + ($blacklists->currentPage() - 1) * $blacklists->perPage() }}</td>
                    <td>{{ $blacklist->nama_lengkap }}</td>
                    <td>{{ $blacklist->nomor_identitas }}</td>
                    <td>{{ $blacklist->blacklist_reason }}</td>
                    <td>{{ $blacklist->blacklist_start ? \Carbon\Carbon::parse($blacklist->blacklist_start)->format('d-m-Y') : '-' }}</td>
                    <td>
                        {{ $blacklist->blacklist_end
                            ? \Carbon\Carbon::parse($blacklist->blacklist_end)->format('d-m-Y')
                            : '-' }}
                    </td>
                    <td>
                        <form action="{{ route('admin.blacklist.cabut', ['pendaki' => $blacklist->id]) }}" method="POST" style="display:inline-block">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Cabut blacklist pendaki ini?')">Cabut</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data blacklist.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
 </div>
    {{-- Pagination --}}
    {{ $blacklists->links('pagination::bootstrap-5') }}
</div>
@endsection
