<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Kategori;
use App\Models\activity_log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    public function dashboard()
    {
        if (Auth::user()->role === 'Admin') {
            return redirect()->route('adminDashboard');
        }

        $totalItems       = Item::count();
        $lowStock         = Item::where('item_qty', '<', 20)->where('item_qty', '>', 0)->count();
        $lowestStockItems = Item::with('kategori')->orderBy('item_qty')->limit(5)->get();

        return view('staff.dashboard', compact('totalItems', 'lowStock', 'lowestStockItems'));
    }

    public function itemManagement(Request $request)
    {
        $query    = Item::with('kategori');
        $search   = $request->search;
        $searchBy = $request->search_by;

        if ($request->filled('search')) {
            if ($searchBy === 'item') {
                $query->where('item_name', 'like', '%' . $search . '%');
            } elseif ($searchBy === 'category') {
                $query->whereHas('kategori', function ($k) use ($search) {
                    $k->where('nama_kategori', 'like', '%' . $search . '%');
                });
            } else {
                $query->where('item_name', 'like', '%' . $search . '%')
                      ->orWhereHas('kategori', function ($k) use ($search) {
                          $k->where('nama_kategori', 'like', '%' . $search . '%');
                      });
            }
        }

        $items      = $query->paginate(10)->appends($request->only(['search', 'search_by']));
        $categories = Kategori::all();

        return view('staff.item_management', compact('items', 'categories'));
    }

    public function activityLog(Request $request)
    {
        if (Auth::user()->role === 'Admin') {
            return redirect()->route('adminActivityLog');
        }

        $query = activity_log::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_user', 'like', '%' . $search . '%')
                  ->orWhere('nama_item', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('tgl_transaksi', $request->date);
        }

        $logs = $query->orderByDesc('tgl_transaksi')->paginate(10)->withQueryString();

        return view('staff.activity_log', compact('logs'));
    }

    public function itemProcess(Request $request)
    {
        $request->validate([
            'item_id'       => 'required|exists:items,id',
            'jenis_mutasi'  => 'required|in:Order In,Order Out',
            'perubahan_qty' => 'required|integer|min:1',
        ]);

        $item    = Item::findOrFail($request->item_id);
        $sebelum = $item->item_qty;

        if ($request->jenis_mutasi === 'Order In') {
            $item->item_qty += $request->perubahan_qty;
        } else {
            $item->item_qty = max(0, $item->item_qty - $request->perubahan_qty);
        }
        $item->save();

        activity_log::create([
            'nama_user'     => Auth::user()->name,
            'nama_item'     => $item->item_name,
            'jenis_mutasi'  => $request->jenis_mutasi,
            'sebelum_qty'   => $sebelum,
            'perubahan_qty' => $request->perubahan_qty,
            'tgl_transaksi' => now(),
        ]);

        return redirect()->route('staffItemManagement')->with('success', 'Transaksi berhasil dicatat.');
    }
}
