@extends('layouts.app')
@section('title','Dashboard')
@section('page-title','Dashboard Tugas')

@section('content')

<!-- Heading -->
<div class="page-heading">
  <div class="page-title">
    Semua Tugas
    <small>Kelola dan pantau seluruh tugas Anda dari satu tempat.</small>
  </div>
  <a href="{{ route('tasks.create') }}" class="btn-main">
    <i class="bi bi-plus-lg"></i> Tugas Baru
  </a>
</div>

<!-- Stat Cards -->
<div class="stats-grid">
  <div class="stat s-total">
    <div class="stat-orb"></div>
    <div class="stat-ico"><i class="bi bi-list-task"></i></div>
    <div class="stat-n">{{ $stats['total'] }}</div>
    <div class="stat-lbl">Total Tugas</div>
  </div>
  <div class="stat s-belum">
    <div class="stat-orb"></div>
    <div class="stat-ico"><i class="bi bi-hourglass-split"></i></div>
    <div class="stat-n">{{ $stats['belum'] }}</div>
    <div class="stat-lbl">Belum Mulai</div>
  </div>
  <div class="stat s-proses">
    <div class="stat-orb"></div>
    <div class="stat-ico"><i class="bi bi-arrow-repeat"></i></div>
    <div class="stat-n">{{ $stats['proses'] }}</div>
    <div class="stat-lbl">Dalam Proses</div>
  </div>
  <div class="stat s-selesai">
    <div class="stat-orb"></div>
    <div class="stat-ico"><i class="bi bi-check2-all"></i></div>
    <div class="stat-n">{{ $stats['selesai'] }}</div>
    <div class="stat-lbl">Selesai</div>
  </div>
</div>

<!-- Table Panel -->
<div class="panel">

  <div class="panel-head">
    <div class="panel-title">
      <i class="bi bi-table"></i> Daftar Tugas
    </div>
    <span style="font-size:.75rem; color:var(--tx-ghost);">
      {{ $tasks->total() }} tugas ditemukan
    </span>
  </div>

  <!-- Filter Bar -->
  <form method="GET" action="{{ route('tasks.index') }}">
    <div class="filter-bar">
      <input type="text"
             name="search"
             class="filter-input"
             placeholder="Cari judul, deskripsi, kategori…"
             value="{{ $filters['search'] ?? '' }}">

      <select name="status" class="filter-sel">
        <option value="">Semua Status</option>
        <option value="belum"   {{ ($filters['status'] ?? '') === 'belum'   ? 'selected' : '' }}>⏳ Belum Mulai</option>
        <option value="proses"  {{ ($filters['status'] ?? '') === 'proses'  ? 'selected' : '' }}>🔄 Dalam Proses</option>
        <option value="selesai" {{ ($filters['status'] ?? '') === 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
      </select>

      <select name="prioritas" class="filter-sel">
        <option value="">Semua Prioritas</option>
        <option value="rendah" {{ ($filters['prioritas'] ?? '') === 'rendah' ? 'selected' : '' }}>🟢 Rendah</option>
        <option value="sedang" {{ ($filters['prioritas'] ?? '') === 'sedang' ? 'selected' : '' }}>🟡 Sedang</option>
        <option value="tinggi" {{ ($filters['prioritas'] ?? '') === 'tinggi' ? 'selected' : '' }}>🔴 Tinggi</option>
      </select>

      <button type="submit" class="filter-btn primary">
        <i class="bi bi-search" style="margin-right:5px;"></i> Filter
      </button>

      @if(array_filter($filters))
        <a href="{{ route('tasks.index') }}" class="filter-btn ghost">
          <i class="bi bi-x-lg" style="margin-right:4px;"></i> Reset
        </a>
      @endif
    </div>
  </form>

  <!-- Table -->
  @if($tasks->isEmpty())
    <div class="empty">
      <div class="empty-ico"><i class="bi bi-inbox"></i></div>
      <h6>Belum ada tugas</h6>
      <p>Mulai tambah tugas pertama Anda sekarang.</p>
      <a href="{{ route('tasks.create') }}" class="btn-main">
        <i class="bi bi-plus-lg"></i> Tambah Tugas
      </a>
    </div>
  @else
    <div style="overflow-x:auto;">
      <table class="tbl">
        <thead>
          <tr>
            <th style="width:40px;">#</th>
            <th>Tugas</th>
            <th>Kategori</th>
            <th>Prioritas</th>
            <th>Status</th>
            <th>Tenggat</th>
            <th style="text-align:center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($tasks as $i => $t)
          <tr>
            <td style="color:var(--tx-ghost);font-size:.78rem;">
              {{ $tasks->firstItem() + $i }}
            </td>
            <td>
              <div class="t-title">{{ $t->title }}</div>
              @if($t->description)
              <div class="t-meta">
                {{ \Illuminate\Support\Str::limit($t->description, 60) }}
              </div>
              @endif
            </td>
            <td>
              @if($t->kategori)
                <span class="ktag">{{ $t->kategori }}</span>
              @else
                <span style="color:var(--tx-ghost);">—</span>
              @endif
            </td>
            <td>
              <span class="badge bp-{{ $t->prioritas }}">{{ $t->prioritas_label }}</span>
            </td>
            <td>
              <span class="badge b-{{ $t->status }}">{{ $t->status_label }}</span>
            </td>
            <td style="font-size:.82rem; color:var(--tx-soft);">
              @if($t->tenggat)
                @if($t->terlambat)
                  <span class="late">
                    <i class="bi bi-exclamation-triangle"></i>
                    {{ $t->tenggat->format('d M Y') }}
                  </span>
                @else
                  {{ $t->tenggat->format('d M Y') }}
                @endif
              @else
                <span style="color:var(--tx-ghost);">—</span>
              @endif
            </td>
           <td>
    <div class="acts" style="justify-content:center; gap:5px;">

        <!-- Detail -->
        <a href="{{ route('tasks.show', $t) }}"
           class="act-btn act-view"
           title="Lihat Detail">
            <i class="bi bi-eye"></i>
        </a>

        <!-- Edit -->
        <a href="{{ route('tasks.edit', $t) }}"
           class="act-btn act-edit"
           title="Edit">
            <i class="bi bi-pencil"></i>
        </a>

        <!-- Download File -->
        @if($t->file)
        <a href="{{ asset('storage/'.$t->file) }}"
           class="act-btn"
           title="Unduh File"
           download
           style="background:#0d6efd;color:white;">
            <i class="bi bi-download"></i>
        </a>
        @endif

        <!-- Hapus -->
        <button onclick="doDelete({{ $t->id }})"
                class="act-btn act-delete"
                title="Hapus">
            <i class="bi bi-trash3"></i>
        </button>

        <form id="df-{{ $t->id }}"
              action="{{ route('tasks.destroy', $t) }}"
              method="POST"
              style="display:none;">
            @csrf
            @method('DELETE')
        </form>

    </div>
</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    @if($tasks->hasPages())
    <div class="pagi">
      <span>
        Menampilkan {{ $tasks->firstItem() }}–{{ $tasks->lastItem() }}
        dari {{ $tasks->total() }} tugas
      </span>
      <div>{{ $tasks->links() }}</div>
    </div>
    @endif

  @endif
</div><!-- /panel -->

@endsection

@push('scripts')
<script>
function doDelete(id) {
  if (confirm('Hapus tugas ini secara permanen?')) {
    document.getElementById('df-' + id).submit();
  }
}
</script>
@endpush
