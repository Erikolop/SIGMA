@extends('layouts.app')

@section('title', 'Category Management')
@section('header_title', 'Category Management')

@section('content')
<div class="container-fluid" style="padding: 0 20px;">
    
    <div class="text-center mb-5">
        <h1 class="fw-bold" style="color: #0b093b; font-size: 36px; letter-spacing: -0.5px;">Category Management</h1>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <form method="GET" action="{{ route('categoryManagement') }}">
            <div class="position-relative">
                <span class="position-absolute top-50 start-0 translate-middle-y ps-3">
                    <i class="fas fa-search text-muted" style="font-size: 14px;"></i>
                </span>
                <input type="text" name="search" class="form-control ps-5" placeholder="Search" value="{{ request('search') }}" style="background: #ffffff; border: 1px solid #d1d5db; border-radius: 8px; padding: 10px 16px; font-size: 14px; width: 320px; box-shadow: none;">
            </div>
        </form>
        
        <button class="btn text-white px-4 d-flex align-items-center gap-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#adminTambahCategoryModal" style="background-color: #0b093b; border-radius: 8px; padding: 10px 20px; font-weight: 600; font-size: 14px; border: none;">
            <i class="fas fa-plus-circle" style="font-size: 13px;"></i> Add Category
        </button>
    </div>

    <div class="card shadow-sm border-0 overflow-hidden" style="border-radius: 8px;">
        <div class="table-responsive">
            <table class="table mb-0 text-center align-middle" style="table-layout: fixed; width: 100%; border-collapse: collapse;">
                <thead style="background-color: #3f3d8f; color: white;">
                    <tr style="height: 55px; font-size: 13px; font-weight: 600; letter-spacing: 0.5px;">
                        <th style="width: 15%; border: none;">ID</th>
                        <th style="width: 45%; border: none;">Category Name</th>
                        <th style="width: 20%; border: none;">Total Items</th>
                        <th style="width: 20%; border: none;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $cat)
                    <tr style="border-bottom: 1px solid #e5e7eb; height: 75px; background-color: #ffffff;">
                        <td class="fw-bold text-dark" style="font-size: 14px;">{{ $cat->id }}</td>
                        
                        <td style="font-size: 14px;">
                            <a href="{{ route('detailCategory', $cat->id) }}" class="text-decoration-none text-dark fw-semibold">
                                {{ $cat->nama_kategori }}
                            </a>
                        </td>

                        <td class="text-muted" style="font-size: 14px;">{{ $cat->items->count() }}</td>
                        
                        <td>
                            <a href="{{ route('detailCategory', $cat->id) }}"
                               class="btn btn-sm p-0 border-0 bg-transparent text-primary me-2"
                               title="Lihat Detail">
                                <i class="fas fa-eye fs-5"></i>
                            </a>
                            <button class="btn btn-sm text-secondary me-2 p-0 border-0 bg-transparent"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditCategory"
                                data-id="{{ $cat->id }}"
                                data-name="{{ $cat->nama_kategori }}">
                                <i class="fas fa-pen fs-5"></i>
                            </button>
                            <form method="POST" action="{{ route('deleteCategory', $cat->id) }}" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                <button type="submit" class="btn btn-sm text-danger p-0 border-0 bg-transparent">
                                    <i class="fas fa-trash fs-5"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-5">Belum ada kategori.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="px-3 py-2 d-flex justify-content-between align-items-center text-white" style="background-color: #3f3d8f; min-height: 48px;">
            <span style="font-size: 13px; color: rgba(255,255,255,0.8);">
                {{ $categories->firstItem() ?? 0 }}&ndash;{{ $categories->lastItem() ?? 0 }} of {{ $categories->total() }} records
            </span>
            <nav>
                {{ $categories->appends(request()->only('search'))->links('vendor.pagination.sigma') }}
            </nav>
        </div>
    </div>
</div>

{{-- Modal Add Category --}}
<div class="modal fade" id="adminTambahCategoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4" style="border-radius: 20px; border: none;">
            <div class="text-center mb-4 position-relative">
                <h4 class="m-0 fw-bold" id="categoryModalLabel" style="color: #3b82f6; letter-spacing: 0.5px; font-size: 24px; text-transform: uppercase;">Formulir Tambah Kategori</h4>
                <span style="color: #9ca3af; font-size: 12px; font-style: italic; margin-top: -5px; display: block;">SIGMA (ADMIN MODE)</span>
                <button type="button" class="btn-close position-absolute top-0 end-0" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form method="POST" action="{{ route('addCategory') }}">
                @csrf
                <div class="mb-4">
                    <label class="form-label" style="font-size: 11px; font-weight: 700; color: #6b7280; letter-spacing: 0.5px; text-transform: uppercase;">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" required placeholder="Contoh: Bahan Kimia Elektrik" style="border: 2px solid #d1d5db; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                </div>

                <div class="text-center mt-2">
                    <button type="submit" class="btn text-white fw-bold text-uppercase" style="background-color: #2563eb; border-radius: 8px; padding: 14px; width: 160px; font-size: 14px; border: none; letter-spacing: 0.5px;">Kirim</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit Category --}}
<div class="modal fade" id="modalEditCategory" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4" style="border-radius: 20px; border: none;">
            <div class="text-center mb-4 position-relative">
                <h4 class="m-0 fw-bold" style="color: #3b82f6; font-size: 24px; text-transform: uppercase;">Edit Kategori</h4>
                <span style="color: #9ca3af; font-size: 12px; font-style: italic; display: block;">SIGMA (ADMIN MODE)</span>
                <button type="button" class="btn-close position-absolute top-0 end-0" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" id="editCategoryForm" action="">
                @csrf
                <div class="mb-4">
                    <label class="form-label" style="font-size: 11px; font-weight: 700; color: #6b7280; letter-spacing: 0.5px; text-transform: uppercase;">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="editCategoryName" class="form-control" required style="border: 2px solid #d1d5db; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                </div>
                <div class="text-center">
                    <button type="submit" class="btn text-white fw-bold text-uppercase" style="background-color: #2563eb; border-radius: 8px; padding: 14px; width: 160px; font-size: 14px; border: none;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('modalEditCategory').addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        document.getElementById('editCategoryName').value = btn.getAttribute('data-name');
        document.getElementById('editCategoryForm').action = '/admin/category/edit/' + btn.getAttribute('data-id');
    });
</script>
@endsection
