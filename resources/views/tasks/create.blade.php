@extends('layouts.app')

@section('title','Tambah Tugas')
@section('page-title','Tambah Tugas')

@section('content')

<a href="{{ route('tasks.index') }}" class="back-link">
    <i class="bi bi-arrow-left"></i>
    Kembali ke Dashboard
</a>

<div class="page-heading">
    <div class="page-title">
        Tambah Tugas Baru
        <small>
            Isi form di bawah untuk mencatat tugas baru Anda
        </small>
    </div>
</div>

<div style="max-width:680px;">

<div class="panel">

<div class="panel-head">
<div class="panel-title">
<i class="bi bi-plus-circle"></i>
Form Tugas
</div>
</div>

<div class="panel-body">

<form method="POST"
      action="{{ route('tasks.store') }}"
      enctype="multipart/form-data">

@csrf

<!-- Judul -->

<div class="form-row">

<label class="flabel">
Judul Tugas
<span class="req">*</span>
</label>

<input type="text"
       name="judul"
       class="finput"
       placeholder="Masukkan judul tugas..."
       value="{{ old('judul') }}"
       required>

@error('judul')
<div class="ferror">
<i class="bi bi-x-circle"></i>
{{ $message }}
</div>
@enderror

</div>


<!-- Deskripsi -->

<div class="form-row">

<label class="flabel">
Deskripsi
</label>

<textarea name="deskripsi"
          class="ftextarea"
          placeholder="Tuliskan detail tugas...">{{ old('deskripsi') }}</textarea>

@error('deskripsi')
<div class="ferror">
<i class="bi bi-x-circle"></i>
{{ $message }}
</div>
@enderror

</div>


<!-- Prioritas + Status -->

<div class="form-row grid-2">

<div>

<label class="flabel">
Prioritas
<span class="req">*</span>
</label>

<select name="prioritas"
        class="fselect"
        required>

<option value="">— Pilih —</option>

<option value="rendah"
{{ old('prioritas')=='rendah'?'selected':'' }}>
🟢 Rendah
</option>

<option value="sedang"
{{ old('prioritas')=='sedang'?'selected':'' }}>
🟡 Sedang
</option>

<option value="tinggi"
{{ old('prioritas')=='tinggi'?'selected':'' }}>
🔴 Tinggi
</option>

</select>

</div>


<div>

<label class="flabel">
Status
<span class="req">*</span>
</label>

<select name="status"
        id="status"
        class="fselect"
        required>

<option value="">— Pilih —</option>

<option value="belum"
{{ old('status')=='belum'?'selected':'' }}>
⏳ Belum Mulai
</option>

<option value="proses"
{{ old('status')=='proses'?'selected':'' }}>
🔄 Dalam Proses
</option>

<option value="selesai"
{{ old('status')=='selesai'?'selected':'' }}>
✅ Selesai
</option>

</select>

</div>

</div>


<!-- Tenggat + Kategori -->

<div class="form-row grid-2">

<div>

<label class="flabel">
Tenggat
</label>

<input type="date"
       name="tenggat"
       class="finput"
       value="{{ old('tenggat') }}">

</div>


<div>

<label class="flabel">
Kategori
</label>

<input type="text"
       name="kategori"
       class="finput"
       placeholder="Kuliah/Pekerjaan"
       value="{{ old('kategori') }}">

</div>

</div>


<!-- Upload Dokumen -->

<div class="form-row"
     id="uploadBox"
     style="display:none">

<label class="flabel">
Upload Dokumen Tugas
</label>

<input type="file"
       name="file"
       class="finput"
       accept=".pdf,.doc,.docx,.zip,.jpg,.png">

<div class="fhint">
Muncul hanya jika status = selesai
</div>

@error('file')

<div class="ferror">

<i class="bi bi-x-circle"></i>

{{ $message }}

</div>

@enderror

</div>


<hr class="divider">


<div style="display:flex;gap:10px;">

<button type="submit"
        class="btn-main">

<i class="bi bi-floppy"></i>

Simpan Tugas

</button>


<a href="{{ route('tasks.index') }}"
   class="btn-sec">

Batal

</a>

</div>

</form>

</div>

</div>

</div>


<script>

document.addEventListener(
'DOMContentLoaded',

function(){

const status=
document.getElementById(
'status'
);

const upload=
document.getElementById(
'uploadBox'
);

function tampilUpload(){

if(
status.value==="selesai"
){

upload.style.display='block';

}else{

upload.style.display='none';

}

}

tampilUpload();

status.addEventListener(
'change',
tampilUpload
);

});

</script>

@endsection