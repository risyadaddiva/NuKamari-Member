@extends('welcome')

@section('content')
<nav class="navbar navbar-light bg-light mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('dashboard') }}">&larr; Kembali ke Dashboard</a>
    </div>
</nav>
<div class="container mt-5">
    <h2>Daftar Member & Jumlah Sesi</h2>
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mx-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mx-3" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>No HP</th>
                <th>QR Code</th>
                <th>Jumlah Sesi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($members as $member)
            <tr>
                <td>{{ $member->name }}</td>
                <td>{{ $member->email }}</td>
                <td>{{ $member->no_hp }}</td>
                <td>
                    @if($member->barcode && file_exists(public_path($member->barcode)))
                        <img src="{{ asset($member->barcode) }}" alt="QR Code" width="80">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $member->sessions_count }}</td>
                <td>
                    <form action="{{ route('member.destroy', $member->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus member?')">Hapus</button>
                    </form>
                    <a href="{{ route('member.edit', $member->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('member.resetSesi', $member->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        <button type="submit" class="btn btn-info btn-sm" onclick="return confirm('Reset sesi member ini?')">Reset Sesi</button>
                    </form>
                    <form action="{{ route('member.sendBarcode', $member->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">Kirim</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
