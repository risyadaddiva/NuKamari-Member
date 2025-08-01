@extends('welcome')

@section('content')
<div class="container d-flex flex-column align-items-center justify-content-center" style="min-height: 100vh; background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);">
    <div class="w-100 text-center my-4">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" style="max-height: 90px; filter: drop-shadow(0 2px 8px #b0b0b0);">
    </div>
    <div class="card shadow-lg border-0 rounded-4 p-4" style="max-width: 420px; width: 100%; background: rgba(255,255,255,0.97);">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('sukses'))
            <div class="alert alert-success">Barcode cocok, sesi berhasil ditambahkan!</div>
        @endif
        @if (session('total_sesi') && session('total_sesi') == 9)
            <div class="alert alert-info">Selamat dapat sesi gratis!</div>
        @endif
        <div class="mb-4 text-center d-flex flex-wrap justify-content-center gap-2">
            <a href="{{ route('member.register') }}" class="btn btn-success btn-lg px-4 py-2 custom-btn">Registrasi Member</a>
            <a href="{{ route('member.list') }}" class="btn btn-primary btn-lg px-4 py-2 custom-btn">Lihat Daftar Member</a>
            </div>
        <div class="card-header text-center mb-3 p-0 border-0 bg-transparent">
            <video id="preview" style="width: 100%; max-width: 320px; height: auto; border-radius: 12px; box-shadow: 0 2px 12px #b0b0b0;"></video>
        </div>

        <div class="mb-4 text-center d-flex flex-wrap justify-content-center gap-2">
            <button type="button" id="scanBtn" class="btn btn-info btn-lg px-4 py-2 custom-btn">Scan</button>
        
            <a href="{{ route('logout') }}" class="btn btn-danger btn-lg px-4 py-2 custom-btn">Logout</a>
        </div>
        <form action="{{ route('store') }}" method="POST" id="sesiForm" class="mb-0">
            @csrf
            <input type="hidden" name="id" id="memberId">
            <input type="hidden" name="date" value="{{ date('Y-m-d') }}">
        </form>
        @if(session('last_member'))
            <div class="alert alert-info mt-4 shadow-sm rounded-3">
                <b>Member Terakhir Melakukan Sesi:</b><br>
                <span class="fw-semibold">Nama:</span> {{ session('last_member.name') }}<br>
                <span class="fw-semibold">Total Sesi:</span> {{ session('last_member.sesi') }}
            </div>
        @endif
        <!-- Tidak ada tabel member karena variabel $members tidak tersedia di dashboard -->
        <style>
            .custom-btn {
                transition: box-shadow 0.2s, transform 0.2s;
                box-shadow: 0 2px 8px #b0b0b0;
            }
            .custom-btn:hover {
                box-shadow: 0 4px 16px #7db9e8;
                transform: translateY(-2px) scale(1.04);
            }
            .card {
                border-radius: 1.5rem !important;
            }
        </style>
    </div>
</div>
<script type="text/javascript" src="https://rawgit.com/schmich/instascan-builds/master/instascan.min.js"></script>
<script type="text/javascript">
    let scanner = new Instascan.Scanner({ video: document.getElementById('preview') });
    let cameras = [];
    let scanning = false;
    scanner.addListener('scan', function (content) {
        document.getElementById('memberId').value = content;
        document.getElementById('sesiForm').submit();
    });
    Instascan.Camera.getCameras().then(function (cams) {
        cameras = cams;
    }).catch(function (e) {
        alert(e);
    });

    document.getElementById('scanBtn').addEventListener('click', function () {
        if (cameras.length > 0) {
            scanner.start(cameras[0]);
            scanning = true;
        } else {
            alert('No cameras found.');
        }
    });
</script>
@endsection
