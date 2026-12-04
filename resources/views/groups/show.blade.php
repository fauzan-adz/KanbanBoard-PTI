@extends('layouts.app')

@section('title', $group->name . ' - ' . config('app.name'))

@push('styles')
<style>
    .kanban-board-wrapper {
        display: flex;
        gap: 1rem;
        overflow-x: auto;
        align-items: flex-start;
        padding-bottom: 1rem;
        min-height: 65vh;
    }

    .kanban-column {
        min-width: 310px;
        max-width: 310px;
        background-color: #ffffff;
        border: 1px solid #cfe2ff;
        border-top: 4px solid #0d6efd;
        border-radius: 0.75rem;
        display: flex;
        flex-direction: column;
        max-height: 75vh;
    }

    .kanban-list-cards {
        min-height: 60px;
        overflow-y: auto;
        padding: 0.75rem;
        background-color: #f8f9fa;
        border-bottom-left-radius: 0.75rem;
        border-bottom-right-radius: 0.75rem;
    }

    .kanban-card {
        cursor: grab;
        transition: transform 0.12s ease, box-shadow 0.12s ease;
        border-left: 4px solid #0d6efd;
    }

    .kanban-card:hover {
        box-shadow: 0 0.35rem 0.75rem rgba(13, 110, 253, 0.12) !important;
    }

    .kanban-card:active {
        cursor: grabbing;
    }

    .kanban-card-ghost {
        opacity: 0.55;
        background-color: #fff3cd;
        border: 1px dashed #ffc107 !important;
    }

    .kanban-card-drag {
        transform: rotate(1.5deg);
    }

    .card-activity-log {
        font-size: 0.73rem;
        line-height: 1.3;
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    {{-- Header Board & Action Toolbar --}}
    <div class="card bg-white border-0 border-start border-4 border-primary shadow-sm mb-4">
        <div class="card-body py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('groups.index') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h1 class="h4 mb-0 fw-bold text-primary">{{ $group->name }}</h1>
                        <span class="badge {{ auth()->user()->isSuperAdmin() ? 'bg-warning text-dark' : 'bg-primary' }} text-uppercase">
                            {{ auth()->user()->isSuperAdmin() ? 'superadmin' : ($userGroupRole?->label() ?? 'member') }}
                        </span>
                    </div>
                    @if ($group->description)
                        <p class="text-muted small mb-0">{{ $group->description }}</p>
                    @endif
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                @can('createCard', $group)
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createCardModal">
                        <i class="bi bi-plus-circle text-warning me-1"></i> Buat Card
                    </button>
                @endcan

                @can('requestCard', $group)
                    <button type="button" class="btn btn-warning btn-sm fw-semibold text-dark" data-bs-toggle="modal" data-bs-target="#requestCardModal">
                        <i class="bi bi-send-plus me-1"></i> Ajukan Request Card
                    </button>
                @endcan

                @can('manageLists', $group)
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createListModal">
                        <i class="bi bi-layout-three-columns me-1"></i> Tambah List
                    </button>
                @endcan

                @can('manageCategories', $group)
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#manageCategoriesModal">
                        <i class="bi bi-tags me-1"></i> Kategori ({{ $group->categories->count() }})
                    </button>
                @endcan

                @can('manageMembers', $group)
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#manageMembersModal">
                        <i class="bi bi-people me-1"></i> Anggota ({{ $group->users->count() }})
                    </button>
                @endcan
            </div>
        </div>
    </div>

    {{-- Alert area for AJAX SortableJS errors --}}
    <div id="kanban-ajax-alert" class="alert alert-danger d-none" role="alert"></div>

    {{-- Pending Request Cards Queue --}}
    @if ($pendingCards->isNotEmpty())
        <div class="card border-warning shadow-sm mb-4">
            <div class="card-header bg-warning-subtle d-flex justify-content-between align-items-center py-2"
                 role="button"
                 data-bs-toggle="collapse"
                 data-bs-target="#pendingRequestsCollapse"
                 aria-expanded="true">
                <span class="fw-semibold text-dark">
                    <i class="bi bi-inbox-fill me-1"></i>
                    Antrean Request Card ({{ $pendingCards->count() }})
                </span>
                <small class="text-muted">Klik untuk buka/tutup</small>
            </div>
            <div id="pendingRequestsCollapse" class="collapse show">
                <div class="card-body p-3">
                    <div class="row g-3">
                        @foreach ($pendingCards as $pending)
                            <div class="col-12 col-md-6 col-xl-4">
                                <div class="border rounded p-3 bg-white h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                            <span class="fw-semibold">{{ $pending->title }}</span>
                                            @if ($pending->category)
                                                <span class="badge" style="background-color: {{ $pending->category->color }}">
                                                    {{ $pending->category->name }}
                                                </span>
                                            @endif
                                        </div>
                                        @if ($pending->description)
                                            <p class="text-muted small mb-2">{{ \Illuminate\Support\Str::limit($pending->description, 100) }}</p>
                                        @endif
                                        <div class="text-muted small mb-2">
                                            Diajukan oleh <strong>{{ '@' . ($pending->creator?->username ?? 'user') }}</strong>
                                            • {{ $pending->created_at?->format('d M H:i') }}
                                            @if ($pending->due_date)
                                                • Target: {{ $pending->due_date->format('d M Y') }}
                                            @endif
                                        </div>
                                    </div>

                                    @can('approveCard', $group)
                                        @if ($group->boardLists->isNotEmpty())
                                            <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                                                <form action="{{ route('groups.cards.approve', [$group, $pending]) }}" method="POST" class="d-flex gap-1 flex-grow-1">
                                                    @csrf
                                                    <select name="board_list_id" class="form-select form-select-sm" required>
                                                        @foreach ($group->boardLists as $listOption)
                                                            <option value="{{ $listOption->id }}">{{ $listOption->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <button type="submit" class="btn btn-sm btn-success text-nowrap">
                                                        <i class="bi bi-check-lg"></i> Approve
                                                    </button>
                                                </form>

                                                <form action="{{ route('groups.cards.reject', [$group, $pending]) }}" method="POST" onsubmit="return confirm('Tolak request card ini?')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-x-lg"></i> Reject
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <div class="text-danger small pt-2 border-top">
                                                Buat minimal 1 Board List terlebih dahulu untuk menyetujui card.
                                            </div>
                                        @endif
                                    @else
                                        <div class="pt-2 border-top">
                                            <span class="badge text-bg-warning">Menunggu Persetujuan Admin/Moderator</span>
                                        </div>
                                    @endcan
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Kanban Board Columns --}}
    @if ($group->boardLists->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-columns-gap display-5 text-muted mb-3 d-block"></i>
                <h5 class="fw-semibold">Papan Kanban masih kosong</h5>
                <p class="text-muted mb-0">
                    @can('manageLists', $group)
                        Klik <strong>Tambah List</strong> di kanan atas untuk membuat kolom pertama (misal: To Do, Sedang Dikerjakan, Selesai).
                    @else
                        Admin grup belum membuat kolom board pada grup ini.
                    @endcan
                </p>
            </div>
        </div>
    @else
        <div class="kanban-board-wrapper" id="kanban-board" data-group-id="{{ $group->id }}">
            @foreach ($group->boardLists as $list)
                <div class="kanban-column shadow-sm">
                    <div class="p-3 bg-white border-bottom d-flex justify-content-between align-items-center rounded-top">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <h6 class="fw-bold text-primary mb-0 text-truncate">{{ $list->name }}</h6>
                            <span class="badge rounded-pill text-bg-primary js-list-count">{{ $list->approvedCards->count() }}</span>
                        </div>

                        @can('manageLists', $group)
                            <div class="dropdown">
                                <button class="btn btn-sm btn-link text-dark p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <button type="button"
                                                class="dropdown-item"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editListModal"
                                                data-action="{{ route('groups.lists.update', [$group, $list]) }}"
                                                data-name="{{ $list->name }}">
                                            <i class="bi bi-pencil me-1"></i> Ubah Nama List
                                        </button>
                                    </li>
                                    <li>
                                        <form action="{{ route('groups.lists.destroy', [$group, $list]) }}" method="POST" onsubmit="return confirm('Hapus list {{ $list->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="bi bi-trash me-1"></i> Hapus List
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @endcan
                    </div>

                    <div class="kanban-list-cards d-flex flex-column gap-2" data-list-id="{{ $list->id }}">
                        @foreach ($list->approvedCards as $card)
                            <div class="card kanban-card border-0 shadow-sm js-open-card-detail"
                                 data-card-id="{{ $card->id }}"
                                 data-detail-url="{{ route('groups.cards.show', [$group, $card]) }}"
                                 style="{{ $card->category ? 'border-left-color: ' . $card->category->color . ' !important;' : '' }}">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                        @if ($card->category)
                                            <span class="badge" style="background-color: {{ $card->category->color }}">
                                                {{ $card->category->name }}
                                            </span>
                                        @else
                                            <span></span>
                                        @endif

                                        @can('deleteCard', $group)
                                            <form action="{{ route('groups.cards.destroy', [$group, $card]) }}"
                                                  method="POST"
                                                  onclick="event.stopPropagation()"
                                                  onsubmit="return confirm('Hapus card ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link btn-sm text-danger p-0" title="Hapus Card">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>

                                    <h6 class="fw-semibold mb-1 text-dark">{{ $card->title }}</h6>

                                    @if ($card->description)
                                        <p class="text-muted small mb-2">
                                            {{ \Illuminate\Support\Str::limit($card->description, 80) }}
                                        </p>
                                    @endif

                                    <div class="d-flex justify-content-between align-items-center text-muted small">
                                        <span>{{ '@' . ($card->creator?->username ?? 'user') }}</span>
                                        @if ($card->due_date)
                                            <span class="badge text-bg-light border">
                                                <i class="bi bi-calendar-event me-1"></i>{{ $card->due_date->format('d M') }}
                                            </span>
                                        @endif
                                    </div>

                                    <div class="card-activity-log text-muted border-top pt-2 mt-2 js-card-log">
                                        <i class="bi bi-clock-history me-1"></i>
                                        @if ($card->latestActivity)
                                            {{ $card->latestActivity->formattedSummary() }}
                                        @else
                                            Belum ada aktivitas
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

@include('groups.partials.modals-board')
@include('groups.partials.modals-admin')
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const boardEl = document.getElementById('kanban-board');
    const alertEl = document.getElementById('kanban-ajax-alert');

    const showBoardError = (message) => {
        if (!alertEl) return;
        alertEl.textContent = message;
        alertEl.classList.remove('d-none');
    };

    const hideBoardError = () => {
        if (!alertEl) return;
        alertEl.classList.add('d-none');
    };

    const updateColumnCount = (listContainer) => {
        const column = listContainer.closest('.kanban-column');
        const badge = column?.querySelector('.js-list-count');
        if (badge) {
            badge.textContent = listContainer.querySelectorAll('[data-card-id]').length;
        }
    };

    // 1. Initialize SortableJS for drag-and-drop across columns
    @can('moveCard', $group)
    if (boardEl && typeof window.Sortable !== 'undefined') {
        const groupId = boardEl.dataset.groupId;
        const listContainers = boardEl.querySelectorAll('.kanban-list-cards');

        listContainers.forEach((container) => {
            window.Sortable.create(container, {
                group: 'kanban-cards',
                animation: 150,
                ghostClass: 'kanban-card-ghost',
                dragClass: 'kanban-card-drag',
                onEnd: async (evt) => {
                    hideBoardError();

                    const cardEl = evt.item;
                    const cardId = cardEl.dataset.cardId;
                    const targetListEl = evt.to;
                    const sourceListEl = evt.from;
                    const targetListId = Number(targetListEl.dataset.listId);

                    const orderedCardIds = Array.from(targetListEl.querySelectorAll('[data-card-id]'))
                        .map((el) => Number(el.dataset.cardId));

                    updateColumnCount(sourceListEl);
                    updateColumnCount(targetListEl);

                    try {
                        const response = await fetch(`/groups/${groupId}/cards/${cardId}/move`, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            body: JSON.stringify({
                                board_list_id: targetListId,
                                ordered_card_ids: orderedCardIds,
                            }),
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            throw new Error(data.message || 'Gagal memindahkan card.');
                        }

                        if (data.moved_between_lists && data.latest_log) {
                            const logEl = cardEl.querySelector('.js-card-log');
                            if (logEl) {
                                logEl.innerHTML = '<i class="bi bi-clock-history me-1"></i>';
                                logEl.appendChild(document.createTextNode(' ' + data.latest_log));
                            }
                        }
                    } catch (err) {
                        // Revert DOM position on failure
                        const referenceNode = sourceListEl.children[evt.oldIndex] || null;
                        sourceListEl.insertBefore(cardEl, referenceNode);
                        updateColumnCount(sourceListEl);
                        updateColumnCount(targetListEl);
                        showBoardError(err.message || 'Terjadi kesalahan jaringan saat memindahkan card.');
                    }
                },
            });
        });
    }
    @endcan

    // 2. Modal Detail Log Card (AJAX Fetch)
    const cardDetailModalEl = document.getElementById('cardDetailModal');
    const cardDetailModal = cardDetailModalEl && window.bootstrap
        ? new window.bootstrap.Modal(cardDetailModalEl)
        : null;

    document.querySelectorAll('.js-open-card-detail').forEach((cardEl) => {
        cardEl.addEventListener('click', async () => {
            if (!cardDetailModal) return;

            const detailUrl = cardEl.dataset.detailUrl;
            const titleEl = document.getElementById('detailCardTitle');
            const metaEl = document.getElementById('detailCardMeta');
            const descEl = document.getElementById('detailCardDescription');
            const logsEl = document.getElementById('detailCardActivities');

            titleEl.textContent = 'Memuat...';
            metaEl.innerHTML = '';
            descEl.textContent = '';
            logsEl.innerHTML = '<li class="list-group-item text-muted">Memuat riwayat aktivitas...</li>';
            cardDetailModal.show();

            try {
                const response = await fetch(detailUrl, {
                    headers: { 'Accept': 'application/json' },
                });
                if (!response.ok) throw new Error('Gagal memuat detail card.');

                const card = await response.json();

                titleEl.textContent = card.title;
                descEl.textContent = card.description || 'Tidak ada deskripsi.';

                metaEl.innerHTML = '';
                const addMetaBadge = (text, classes, bgColor = null) => {
                    const span = document.createElement('span');
                    span.className = `badge ${classes}`;
                    if (bgColor) span.style.backgroundColor = bgColor;
                    span.textContent = text;
                    metaEl.appendChild(span);
                };

                addMetaBadge(card.board_list || '-', 'text-bg-secondary');
                if (card.category) {
                    addMetaBadge(card.category.name, '', card.category.color);
                }
                addMetaBadge(`Dibuat oleh @${card.creator?.username || 'user'}`, 'text-bg-light border');
                if (card.due_date) {
                    addMetaBadge(`Target: ${card.due_date}`, 'text-bg-light border');
                }

                if (!card.activities || card.activities.length === 0) {
                    logsEl.innerHTML = '<li class="list-group-item text-muted">Belum ada log aktivitas.</li>';
                    return;
                }

                logsEl.innerHTML = '';
                card.activities.forEach((act) => {
                    const li = document.createElement('li');
                    li.className = 'list-group-item d-flex justify-content-between align-items-start gap-2';

                    const leftDiv = document.createElement('div');
                    const descDiv = document.createElement('div');
                    descDiv.className = 'fw-semibold small';
                    descDiv.textContent = act.description;

                    const userDiv = document.createElement('div');
                    userDiv.className = 'text-muted';
                    userDiv.style.fontSize = '0.78rem';
                    userDiv.textContent = `oleh @${act.username}`;

                    leftDiv.appendChild(descDiv);
                    leftDiv.appendChild(userDiv);

                    const timeEl = document.createElement('small');
                    timeEl.className = 'text-muted text-nowrap';
                    timeEl.textContent = act.timestamp || '';

                    li.appendChild(leftDiv);
                    li.appendChild(timeEl);
                    logsEl.appendChild(li);
                });
            } catch (err) {
                titleEl.textContent = 'Error';
                logsEl.innerHTML = `<li class="list-group-item text-danger">${err.message}</li>`;
            }
        });
    });

    // 3. Populate Edit Board List Modal
    const editListModal = document.getElementById('editListModal');
    if (editListModal) {
        editListModal.addEventListener('show.bs.modal', (event) => {
            const button = event.relatedTarget;
            document.getElementById('editListForm').action = button.dataset.action;
            document.getElementById('editListName').value = button.dataset.name || '';
        });
    }
});
</script>
@endpush
