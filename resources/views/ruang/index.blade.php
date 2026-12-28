@extends('layouts.app')

@section('content')

    <h2>Data Ruang Kampus</h2>

    @if(Auth::user()->role === 'admin')
        <a href="{{ route('ruang.create') }}">Tambah Ruang</a>
    @endif

    <h3>Pencarian dan Filter</h3>

    <form action="{{ route('ruang.index') }}" method="GET">

        <label>Cari Nama Ruang:</label>
        <input type="text" name="cari" value="{{ request('cari') }}">

        <label>Gedung:</label>
        <select name="gedung_id">
            <option value="">Semua Gedung</option>

            @foreach($gedungs as $gedung)
                <option value="{{ $gedung->id }}"
                    {{ request('gedung_id') == $gedung->id ? 'selected' : '' }}>
                    {{ $gedung->nama }}
                </option>
            @endforeach
        </select>

        <button type="submit">Cari</button>
        <a href="{{ route('ruang.index') }}">Reset</a>

    </form>

    <h3>Daftar Ruang</h3>

    <table border="1" cellpadding="8">

        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Ruang</th>
                <th>Gedung</th>

                @if(Auth::user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse($ruangs as $ruang)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $ruang->kode }}</td>
                    <td>{{ $ruang->nama }}</td>
                    <td>{{ $ruang->gedung->nama }}</td>

                    @if(Auth::user()->role === 'admin')
                        <td>
                            <a href="{{ route('ruang.edit', $ruang->id) }}">
                                Edit
                            </a>

                            <form action="{{ route('ruang.destroy', $ruang->id) }}"
                                  method="POST"
                                  style="display:inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    onclick="return confirm('Yakin ingin menghapus ruang ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ Auth::user()->role === 'admin' ? 5 : 4 }}">
                        Data ruang tidak ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>

@endsection