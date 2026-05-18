@extends('layouts.app')

@section('title', 'Activity Log')
@section('header_title', 'Activity Log')

@section('content')
<div class="container-fluid">
    <div class="d-flex border-bottom mb-4">
        <div class="pb-2 border-bottom border-warning border-3 text-warning fw-bold px-3">Activity Log</div>
    </div>

    <form method="GET" action="{{ route('staffActivityLog') }}">
        <div class="d-flex gap-2 align-items-center mb-4">
            <div class="input-group" style="width: 300px;">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0" placeholder="Search nama user / item" value="{{ request('search') }}" style="box-shadow: none;">
            </div>
            <input type="date" name="date" class="form-control" value="{{ request('date') }}" style="width: 180px; border-radius: 8px;">
            <button type="submit" class="btn btn-light border text-dark px-3"><i class="fas fa-search fs-5"></i></button>
            @if(request('search') || request('date'))
            <a href="{{ route('staffActivityLog') }}" class="btn btn-outline-secondary px-3">Reset</a>
            @endif
        </div>
    </form>

    <div class="card overflow-hidden shadow-sm border-0" style="border-radius: 12px;">
        <table class="table mb-0 text-center align-middle" style="font-size: 14px;">
            <thead class="bg-light text-muted small">
                <tr>
                    <th class="py-3 text-start ps-4">SOURCE</th>
                    <th>TIME</th>
                    <th>NAME</th>
                    <th>ITEM</th>
                    <th>INITIAL</th>
                    <th>ADJUSTMENT</th>
                    <th>REMAINING</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr style="border-bottom: 1px solid #f3f4f6;">
                    <td class="text-start ps-4">
                        <i class="fas fa-shopping-cart {{ $log->jenis_mutasi === 'Order In' ? 'text-success' : 'text-danger' }} me-2"></i>
                        {{ $log->jenis_mutasi }}
                    </td>
                    <td class="text-muted">{{ $log->tgl_transaksi->format('M d, H:i') }}</td>
                    <td>{{ $log->nama_user }}</td>
                    <td>{{ $log->nama_item }}</td>
                    <td>{{ number_format($log->sebelum_qty) }}</td>
                    <td class="{{ $log->jenis_mutasi === 'Order In' ? 'text-success' : 'text-danger' }} fw-bold">
                        {{ $log->jenis_mutasi === 'Order In' ? '+' : '-' }}{{ number_format($log->perubahan_qty) }}
                    </td>
                    <td class="fw-bold">
                        {{ number_format($log->jenis_mutasi === 'Order In'
                            ? $log->sebelum_qty + $log->perubahan_qty
                            : max(0, $log->sebelum_qty - $log->perubahan_qty)) }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">Belum ada aktivitas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="px-3 py-2 d-flex justify-content-between align-items-center text-white" style="background-color: #3f3d8f; min-height: 48px;">
            <small class="ms-1">{{ $logs->firstItem() ?? 0 }}&ndash;{{ $logs->lastItem() ?? 0 }} of {{ $logs->total() }} records</small>
            <nav>
                {{ $logs->appends(request()->only(['search', 'date']))->links('vendor.pagination.sigma') }}
            </nav>
        </div>
    </div>
</div>
@endsection
