@extends('layouts.mainLayout')

@section('title', 'Admin - User')

@section('content')
    <h1>Ini halaman User</h1>

    <div class="row">
        <div class="col-lg-12">
            <div class="content-section fade-in">
                <div class="section-header d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user me-2"></i></i>Data User
                    </h6>
                    <button class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#tambahuser">
                        <i class="fas fa-plus me-2"></i>Tambah Data
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Kelas</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($user as $data)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $data->nama }}</td>
                                    <td>{{ $data->email }}</td>
                                    <td>{{ $data->role }}</td>
                                    <td > {{$data -> kelas->nama_kelas ?? '-'}}</td>
                                    <td class="text-center">

                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                            data-bs-target="#ubahuser{{ $data->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#hapususer{{ $data->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Semua modal taruh di luar container utama --}}
    @foreach ($user as $data)
        @include('admin.modal.user_edit')
        @include('admin.modal.user_delete')
    @endforeach

    @include('admin.modal.user_add')
@endsection
