@extends('layouts.app')

@section('content')

    <h2>{{ $ruang->exists ? 'Edit Ruang' : 'Tambah Ruang' }}</h2>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form
        action="{{ $ruang->exists
            ? route('ruang.update', $ruang->id)
            : route('ruang.store') }}"
        method="POST">

        @csrf

        @if($ruang->exists)
            @method('PUT')
        @endif

        <p>
            <label>Kode Ruang</label><br>
            <input type="text" name="kode"
                value="{{ old('kode', $ruang->kode) }}" required>
        </p>

        <p>
            <label>Nama Ruang</label><br>
            <input type="text" name="nama"
                value="{{ old('nama', $ruang->nama) }}" required>
        </p>

        <p>
            <label>Gedung</label><br>

            <select name="gedung_id" required>
                <option value="">Pilih Gedung</option>

                @foreach($gedungs as $gedung)
                    <option value="{{ $gedung->id }}"
                        {{ old('gedung_id', $ruang->gedung_id) == $gedung->id ? 'selected' : '' }}>
                        {{ $gedung->nama }}
                    </option>
                @endforeach
            </select>
        </p>

        <button type="submit">Simpan</button>

        <a href="{{ route('ruang.index') }}">Kembali</a>

    </form>

@endsection