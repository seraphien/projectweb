@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4 mb-4">
            <div class="card card-custom bg-white text-center">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <div class="rounded-circle bg-gradient d-inline-flex align-items-center justify-content-center"
                             style="width: 120px; height: 120px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="bi bi-person-fill text-white" style="font-size: 4rem;"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-1">{{ $username }}</h3>
                    <p class="text-muted mb-3">Chef Pemula</p>
                    <div class="d-flex justify-content-around mb-3">
                        <div>
                            <h5 class="fw-bold mb-0">6</h5>
                            <small class="text-muted">Resep</small>
                        </div>
                        <div class="vr"></div>
                        <div>
                            <h5 class="fw-bold mb-0">24</h5>
                            <small class="text-muted">Likes</small>
                        </div>
                        <div class="vr"></div>
                        <div>
                            <h5 class="fw-bold mb-0">12</h5>
                            <small class="text-muted">Followers</small>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-pencil-fill me-2"></i>Edit Profile
                    </button>
                    <button class="btn btn-outline-secondary w-100">
                        <i class="bi bi-gear-fill me-2"></i>Pengaturan
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card card-custom bg-white">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4">
                        <i class="bi bi-person-circle me-2 text-primary"></i>Informasi Profile
                    </h4>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong><i class="bi bi-person-badge me-2 text-secondary"></i>Username:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $username }}
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong><i class="bi bi-envelope-fill me-2 text-secondary"></i>Email:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ strtolower($username) }}@yahoo.com
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong><i class="bi bi-telephone-fill me-2 text-secondary"></i>Telepon:</strong>
                        </div>
                        <div class="col-md-8">
                            +62 812-3456-7890
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong><i class="bi bi-geo-alt-fill me-2 text-secondary"></i>Lokasi:</strong>
                        </div>
                        <div class="col-md-8">
                            Bondowoso, Jawa Timur, Indonesia
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong><i class="bi bi-calendar-fill me-2 text-secondary"></i>Bergabung:</strong>
                        </div>
                        <div class="col-md-8">
                            9 Oktober 2025
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
