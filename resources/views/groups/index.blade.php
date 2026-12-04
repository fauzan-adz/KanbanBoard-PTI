@extends('layouts.app')

@section('title', 'Dashboard Grup - ' . config('app.name'))

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold text-primary">Dashboard Grup Kerja</h1>
            <p class="text-muted mb-0">Pilih grup operasional untuk membuka papan Kanban tertutup.</p>
        </div>

        @can('create', \App\Models\Group::class)
            <button type="button" class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#createGroupModal">
                <i class="bi bi-plus-lg text-warning me-1"></i> Buat Grup Baru
            </button>
        @endcan
    </div>

    @if ($groups->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-kanban display-4 text-muted mb-3 d-block"></i>
                <h5 class="fw-semibold">Belum ada grup yang tersedia</h5>
                <p class="text-muted mb-0">
                    @can('create', \App\Models\Group::class)
                        Klik tombol <strong>Buat Grup Baru</strong> untuk memulai operasional tim.
                    @else
                        Minta admin grup atau superadmin untuk mengundang username Anda (<code>{{ '@' . auth()->user()->username }}</code>).
                    @endcan
                </p>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($groups as $group)
                @php
                    $isSuperAdmin = auth()->user()->isSuperAdmin();
                    $groupRole = $isSuperAdmin ? null : auth()->user()->groupRole($group);
                    $roleLabel = $isSuperAdmin ? 'superadmin' : ($groupRole?->label() ?? 'member');
                    $roleBadgeClass = $isSuperAdmin ? 'bg-warning text-dark' : ($groupRole?->badgeClass() ?? 'bg-secondary');
                @endphp

                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card h-100 bg-white border-0 border-top border-4 border-primary shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <h5 class="card-title fw-bold text-primary mb-0">{{ $group->name }}</h5>
                                <span class="badge {{ $roleBadgeClass }} text-uppercase">{{ $roleLabel }}</span>
                            </div>

                            <p class="card-text text-muted small flex-grow-1">
                                {{ $group->description ?: 'Tidak ada deskripsi grup.' }}
                            </p>

                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle">
                                    <i class="bi bi-people me-1"></i> {{ $group->users_count }} Anggota
                                </span>
                                <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle">
                                    <i class="bi bi-layout-three-columns me-1"></i> {{ $group->board_lists_count }} List
                                </span>
                                <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle">
                                    <i class="bi bi-card-checklist me-1"></i> {{ $group->approved_cards_count }} Card
                                </span>
                                @if ($group->pending_cards_count > 0)
                                    <span class="badge rounded-pill text-bg-warning">
                                        <i class="bi bi-hourglass-split me-1"></i> {{ $group->pending_cards_count }} Pending
                                    </span>
                                @endif
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <a href="{{ route('groups.show', $group) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-kanban text-warning me-1"></i> Buka Board
                                </a>

                                <div class="d-flex gap-1">
                                    @can('update', $group)
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editGroupModal"
                                                data-action="{{ route('groups.update', $group) }}"
                                                data-name="{{ $group->name }}"
                                                data-description="{{ $group->description }}"
                                                title="Edit Grup">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                    @endcan

                                    @can('delete', $group)
                                        <form action="{{ route('groups.destroy', $group) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus grup {{ $group->name }} beserta seluruh board dan card?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Grup">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

@can('create', \App\Models\Group::class)
<div class="modal fade" id="createGroupModal" tabindex="-1" aria-labelledby="createGroupModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('groups.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-primary text-white border-bottom border-3 border-warning">
                <h5 class="modal-title fw-bold" id="createGroupModalLabel">Buat Grup Operasional Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="createGroupName" class="form-label fw-semibold">Nama Grup</label>
                    <input type="text" class="form-control" id="createGroupName" name="name" placeholder="Contoh: Operasional Toko Pusat" required>
                </div>
                <div class="mb-0">
                    <label for="createGroupDesc" class="form-label fw-semibold">Deskripsi</label>
                    <textarea class="form-control" id="createGroupDesc" name="description" rows="3" placeholder="Keterangan singkat ruang lingkup grup..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Grup</button>
            </div>
        </form>
    </div>
</div>
@endcan

<div class="modal fade" id="editGroupModal" tabindex="-1" aria-labelledby="editGroupModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editGroupForm" method="POST" class="modal-content">
            @csrf
            @method('PATCH')
            <div class="modal-header bg-primary text-white border-bottom border-3 border-warning">
                <h5 class="modal-title fw-bold" id="editGroupModalLabel">Edit Informasi Grup</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="editGroupName" class="form-label fw-semibold">Nama Grup</label>
                    <input type="text" class="form-control" id="editGroupName" name="name" required>
                </div>
                <div class="mb-0">
                    <label for="editGroupDesc" class="form-label fw-semibold">Deskripsi</label>
                    <textarea class="form-control" id="editGroupDesc" name="description" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Perbarui Grup</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const editGroupModal = document.getElementById('editGroupModal');
    if (editGroupModal) {
        editGroupModal.addEventListener('show.bs.modal', (event) => {
            const button = event.relatedTarget;
            document.getElementById('editGroupForm').action = button.dataset.action;
            document.getElementById('editGroupName').value = button.dataset.name || '';
            document.getElementById('editGroupDesc').value = button.dataset.description || '';
        });
    }
});
</script>
@endpush
