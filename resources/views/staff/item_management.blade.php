@extends('layouts.app')

@section('title', 'Item Management - Staff')
@section('header_title', 'Item Management')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <form method="GET" action="{{ route('staffItemManagement') }}" class="d-flex gap-2">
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
        <button type="button" class="btn btn-catat shadow-sm" data-bs-toggle="modal" data-bs-target="#formInventarisModal"
            style="background-color: #0b093b; color: white; border-radius: 8px; padding: 10px 24px; font-weight: 700; font-size: 14px; border: none;">
            Catat Transaksi
        </button>
    </div>

    <div class="table-container shadow-sm border-0 bg-white p-4" style="border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
        <div class="table-responsive">
            <table class="table custom-table mb-0 align-middle text-center" style="table-layout: fixed; width: 100%;">
                <thead>
                    <tr>
                        <th class="text-start ps-3" style="width: 30%; font-size: 12px; font-weight: 700; color: #111827; border-bottom: 2px solid #f3f4f6; padding-bottom: 12px;">Nama Item</th>
                        <th style="width: 30%; font-size: 12px; font-weight: 700; color: #111827; border-bottom: 2px solid #f3f4f6; padding-bottom: 12px;">Category Item</th>
                        <th style="width: 20%; font-size: 12px; font-weight: 700; color: #111827; border-bottom: 2px solid #f3f4f6; padding-bottom: 12px;">Stock Item</th>
                        <th style="width: 20%; font-size: 12px; font-weight: 700; color: #111827; border-bottom: 2px solid #f3f4f6; padding-bottom: 12px;" class="text-center">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                    <tr style="height: 75px; border-bottom: 1px solid #f3f4f6; font-size: 14px;">
                        <td class="text-start ps-3">
                            <span class="fw-bold text-dark">{{ $item->item_name }}</span>
                        </td>
                        <td>
                            <span class="text-muted">{{ $item->kategori->nama_kategori ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="fw-semibold {{ $item->item_qty == 0 ? 'text-danger' : ($item->item_qty < 20 ? 'text-warning' : 'text-dark') }}">
                                {{ $item->item_qty }}
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-link text-dark p-0 border-0 bg-transparent"
                                data-bs-toggle="modal"
                                data-bs-target="#modalTransaksiItem"
                                data-id="{{ $item->id }}"
                                data-name="{{ $item->item_name }}"
                                data-qty="{{ $item->item_qty }}">
                                <i class="fa-solid fa-pen fs-5"></i>
                            </button>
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

{{-- Modal Catat Transaksi (Batch) --}}
<div class="modal fade" id="formInventarisModal" tabindex="-1" aria-labelledby="formInventarisModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4" style="border-radius: 20px; border: none;">
            <div class="text-center mb-4 position-relative">
                <h4 class="m-0 fw-bold" id="formInventarisModalLabel" style="color: #3b82f6; letter-spacing: 0.5px; font-size: 22px; text-transform: uppercase;">Formulir Inventaris Produk</h4>
                <span style="color: #9ca3af; font-size: 12px; font-style: italic; margin-top: -5px; display: block;">SIGMA</span>
                <button type="button" class="btn-close position-absolute top-0 end-0" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form method="POST" action="{{ route('itemProcess') }}">
                @csrf
                <div class="mb-4">
                    <label class="form-label" style="font-size: 11px; font-weight: 700; color: #6b7280; letter-spacing: 0.5px; text-transform: uppercase;">Pilih Item</label>
                    <select name="item_id" class="form-select" required style="border: 2px solid #d1d5db; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                        <option value="">-- Pilih Item --</option>
                        @foreach($items as $item)
                        <option value="{{ $item->id }}">{{ $item->item_name }} (Stock: {{ $item->item_qty }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label" style="font-size: 11px; font-weight: 700; color: #6b7280; letter-spacing: 0.5px; text-transform: uppercase;">Jenis Mutasi</label>
                    <select name="jenis_mutasi" class="form-select" required style="border: 2px solid #d1d5db; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                        <option value="Order In">Order In (Masuk)</option>
                        <option value="Order Out">Order Out (Keluar)</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label" style="font-size: 11px; font-weight: 700; color: #6b7280; letter-spacing: 0.5px; text-transform: uppercase;">Jumlah Unit</label>
                    <input type="number" name="perubahan_qty" class="form-control" required placeholder="0" min="1" style="border: 2px solid #d1d5db; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                </div>

                <div class="text-center">
                    <button type="submit" class="btn text-white fw-bold text-uppercase" style="background-color: #2563eb; border-radius: 8px; padding: 14px; width: 160px; font-size: 14px; border: none; letter-spacing: 0.5px;">Kirim</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Transaksi per Item (dari tombol edit di tabel) --}}
<div class="modal fade" id="modalTransaksiItem" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4" style="border-radius: 20px; border: none;">
            <div class="text-center mb-4 position-relative">
                <h4 class="m-0 fw-bold" style="color: #3b82f6; font-size: 22px; text-transform: uppercase;">Catat Transaksi</h4>
                <span id="modalItemName" style="color: #9ca3af; font-size: 13px; font-style: italic; display: block;"></span>
                <button type="button" class="btn-close position-absolute top-0 end-0" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('itemProcess') }}">
                @csrf
                <input type="hidden" name="item_id" id="transaksiItemId">
                <div class="mb-4">
                    <label class="form-label" style="font-size: 11px; font-weight: 700; color: #6b7280; letter-spacing: 0.5px; text-transform: uppercase;">Jenis Mutasi</label>
                    <select name="jenis_mutasi" class="form-select" required style="border: 2px solid #d1d5db; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                        <option value="Order In">Order In (Masuk)</option>
                        <option value="Order Out">Order Out (Keluar)</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label" style="font-size: 11px; font-weight: 700; color: #6b7280; letter-spacing: 0.5px; text-transform: uppercase;">Jumlah Unit</label>
                    <input type="number" name="perubahan_qty" class="form-control" required placeholder="0" min="1" style="border: 2px solid #d1d5db; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                </div>
                <div class="text-center">
                    <button type="submit" class="btn text-white fw-bold text-uppercase" style="background-color: #2563eb; border-radius: 8px; padding: 14px; width: 160px; font-size: 14px; border: none;">Kirim</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('modalTransaksiItem').addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        document.getElementById('transaksiItemId').value = btn.getAttribute('data-id');
        document.getElementById('modalItemName').textContent = btn.getAttribute('data-name') + ' (Stock: ' + btn.getAttribute('data-qty') + ')';
    });
</script>
@endsection
