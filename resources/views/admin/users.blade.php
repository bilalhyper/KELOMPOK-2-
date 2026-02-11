@extends('layouts.admin')

@section('title', 'Manajemen User')

@section('styles')
    <style>
        :root {
            --primary-orange: #FF7E3D;
            --bg-light: #1A1A1A;
            /* Dark Surface */
            --text-dark: #FFFFFF;
            /* White Text */
            --text-muted: #D1D1D1; /* Lighter grey for better visibility */
            --border-color: rgba(255, 255, 255, 0.1);
        }

        .card {
            background-color: var(--bg-light) !important;
            border: 1px solid var(--border-color) !important;
        }

        .card-header {
            border-bottom: 1px solid var(--border-color) !important;
        }

        .text-gray-800 {
            color: var(--text-dark) !important;
        }

        .table {
            color: var(--text-dark);
            border-color: var(--border-color);
            --bs-table-bg: transparent;
            --bs-table-striped-bg: transparent;
        }

        .table thead th {
            font-size: 14px;
            font-weight: 400;
            padding: 1rem;
            background-color: transparent !important;
            /* Remove bg-light */
            color: var(--text-muted);
            border-bottom: 2px solid var(--border-color);
        }

        .table tbody td {
            font-size: 14px;
            padding: 1rem;
            color: var(--text-dark);
            border-bottom: 1px solid var(--border-color);
        }

        .table-hover tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.05) !important;
            color: #fff;
        }

        /* Modal Dark Theme */
        .modal-content {
            background-color: #252525;
            color: #fff;
            border: 1px solid var(--border-color);
        }

        .modal-header,
        .modal-footer {
            border-color: var(--border-color);
        }

        .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        .action-btn {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            border: none;
            text-decoration: none;
        }

        .btn-edit-lite {
            background: rgba(92, 124, 250, 0.2);
            color: #5C7CFA;
        }

        .btn-edit-lite:hover {
            background: #5C7CFA;
            color: white;
        }

        .btn-delete-lite {
            background: rgba(255, 107, 107, 0.2);
            color: #FF6B6B;
        }

        .btn-delete-lite:hover {
            background: #FF6B6B;
            color: white;
        }

        .btn-warning-lite {
            background: rgba(255, 146, 43, 0.2);
            color: #FF922B;
        }

        .btn-warning-lite:hover {
            background: #FF922B;
            color: white;
        }
    </style>
@endsection

@section('admin_content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen User</h1>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Admin Table Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Administrator</h6>
            <button class="btn btn-primary btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i data-lucide="plus" class="me-1" style="width: 14px; display: inline-block;"></i> Tambah Admin
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. Telp</th>
                            <th>Status Akun</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($admins as $admin)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($admin->name) }}&background=4e73df&color=fff"
                                            class="rounded-circle" style="width: 35px;">
                                        <span class="fw-semibold text-dark">{{ $admin->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $admin->email }}</td>
                                <td>{{ $admin->phone ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-primary">Admin</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="action-btn btn-edit-lite" onclick="editUser({{ json_encode($admin) }})"
                                            title="Edit">
                                            <i data-lucide="edit-3" style="width: 18px;"></i>
                                        </button>
                                        @if(auth()->id() != $admin->id)
                                            <form action="{{ route('admin.users.delete', $admin->id) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Yakin ingin menghapus admin ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn btn-delete-lite" title="Delete">
                                                    <i data-lucide="trash-2" style="width: 18px;"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada admin terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Regular User Table Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between border-left-success"
            style="border-left-width: 4px !important;">
            <h6 class="m-0 font-weight-bold text-success">Daftar Customer / User</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. Telp</th>
                            <th>Alamat</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=1cc88a&color=fff"
                                            class="rounded-circle" style="width: 35px;">
                                        <span class="fw-semibold text-dark">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone ?? '-' }}</td>
                                <td>
                                    <small class="text-muted text-truncate d-inline-block"
                                        style="max-width: 200px;">{{ $user->address ?? '-' }}</small>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="action-btn btn-edit-lite" onclick="editUser({{ json_encode($user) }})"
                                            title="Edit/View">
                                            <i data-lucide="edit-3" style="width: 18px;"></i>
                                        </button>
                                        <form action="{{ route('admin.users.reset', $user->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Reset password user ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="action-btn btn-warning-lite" title="Reset Password">
                                                <i data-lucide="key" style="width: 18px;"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.users.delete', $user->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn btn-delete-lite" title="Delete">
                                                <i data-lucide="trash-2" style="width: 18px;"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada user terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <!-- Add User/Admin Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah User Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" required placeholder="Masukkan nama">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required placeholder="nama@email.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required minlength="8"
                                placeholder="Minimal 8 karakter">
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="is_admin" value="1" id="isAdminCheck">
                            <label class="form-check-label" for="isAdminCheck">Jadikan sebagai Administrator</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4">Simpan User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editUserForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Edit / Update User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" id="edit_email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="phone" id="edit_phone" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" id="edit_address" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="is_admin" value="1" id="edit_is_admin">
                            <label class="form-check-label" for="edit_is_admin">Hak Akses Administrator</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-info text-white px-4">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function editUser(user) {
            document.getElementById('edit_name').value = user.name;
            document.getElementById('edit_email').value = user.email;
            document.getElementById('edit_phone').value = user.phone || '';
            document.getElementById('edit_address').value = user.address || '';
            document.getElementById('edit_is_admin').checked = user.is_admin;

            const form = document.getElementById('editUserForm');
            form.action = `/admin/users/${user.id}`;

            new bootstrap.Modal(document.getElementById('editUserModal')).show();
        }
    </script>
@endsection