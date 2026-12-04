{{-- Modal Tambah & Edit Board List (Admin) --}}
@can('manageLists', $group)
<div class="modal fade" id="createListModal" tabindex="-1" aria-labelledby="createListModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('groups.lists.store', $group) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-primary text-white border-bottom border-3 border-warning">
                <h5 class="modal-title fw-bold" id="createListModalLabel">Tambah Board List</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label for="createListName" class="form-label fw-semibold">Nama Kolom / List</label>
                <input type="text" class="form-control" id="createListName" name="name" placeholder="Contoh: Sedang Dikerjakan" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Tambah List</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="editListModal" tabindex="-1" aria-labelledby="editListModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editListForm" method="POST" class="modal-content">
            @csrf
            @method('PATCH')
            <div class="modal-header bg-primary text-white border-bottom border-3 border-warning">
                <h5 class="modal-title fw-bold" id="editListModalLabel">Ubah Nama Board List</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label for="editListName" class="form-label fw-semibold">Nama Kolom / List</label>
                <input type="text" class="form-control" id="editListName" name="name" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endcan

{{-- Modal Kelola Kategori (Admin) --}}
@can('manageCategories', $group)
<div class="modal fade" id="manageCategoriesModal" tabindex="-1" aria-labelledby="manageCategoriesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white border-bottom border-3 border-warning">
                <h5 class="modal-title fw-bold" id="manageCategoriesModalLabel">Kelola Kategori Grup</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('groups.categories.store', $group) }}" method="POST" class="row g-2 align-items-end mb-4 pb-3 border-bottom">
                    @csrf
                    <div class="col-sm-6">
                        <label for="newCategoryName" class="form-label fw-semibold small">Nama Kategori Baru</label>
                        <input type="text" class="form-control form-control-sm" id="newCategoryName" name="name" placeholder="Contoh: Urgent" required>
                    </div>
                    <div class="col-sm-3">
                        <label for="newCategoryColor" class="form-label fw-semibold small">Warna Label</label>
                        <input type="color" class="form-control form-control-color form-control-sm w-100" id="newCategoryColor" name="color" value="#0d6efd" required>
                    </div>
                    <div class="col-sm-3">
                        <button type="submit" class="btn btn-sm btn-primary w-100">
                            <i class="bi bi-plus-lg me-1"></i> Tambah
                        </button>
                    </div>
                </form>

                @if ($group->categories->isEmpty())
                    <p class="text-muted text-center mb-0">Belum ada kategori di grup ini.</p>
                @else
                    <div class="list-group">
                        @foreach ($group->categories as $category)
                            <div class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <form action="{{ route('groups.categories.update', [$group, $category]) }}" method="POST" class="d-flex align-items-center gap-2 flex-grow-1">
                                    @csrf
                                    @method('PATCH')
                                    <input type="color" name="color" value="{{ $category->color }}" class="form-control form-control-color form-control-sm" required>
                                    <input type="text" name="name" value="{{ $category->name }}" class="form-control form-control-sm" required>
                                    <button type="submit" class="btn btn-sm btn-outline-primary text-nowrap">Simpan</button>
                                </form>

                                <form action="{{ route('groups.categories.destroy', [$group, $category]) }}" method="POST" onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endcan

{{-- Modal Kelola Anggota Grup (Admin) --}}
@can('manageMembers', $group)
<div class="modal fade" id="manageMembersModal" tabindex="-1" aria-labelledby="manageMembersModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white border-bottom border-3 border-warning">
                <h5 class="modal-title fw-bold" id="manageMembersModalLabel">Kelola Anggota Grup</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('groups.members.store', $group) }}" method="POST" class="row g-2 align-items-end mb-4 pb-3 border-bottom">
                    @csrf
                    <div class="col-sm-5">
                        <label for="inviteUsername" class="form-label fw-semibold small">Undang via Username</label>
                        <input type="text" class="form-control form-control-sm" id="inviteUsername" name="username" placeholder="username (tanpa @)" required>
                    </div>
                    <div class="col-sm-4">
                        <label for="inviteRole" class="form-label fw-semibold small">Role di Grup</label>
                        <select class="form-select form-select-sm" id="inviteRole" name="role" required>
                            <option value="{{ \App\Enums\GroupRole::GenericUser->value }}">{{ \App\Enums\GroupRole::GenericUser->label() }}</option>
                            <option value="{{ \App\Enums\GroupRole::Moderator->value }}">{{ \App\Enums\GroupRole::Moderator->label() }}</option>
                            <option value="{{ \App\Enums\GroupRole::Admin->value }}">{{ \App\Enums\GroupRole::Admin->label() }}</option>
                        </select>
                    </div>
                    <div class="col-sm-3">
                        <button type="submit" class="btn btn-sm btn-primary w-100">
                            <i class="bi bi-person-plus me-1"></i> Undang
                        </button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($group->users as $member)
                                <tr>
                                    <td class="fw-semibold">{{ $member->name }}</td>
                                    <td><code>{{ '@' . $member->username }}</code></td>
                                    <td>
                                        <form action="{{ route('groups.members.update', [$group, $member]) }}" method="POST" class="d-flex gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                                                @foreach (\App\Enums\GroupRole::cases() as $roleOption)
                                                    <option value="{{ $roleOption->value }}" {{ $member->pivot->role === $roleOption ? 'selected' : '' }}>
                                                        {{ $roleOption->label() }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </td>
                                    <td class="text-end">
                                        <form action="{{ route('groups.members.destroy', [$group, $member]) }}" method="POST" onsubmit="return confirm('Keluarkan @{{ $member->username }} dari grup?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Keluarkan">
                                                <i class="bi bi-person-x"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endcan
