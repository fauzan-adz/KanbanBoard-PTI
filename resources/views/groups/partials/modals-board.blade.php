{{-- Modal Buat Card Langsung (Admin & Moderator) --}}
@can('createCard', $group)
<div class="modal fade" id="createCardModal" tabindex="-1" aria-labelledby="createCardModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('groups.cards.store', $group) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-primary text-white border-bottom border-3 border-warning">
                <h5 class="modal-title fw-bold" id="createCardModalLabel">Buat Card Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="createCardTitle" class="form-label fw-semibold">Judul Card</label>
                    <input type="text" class="form-control" id="createCardTitle" name="title" required>
                </div>

                <div class="mb-3">
                    <label for="createCardList" class="form-label fw-semibold">Pilih Board List</label>
                    <select class="form-select" id="createCardList" name="board_list_id" required>
                        @foreach ($group->boardLists as $listOption)
                            <option value="{{ $listOption->id }}">{{ $listOption->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="createCardCategory" class="form-label fw-semibold">Kategori (Opsional)</label>
                        <select class="form-select" id="createCardCategory" name="category_id">
                            <option value="">-- Tanpa Kategori --</option>
                            @foreach ($group->categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="createCardDueDate" class="form-label fw-semibold">Target Tanggal</label>
                        <input type="date" class="form-control" id="createCardDueDate" name="due_date">
                    </div>
                </div>

                <div class="mb-0">
                    <label for="createCardDesc" class="form-label fw-semibold">Deskripsi</label>
                    <textarea class="form-control" id="createCardDesc" name="description" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" {{ $group->boardLists->isEmpty() ? 'disabled' : '' }}>
                    Simpan Card
                </button>
            </div>
        </form>
    </div>
</div>
@endcan

{{-- Modal Request Card (Generic User / Member) --}}
@can('requestCard', $group)
<div class="modal fade" id="requestCardModal" tabindex="-1" aria-labelledby="requestCardModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('groups.cards.request', $group) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-warning-subtle">
                <h5 class="modal-title fw-bold" id="requestCardModalLabel">
                    <i class="bi bi-send-plus me-1"></i> Ajukan Request Card
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info small py-2">
                    Request card akan berstatus <strong>pending</strong> hingga disetujui dan ditempatkan ke kolom oleh Admin/Moderator.
                </div>

                <div class="mb-3">
                    <label for="requestCardTitle" class="form-label fw-semibold">Judul Tugas / Request</label>
                    <input type="text" class="form-control" id="requestCardTitle" name="title" placeholder="Contoh: Restock Kertas Struk Kasir" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="requestCardCategory" class="form-label fw-semibold">Kategori</label>
                        <select class="form-select" id="requestCardCategory" name="category_id">
                            <option value="">-- Tanpa Kategori --</option>
                            @foreach ($group->categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="requestCardDueDate" class="form-label fw-semibold">Target Tanggal</label>
                        <input type="date" class="form-control" id="requestCardDueDate" name="due_date">
                    </div>
                </div>

                <div class="mb-0">
                    <label for="requestCardDesc" class="form-label fw-semibold">Keterangan / Detail Kebutuhan</label>
                    <textarea class="form-control" id="requestCardDesc" name="description" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning">Kirim Request</button>
            </div>
        </form>
    </div>
</div>
@endcan

{{-- Modal Detail & Riwayat Log Aktivitas Card --}}
<div class="modal fade" id="cardDetailModal" tabindex="-1" aria-labelledby="detailCardTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white border-bottom border-3 border-warning">
                <h5 class="modal-title fw-bold" id="detailCardTitle">Detail Card</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="detailCardMeta" class="d-flex flex-wrap gap-2 mb-3"></div>

                <div class="mb-4">
                    <h6 class="fw-semibold text-muted small text-uppercase">Deskripsi</h6>
                    <p id="detailCardDescription" class="mb-0" style="white-space: pre-line;"></p>
                </div>

                <div>
                    <h6 class="fw-semibold text-muted small text-uppercase mb-2">
                        <i class="bi bi-clock-history me-1"></i> Riwayat Log Aktivitas
                    </h6>
                    <ul id="detailCardActivities" class="list-group list-group-flush border rounded"></ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
