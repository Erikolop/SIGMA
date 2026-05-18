@extends('layouts.app')

@section('title', 'Item Management - Admin')
@section('header_title', 'Item Management')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <form method="GET" action="{{ route('adminItemManagement') }}" class="d-flex gap-2">
            <div class="position-relative">
                <input type="text" name="search" class="form-control" placeholder="Search" value="{{ request('search') }}" style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 8px 16px; font-size: 14px; width: 280px;">
            </div>
            <select name="search_by" class="form-select" style="width: 160px; border-radius: 8px; font-size: 14px;">
                <option value="">Semua</option>
                <option value="item" {{ request('search_by') === 'item' ? 'selected' : '' }}>Nama Item</option>
                <option value="category" {{ request('search_by') === 'category' ? 'selected' : '' }}>Kategori</option>
            </select>
            <button type="submit" class="btn btn-outline-secondary" style="border-radius: 8px;">
                <i class="fas fa-search"></i>
            </button>
        </form>
        <button type="button" class="btn text-white shadow-sm" data-bs-toggle="modal" data-bs-target="#adminTambahBarangModal" style="background-color: #0b093b; border-radius: 8px; padding: 10px 24px; font-weight: 700; font-size: 14px; border: none;">
            + Tambah Item
        </button>
    </div>

    <div class="card p-4 shadow-sm border-0 bg-white" style="border-radius: 16px;">
        <div class="table-responsive">
            <table class="table align-middle mb-0 text-center" style="table-layout: fixed; width: 100%;">
                <thead>
                    <tr class="text-muted small" style="border-bottom: 2px solid #f3f4f6; font-size: 12px; font-weight: 700; color: #111827;">
                        <th class="pb-3 border-0 text-start ps-3" style="width: 30%;">NAMA ITEM</th>
                        <th class="pb-3 border-0" style="width: 30%;">CATEGORY ITEM</th>
                        <th class="pb-3 border-0" style="width: 20%;">STOCK ITEM</th>
                        <th class="pb-3 border-0 text-center" style="width: 20%;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                    <tr style="border-bottom: 1px solid #f3f4f6; font-size: 14px; height: 75px;">
                        <td class="text-start ps-3 py-3 border-0">
                            <span class="fw-bold text-dark">{{ $item->item_name }}</span>
                        </td>
                        <td class="border-0">
                            <span class="text-muted">{{ $item->kategori->nama_kategori ?? '-' }}</span>
                        </td>
                        <td class="border-0">
                            <span class="fw-semibold {{ $item->item_qty == 0 ? 'text-danger' : ($item->item_qty < 20 ? 'text-warning' : 'text-dark') }}">
                                {{ $item->item_qty }}
                            </span>
                        </td>
                        <td class="border-0 text-center">
                            <button class="btn btn-link text-dark p-0 border-0 bg-transparent me-2"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditItem"
                                data-id="{{ $item->id }}"
                                data-name="{{ $item->item_name }}"
                                data-kategori="{{ $item->id_kategori }}"
                                data-qty="{{ $item->item_qty }}">
                                <i class="fa-solid fa-pen fs-5"></i>
                            </button>
                            <form method="POST" action="{{ route('deleteItem', $item->id) }}" class="d-inline" onsubmit="return confirm('Hapus item ini?')">
                                @csrf
                                <button type="submit" class="btn btn-link text-danger p-0 border-0 bg-transparent">
                                    <i class="fas fa-trash fs-5"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-5">Belum ada item.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Footer pagination --}}
    <div class="px-3 py-2 d-flex justify-content-between align-items-center text-white"
         style="background-color: #3f3d8f; border-radius: 0 0 16px 16px; min-height: 48px;">
        <span style="font-size: 13px; color: rgba(255,255,255,0.8);">
            {{ $items->firstItem() ?? 0 }}&ndash;{{ $items->lastItem() ?? 0 }} of {{ $items->total() }} records
        </span>
        <nav>
            {{ $items->appends(request()->only(['search', 'search_by']))->links('vendor.pagination.sigma') }}
        </nav>
    </div>
</div>
</div>

