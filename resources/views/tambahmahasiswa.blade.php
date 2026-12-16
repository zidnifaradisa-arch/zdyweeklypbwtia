@extends('layouts.backend')

@section('content')

<div class="container mt-4">

    <h3 class="mb-2">Data Mahasiswa</h3>

    <a href="{{ url('/tambahmahasiswa') }}"
       class="btn btn-success btn-sm mb-3">
        Tambah +
    </a>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Prodi</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($datas as $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->nama }}</td>
                        <td>{{ $data->nim }}</td>
                        <td>{{ $data->prodi }}</td>
                        <td>{{ $data->email }}</td>
                        <td>{{ $data->nohp }}</td>
                        <td>{{ $data->foto }}</td>

                        <td>
                            <button type="button"
                                    class="btn btn-primary btn-sm">
                                Edit
                            </button>

                            <button type="button"
                                    class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">
                            Belum ada data mahasiswa.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection