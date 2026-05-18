@extends('layouts.app')

@section('title', 'Staff Management')
@section('header_title', 'Staff Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <form method="GET" action="{{ route('staffManagement') }}">
        <div class="search-box">
            <input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}" style="width: 300px; border-radius: 10px;">
        </div>
    </form>
    <button class="btn btn-dark" style="border-radius: 10px;" data-bs-toggle="modal" data-bs-target="#modalAddUser">
        <i class="fas fa-user-plus"></i> Add User
    </button>
</div>

<form id="bulkDeleteForm" method="POST" action="{{ route('bulkDeleteStaff') }}">
    @csrf
    <div class="card overflow-hidden">
        <table class="table table-hover m-0">
            <thead class="table-primary" style="background-color: var(--primary-purple) !important; color: white;">
                <tr>
                    <th class="ps-4"><input type="checkbox" class="form-check-input" id="checkAll"></th>
                    <th>FULL NAME</th>
                    <th>EMAIL</th>
                    <th>ROLE</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td class="ps-4"><input type="checkbox" name="ids[]" value="{{ $user->id }}" class="form-check-input row-check"></td>
                    <td class="fw-bold">{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role }}</td>
                    <td>
                        <button type="button" class="btn btn-sm text-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditUser"
                            data-id="{{ $user->id }}"
                            data-name="{{ $user->name }}"
                            data-email="{{ $user->email }}"
                            data-role="{{ $user->role }}">
                            <i class="fas fa-pen"></i>
                        </button>
                        <form method="POST" action="{{ route('deleteStaff', $user->id) }}" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                            @csrf
                            <button type="submit" class="btn btn-sm text-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Tidak ada user ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-3 py-2 d-flex justify-content-between align-items-center" style="background-color: var(--primary-purple); min-height: 48px;">
            <div>
                <button type="submit" class="btn btn-sm btn-danger ms-1" onclick="return confirm('Hapus semua user terpilih?')">
                    <i class="fas fa-trash"></i> Hapus Terpilih
                </button>
            </div>
            <nav>
                {{ $users->appends(request()->only('search'))->links('vendor.pagination.sigma') }}
            </nav>
        </div>
    </div>
</form>

{{-- Modal Add User --}}
<div class="modal fade" id="modalAddUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 15px;">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold text-dark m-0">Add New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 pb-4">
                <form method="POST" action="{{ route('addStaff') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted" style="font-size: 12px;">FULL NAME</label>
                        <input type="text" name="name" class="form-control" style="background-color: #f3f4f6; border: none; border-radius: 10px; padding: 12px;" placeholder="Enter full name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted" style="font-size: 12px;">EMAIL</label>
                        <input type="email" name="email" class="form-control" style="background-color: #f3f4f6; border: none; border-radius: 10px; padding: 12px;" placeholder="example@gmail.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted" style="font-size: 12px;">PASSWORD</label>
                        <input type="password" name="password" class="form-control" style="background-color: #f3f4f6; border: none; border-radius: 10px; padding: 12px;" placeholder="Min. 6 karakter" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted" style="font-size: 12px;">ROLE</label>
                        <select name="role" class="form-select" style="background-color: #f3f4f6; border: none; border-radius: 10px; padding: 12px;" required>
                            <option value="Admin">Admin</option>
                            <option value="Staff">Staff</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 fw-bold py-3 shadow-sm" style="border-radius: 25px;">Save User</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Modal Edit User --}}
<div class="modal fade" id="modalEditUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 15px;">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold text-dark m-0">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 pb-4">
                <form method="POST" id="editUserForm" action="">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted" style="font-size: 12px;">FULL NAME</label>
                        <input type="text" name="name" id="editName" class="form-control" style="background-color: #f3f4f6; border: none; border-radius: 10px; padding: 12px;" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted" style="font-size: 12px;">EMAIL</label>
                        <input type="email" name="email" id="editEmail" class="form-control" style="background-color: #f3f4f6; border: none; border-radius: 10px; padding: 12px;" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted" style="font-size: 12px;">PASSWORD BARU (kosongkan jika tidak diubah)</label>
                        <input type="password" name="password" class="form-control" style="background-color: #f3f4f6; border: none; border-radius: 10px; padding: 12px;" placeholder="Min. 6 karakter">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted" style="font-size: 12px;">ROLE</label>
                        <select name="role" id="editRole" class="form-select" style="background-color: #f3f4f6; border: none; border-radius: 10px; padding: 12px;" required>
                            <option value="Admin">Admin</option>
                            <option value="Staff">Staff</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 fw-bold py-3 shadow-sm" style="border-radius: 25px;">Update Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Check all checkboxes
    document.getElementById('checkAll').addEventListener('change', function () {
        document.querySelectorAll('.row-check').forEach(cb => cb.checked = this.checked);
    });

    // Populate edit modal
    document.getElementById('modalEditUser').addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        document.getElementById('editName').value  = btn.getAttribute('data-name');
        document.getElementById('editEmail').value = btn.getAttribute('data-email');
        document.getElementById('editRole').value  = btn.getAttribute('data-role');
        document.getElementById('editUserForm').action = '/admin/staff/edit/' + btn.getAttribute('data-id');
    });
</script>
@endsection
