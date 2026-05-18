@extends('layouts.app')

@section('title', 'Detail Category')
@section('header_title', 'Category Detail')

@section('content')

<style>
    /* ── Inline edit row ── */
    .detail-table tbody tr { height: 72px; border-bottom: 1px solid #e5e7eb; }
    .detail-table tbody tr:last-child { border-bottom: none; }

    /* spinner override */
    .qty-spinner {
        width: 72px;
        height: 34px;
        text-align: center;
        font-size: 15px;
        font-weight: 700;
        border: 1.5px solid #9ca3af;
        border-radius: 6px;
        padding: 0 4px;
    }
    .qty-spinner::-webkit-inner-spin-button,
    .qty-spinner::-webkit-outer-spin-button { opacity: 1; }

    /* check button */
    .btn-check-confirm {
        background: none;
        border: none;
        padding: 0;
        cursor: pointer;
        color: #16a34a;
        font-size: 26px;
        line-height: 1;
        transition: transform 0.1s;
    }
    .btn-check-confirm:hover { transform: scale(1.15); }

    /* checkbox style sama dengan staff.blade */
    .form-check-input { cursor: pointer; }
</style>

{{-- Header: Return + Title --}}
<div class="position-relative mb-5">
    <a href="{{ route('categoryManagement') }}"
       class="btn btn-light text-primary position-absolute top-0 start-0 border shadow-sm rounded-pill px-3 py-1"
       style="font-size: 14px;">
        <i class="fas fa-sign-out-alt fa-flip-horizontal me-1"></i> Return to Category
    </a>
    <div class="text-center">
        <h2 class="fw-bold mb-0" style="color: #0b093b; font-size: 32px;">Detail Category</h2>
        <h3 class="fw-normal text-dark" style="font-size: 22px;">"{{ $category->nama_kategori }}"</h3>
    </div>
</div>

{{-- Search + Add Item --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <form method="GET" action="{{ route('detailCategory', $category->id) }}">
        <div class="position-relative">
            <span class="position-absolute top-50 start-0 translate-middle-y ps-3">
                <i class="fas fa-search text-muted" style="font-size: 13px;"></i>
            </span>
            <input type="text" name="search" class="form-control ps-5"
                   placeholder="Search"
                   value="{{ request('search') }}"
                   style="background:#fff; border:1px solid #d1d5db; border-radius:8px; padding:9px 16px; font-size:14px; width:280px; box-shadow:none;">
        </div>
    </form>

    <button class="btn text-white px-4 shadow-sm"
            data-bs-toggle="modal" data-bs-target="#modalAddItem"
            style="background-color:#0b093b; border-radius:8px; padding:10px 22px; font-weight:700; font-size:14px; border:none;">
        Add Item
    </button>
</div>

{{-- Table --}}
<form id="bulkDeleteDetailForm" method="POST" action="{{ route('bulkDeleteItems') }}">
@csrf
<div class="card shadow-sm border-0 overflow-hidden" style="border-radius: 8px;">
    <div class="table-responsive">
        <table class="detail-table table mb-0 align-middle text-center" style="table-layout:fixed; width:100%; border-collapse:collapse;">
            <thead style="background-color:#3f3d8f; color:white;">
                <tr style="height:55px; font-size:13px; font-weight:600; letter-spacing:0.5px;">
                    <th style="width:5%; border:none;" class="ps-3">
                        <input type="checkbox" class="form-check-input" id="checkAllDetail">
                    </th>
                    <th style="width:35%; border:none;">Nama Item</th>
                    <th style="width:20%; border:none;">Stock Item</th>
                    <th style="width:40%; border:none;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr id="drow-{{ $item->id }}">
                    {{-- Checkbox --}}
                    <td class="ps-3">
                        <input type="checkbox" name="ids[]" value="{{ $item->id }}" class="form-check-input detail-row-check">
                    </td>

                    {{-- Nama Item --}}
                    <td class="text-start ps-2">
                        <span class="fw-bold text-dark dview-name">{{ $item->item_name }}</span>
                        <input type="text" class="form-control form-control-sm d-none dedit-name"
                               value="{{ $item->item_name }}"
                               style="max-width:200px; font-size:14px; border-radius:6px;">
                    </td>

                    {{-- Stock --}}
                    <td>
                        <span class="fw-semibold dview-stock
                            {{ $item->item_qty == 0 ? 'text-danger' : ($item->item_qty < 20 ? 'text-warning' : 'text-dark') }}">
                            {{ $item->item_qty }}
                        </span>
                    </td>

                    {{-- Actions --}}
                    <td>
                        {{-- VIEW mode --}}
                        <div class="daction-view d-flex align-items-center justify-content-center gap-3">
                            <button type="button" class="btn p-0 border-0 bg-transparent text-secondary"
                                    onclick="bukaEditDetail({{ $item->id }})">
                                <i class="fas fa-pen fs-5"></i>
                            </button>
                            <form method="POST" action="{{ route('deleteItem', $item->id) }}"
                                  class="d-inline" onsubmit="return confirm('Hapus item ini?')">
                                @csrf
                                <button type="submit" class="btn p-0 border-0 bg-transparent text-danger">
                                    <i class="fas fa-trash fs-5"></i>
                                </button>
                            </form>
                        </div>

                        {{-- EDIT mode --}}
                        <div class="daction-edit d-none align-items-center justify-content-center gap-2">
                            {{-- Trash --}}
                            <form method="POST" action="{{ route('deleteItem', $item->id) }}"
                                  class="d-inline" onsubmit="return confirm('Hapus item ini?')">
                                @csrf
                                <button type="submit" class="btn p-0 border-0 bg-transparent text-danger">
                                    <i class="fas fa-trash-alt fs-5"></i>
                                </button>
                            </form>

                            {{-- Qty spinner --}}
                            <input type="number" class="qty-spinner dedit-qty"
                                   value="{{ $item->item_qty }}" min="0">

                            {{-- Confirm (submit edit) --}}
                            <form method="POST"
                                  action="{{ route('editItemFromDetail', [$category->id, $item->id]) }}"
                                  class="d-inline dedit-form">
                                @csrf
                                <input type="hidden" name="item_name" class="dedit-name-hidden" value="{{ $item->item_name }}">
                                <input type="hidden" name="item_qty"  class="dedit-qty-hidden"  value="{{ $item->item_qty }}">
                                <button type="submit" class="btn-check-confirm">
                                    <i class="fas fa-check-circle"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-5">Belum ada item dalam kategori ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Footer pagination --}}
    <div class="px-3 py-2 d-flex justify-content-between align-items-center text-white"
         style="background-color:#3f3d8f; min-height:48px;">
        <div class="d-flex align-items-center gap-3">
            {{-- Bulk delete --}}
            <button type="submit" class="btn btn-sm btn-danger"
                    onclick="return confirm('Hapus item terpilih?')"
                    style="font-size:12px;">
                <i class="fas fa-trash me-1"></i> Hapus Terpilih
            </button>
            <span style="font-size:13px; color:rgba(255,255,255,0.8);">
                {{ $items->firstItem() ?? 0 }}&ndash;{{ $items->lastItem() ?? 0 }} of {{ $items->total() }} rows
            </span>
        </div>
        <nav>
            {{ $items->appends(request()->only('search'))->links('vendor.pagination.sigma') }}
        </nav>
    </div>
</div>
</form>

{{-- Modal Add Item --}}
<div class="modal fade" id="modalAddItem" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4" style="border-radius:20px; border:none;">
            <div class="text-center mb-4 position-relative">
                <h4 class="m-0 fw-bold" style="color:#3b82f6; font-size:22px; text-transform:uppercase;">Tambah Item</h4>
                <span style="color:#9ca3af; font-size:12px; font-style:italic; display:block;">{{ $category->nama_kategori }}</span>
                <button type="button" class="btn-close position-absolute top-0 end-0" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('addItems') }}">
                @csrf
                <input type="hidden" name="items[0][id_kategori]" value="{{ $category->id }}">
                <div class="mb-4">
                    <label class="form-label" style="font-size:11px; font-weight:700; color:#6b7280; letter-spacing:0.5px; text-transform:uppercase;">Nama Item</label>
                    <input type="text" name="items[0][item_name]" class="form-control" required
                           placeholder="Contoh: Spark Plug"
                           style="border:2px solid #d1d5db; border-radius:8px; padding:12px 16px; font-size:14px;">
                </div>
                <div class="mb-4">
                    <label class="form-label" style="font-size:11px; font-weight:700; color:#6b7280; letter-spacing:0.5px; text-transform:uppercase;">Jumlah Unit</label>
                    <input type="number" name="items[0][item_qty]" class="form-control" required
                           placeholder="0" min="0"
                           style="border:2px solid #d1d5db; border-radius:8px; padding:12px 16px; font-size:14px;">
                </div>
                <div class="text-center">
                    <button type="submit" class="btn text-white fw-bold text-uppercase"
                            style="background-color:#2563eb; border-radius:8px; padding:14px; width:160px; font-size:14px; border:none;">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Check all
    document.getElementById('checkAllDetail').addEventListener('change', function () {
        document.querySelectorAll('.detail-row-check').forEach(cb => cb.checked = this.checked);
    });

    function bukaEditDetail(id) {
        const row = document.getElementById('drow-' + id);

        // Tampilkan input nama
        row.querySelector('.dview-name').classList.add('d-none');
        row.querySelector('.dedit-name').classList.remove('d-none');

        // Sembunyikan stock text (tidak perlu edit di sini, pakai spinner)
        row.querySelector('.dview-stock').classList.add('d-none');

        // Toggle action buttons
        row.querySelector('.daction-view').classList.add('d-none');
        const editDiv = row.querySelector('.daction-edit');
        editDiv.classList.remove('d-none');
        editDiv.classList.add('d-flex');
    }

    // Sync hidden inputs sebelum submit edit form
    document.querySelectorAll('.dedit-form').forEach(function(form) {
        form.addEventListener('submit', function () {
            const row = form.closest('tr');
            const nameVal = row.querySelector('.dedit-name').value;
            const qtyVal  = row.querySelector('.dedit-qty').value;
            form.querySelector('.dedit-name-hidden').value = nameVal;
            form.querySelector('.dedit-qty-hidden').value  = qtyVal;
        });
    });
</script>
@endsection