{{-- Modal Tambah Item --}}
<div class="modal fade" id="adminTambahBarangModal" tabindex="-1" aria-labelledby="adminModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4" style="border-radius: 20px; border: none;">
            <div class="text-center mb-4 position-relative">
                <h4 class="m-0 fw-bold" id="adminModalLabel" style="color: #3b82f6; letter-spacing: 0.5px; font-size: 24px; text-transform: uppercase;">Formulir Tambah Item</h4>
                <span style="color: #9ca3af; font-size: 12px; font-style: italic; margin-top: -5px; display: block;">SIGMA (ADMIN MODE)</span>
                <button type="button" class="btn-close position-absolute top-0 end-0" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form method="POST" action="{{ route('addItems') }}" id="formTambahBarang">
                @csrf
                <div id="itemFields">
                    <div class="item-group mb-4 border rounded p-3" style="border-radius: 8px !important;">
                        <div class="mb-3">
                            <label class="form-label" style="font-size: 11px; font-weight: 700; color: #6b7280; letter-spacing: 0.5px; text-transform: uppercase;">Nama Item</label>
                            <input type="text" name="items[0][item_name]" class="form-control" required placeholder="Contoh: Meja Kerja Kayu Jati" style="border: 2px solid #d1d5db; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" style="font-size: 11px; font-weight: 700; color: #6b7280; letter-spacing: 0.5px; text-transform: uppercase;">Kategori</label>
                            <select name="items[0][id_kategori]" class="form-select" required style="border: 2px solid #d1d5db; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-0">
                            <label class="form-label" style="font-size: 11px; font-weight: 700; color: #6b7280; letter-spacing: 0.5px; text-transform: uppercase;">Jumlah Unit</label>
                            <input type="number" name="items[0][item_qty]" class="form-control" required placeholder="0" min="0" style="border: 2px solid #d1d5db; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                        </div>
                    </div>
                </div>

                <div class="text-center mb-4">
                    <button type="button" id="btnTambahLagi" class="btn btn-link p-0 text-decoration-underline" style="color: #3b82f6; font-weight: 600; font-size: 14px; border: none; background: none;">+ Tambah Item Lainnya</button>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn text-white fw-bold text-uppercase" style="background-color: #2563eb; border-radius: 8px; padding: 14px; width: 160px; font-size: 14px; border: none; letter-spacing: 0.5px;">Kirim</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit Item --}}
<div class="modal fade" id="modalEditItem" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4" style="border-radius: 20px; border: none;">
            <div class="text-center mb-4 position-relative">
                <h4 class="m-0 fw-bold" style="color: #3b82f6; font-size: 22px; text-transform: uppercase;">Edit Item</h4>
                <span style="color: #9ca3af; font-size: 12px; font-style: italic; display: block;">SIGMA (ADMIN MODE)</span>
                <button type="button" class="btn-close position-absolute top-0 end-0" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" id="editItemForm" action="">
                @csrf
                <div class="mb-3">
                    <label class="form-label" style="font-size: 11px; font-weight: 700; color: #6b7280; letter-spacing: 0.5px; text-transform: uppercase;">Nama Item</label>
                    <input type="text" name="item_name" id="editItemName" class="form-control" required style="border: 2px solid #d1d5db; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                </div>
                <div class="mb-3">
                    <label class="form-label" style="font-size: 11px; font-weight: 700; color: #6b7280; letter-spacing: 0.5px; text-transform: uppercase;">Kategori</label>
                    <select name="id_kategori" id="editItemKategori" class="form-select" required style="border: 2px solid #d1d5db; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label" style="font-size: 11px; font-weight: 700; color: #6b7280; letter-spacing: 0.5px; text-transform: uppercase;">Stock Item</label>
                    <input type="number" name="item_qty" id="editItemQty" class="form-control" required min="0" style="border: 2px solid #d1d5db; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                </div>
                <div class="text-center">
                    <button type="submit" class="btn text-white fw-bold text-uppercase" style="background-color: #2563eb; border-radius: 8px; padding: 14px; width: 160px; font-size: 14px; border: none;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Populate edit modal
    document.getElementById('modalEditItem').addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        document.getElementById('editItemName').value    = btn.getAttribute('data-name');
        document.getElementById('editItemQty').value     = btn.getAttribute('data-qty');
        document.getElementById('editItemKategori').value = btn.getAttribute('data-kategori');
        document.getElementById('editItemForm').action   = '/items/edit/' + btn.getAttribute('data-id');
    });

    // Tambah item lainnya (max 3)
    let itemCount = 1;
    document.getElementById('btnTambahLagi').addEventListener('click', function () {
        if (itemCount >= 3) {
            alert('Maksimal 3 item sekaligus.');
            return;
        }
        const idx = itemCount;
        const html = `
        <div class="item-group mb-4 border rounded p-3" style="border-radius: 8px !important;">
            <div class="mb-3">
                <label class="form-label" style="font-size: 11px; font-weight: 700; color: #6b7280; letter-spacing: 0.5px; text-transform: uppercase;">Nama Item</label>
                <input type="text" name="items[${idx}][item_name]" class="form-control" required placeholder="Contoh: Meja Kerja Kayu Jati" style="border: 2px solid #d1d5db; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
            </div>
            <div class="mb-3">
                <label class="form-label" style="font-size: 11px; font-weight: 700; color: #6b7280; letter-spacing: 0.5px; text-transform: uppercase;">Kategori</label>
                <select name="items[${idx}][id_kategori]" class="form-select" required style="border: 2px solid #d1d5db; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-0">
                <label class="form-label" style="font-size: 11px; font-weight: 700; color: #6b7280; letter-spacing: 0.5px; text-transform: uppercase;">Jumlah Unit</label>
                <input type="number" name="items[${idx}][item_qty]" class="form-control" required placeholder="0" min="0" style="border: 2px solid #d1d5db; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
            </div>
        </div>`;
        document.getElementById('itemFields').insertAdjacentHTML('beforeend', html);
        itemCount++;
        if (itemCount >= 3) {
            document.getElementById('btnTambahLagi').style.display = 'none';
        }
    });
</script>
@endsection
