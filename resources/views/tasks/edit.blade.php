@extends('layouts.app')
@section('title','Edit Tugas')
@section('page-title','Edit Tugas')

@section('content')

<a href="{{ route('tasks.show', $task) }}" class="back-link">
  <i class="bi bi-arrow-left"></i> Kembali ke Detail
</a>

<div class="page-heading">
  <div class="page-title">
    Edit Tugas
    <small>Perbarui informasi tugas sesuai kebutuhan.</small>
  </div>
  <span style="font-size:.75rem; color:var(--tx-ghost);">ID #{{ $task->id }}</span>
</div>

<div style="max-width:680px;">
  <div class="panel">
    <div class="panel-head">
      <div class="panel-title">
        <i class="bi bi-pencil-square"></i> Form Edit Tugas
      </div>
    </div>

    <div class="panel-body">
    <form method="POST" action="{{ route('tasks.update', $task) }}" enctype="multipart/form-data">        @csrf
        @method('PUT')

        <!-- Judul -->
        <div class="form-row">
          <label class="flabel">Judul Tugas <span class="req">*</span></label>
          <input type="text"
                 name="judul"
                 class="finput"
                 value="{{ old('judul', $task->title) }}"
                 required autofocus>
          @error('judul')
            <div class="ferror"><i class="bi bi-x-circle"></i> {{ $message }}</div>
          @enderror
        </div>

        <!-- Deskripsi -->
        <div class="form-row">
          <label class="flabel">Deskripsi</label>
          <textarea name="deskripsi"
                    class="ftextarea">{{ old('deskripsi', $task->deskripsi) }}</textarea>
        </div>

        <!-- Prioritas + Status -->
        <div class="form-row grid-2">
          <div>
            <label class="flabel">Prioritas <span class="req">*</span></label>
            <select name="prioritas" class="fselect" required>
              <option value="rendah" {{ old('prioritas', $task->prioritas) === 'rendah' ? 'selected' : '' }}>🟢 Rendah</option>
              <option value="sedang" {{ old('prioritas', $task->prioritas) === 'sedang' ? 'selected' : '' }}>🟡 Sedang</option>
              <option value="tinggi" {{ old('prioritas', $task->prioritas) === 'tinggi' ? 'selected' : '' }}>🔴 Tinggi</option>
            </select>
          </div>

          <div>
            <label class="flabel">Status <span class="req">*</span></label>
            <select name="status" class="fselect" required>
              <option value="belum"   {{ old('status', $task->status) === 'belum'   ? 'selected' : '' }}>⏳ Belum Mulai</option>
              <option value="proses"  {{ old('status', $task->status) === 'proses'  ? 'selected' : '' }}>🔄 Dalam Proses</option>
              <option value="selesai" {{ old('status', $task->status) === 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
            </select>
          </div>
        </div>

        <!-- Tenggat + Kategori -->
        <div class="form-row grid-2">
          <div>
            <label class="flabel">Tenggat Waktu</label>
            <input type="date" name="tenggat" class="finput"
                   value="{{ old('tenggat', $task->tenggat?->format('Y-m-d')) }}">
          </div>

          <div>
            <label class="flabel">Kategori</label>
            <input type="text" name="kategori" class="finput"
                   placeholder="Kuliah, Pekerjaan, Pribadi…"
                   value="{{ old('kategori', $task->kategori) }}">
          </div>
        </div>

        <!-- Upload File -->
<div class="form-row">
    <label class="flabel">File Tugas</label>

    @if($task->file)
        <div style="margin-bottom:10px;">
            File saat ini:
            <a href="{{ asset('storage/'.$task->file) }}" target="_blank">
                Lihat File
            </a>
        </div>
    @endif

    <input type="file" 
           name="file" 
           class="finput">

    @error('file')
        <div class="ferror">
            <i class="bi bi-x-circle"></i> {{ $message }}
        </div>
    @enderror
</div>

        <hr class="divider">

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
          <button type="submit" class="btn-main">
            <i class="bi bi-floppy"></i> Perbarui Tugas
          </button>
          <a href="{{ route('tasks.show', $task) }}" class="btn-sec">Batal</a>
        </div>

      </form>
    </div>
  </div>
</div>

@endsection
