@extends('layouts.app')

@section('title','Detail Tugas')
@section('page-title','Detail Tugas')

@section('content')

<a href="{{ route('tasks.index') }}" class="back-link">
    <i class="bi bi-arrow-left"></i>
    Kembali ke Dashboard
</a>

<div class="page-heading">

<div class="page-title">

{{ $task->title }}

<small>
Detail lengkap tugas
</small>

</div>

<div style="
display:flex;
gap:8px;
flex-wrap:wrap;
">

<a href="{{ route('tasks.edit',$task) }}"
class="btn-main">

<i class="bi bi-pencil"></i>

Edit

</a>


<button
onclick="doDelete({{ $task->id }})"
class="btn-danger">

<i class="bi bi-trash3"></i>

Hapus

</button>

</div>

</div>



<div style="max-width:700px">

<div class="panel">


<div class="panel-head">

<div class="panel-title">

<i class="bi bi-file-earmark-text"></i>

Informasi Tugas

</div>

<span
style="
font-size:.75rem;
color:var(--tx-ghost)
">

ID #{{ $task->id }}

</span>

</div>




<div
style="
padding:20px;
">

<!-- Judul -->

<div class="detail-item">

<div class="dk">

Judul

</div>

<div class="dv">

{{ $task->title }}

</div>

</div>



<!-- Deskripsi -->

<div class="detail-item">

<div class="dk">

Deskripsi

</div>

<div class="dv">

@if($task->description)

{!! nl2br(e($task->description)) !!}

@else

<span
style="
color:var(--tx-ghost)
">

Tidak ada deskripsi

</span>

@endif

</div>

</div>



<!-- Status -->

<div class="detail-item">

<div class="dk">

Status

</div>

<div class="dv">

<span class="badge b-{{ $task->status }}">

{{ $task->status_label }}

</span>

</div>

</div>




<!-- Prioritas -->

<div class="detail-item">

<div class="dk">

Prioritas

</div>

<div class="dv">

<span class="badge bp-{{ $task->prioritas }}">

{{ $task->prioritas_label }}

</span>

</div>

</div>




<!-- Kategori -->

<div class="detail-item">

<div class="dk">

Kategori

</div>

<div class="dv">

@if($task->kategori)

<span class="ktag">

{{ $task->kategori }}

</span>

@else

<span style="
color:var(--tx-ghost)
">

-

</span>

@endif

</div>

</div>




<!-- Tenggat -->

<div class="detail-item">

<div class="dk">

Tenggat

</div>

<div class="dv">

@if($task->tenggat)

@if($task->terlambat)

<span class="late">

<i class="bi bi-exclamation-triangle"></i>

{{ $task->tenggat->isoFormat('D MMMM Y') }}

(Terlambat)

</span>

@else

{{ $task->tenggat->isoFormat('D MMMM Y') }}

@endif

@else

<span
style="
color:var(--tx-ghost)
">

Tidak ada tenggat

</span>

@endif

</div>

</div>




<!-- Dokumen -->

<div class="detail-item">

<div class="dk">

Dokumen

</div>

<div class="dv">

@if($task->file)

<a href="{{ asset('storage/'.$task->file) }}"
download
class="btn-main">

<i class="bi bi-download"></i>

Unduh Dokumen

</a>

<div
style="
margin-top:8px;
font-size:.8rem;
color:gray;
">

Dokumen berhasil diupload

</div>

@else

<span
style="
color:var(--tx-ghost)
">

Belum ada file

</span>

@endif

</div>

</div>




<!-- Dibuat -->

<div class="detail-item">

<div class="dk">

Dibuat

</div>

<div class="dv">

{{ $task->created_at->isoFormat('D MMMM Y HH:mm') }}

</div>

</div>




<!-- Diperbarui -->

<div class="detail-item">

<div class="dk">

Diperbarui

</div>

<div class="dv">

{{ $task->updated_at->isoFormat('D MMMM Y HH:mm') }}

</div>

</div>

</div>



<!-- Footer -->

<div
style="
padding:20px;
border-top:1px solid #ddd;
display:flex;
gap:10px;
background:#fafafa;
">

<a href="{{ route('tasks.edit',$task) }}"
class="btn-main">

<i class="bi bi-pencil"></i>

Edit Tugas

</a>


<button
onclick="doDelete({{ $task->id }})"
class="btn-danger">

<i class="bi bi-trash"></i>

Hapus

</button>


<a href="{{ route('tasks.index') }}"
class="btn-sec"
style="margin-left:auto">

Dashboard

</a>

</div>


</div>

</div>




<form
id="df-{{ $task->id }}"
method="POST"
action="{{ route('tasks.destroy',$task) }}"
style="display:none">

@csrf

@method('DELETE')

</form>


@endsection



@push('scripts')

<script>

function doDelete(id)
{
let konfirmasi=confirm(
'Tugas akan dihapus permanen. Lanjutkan?'
);

if(konfirmasi)
{
document
.getElementById(
'df-'+id
)
.submit();
}
}

</script>

@endpush