<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;

class ItemController extends Controller
{
    public function Item(Request $request)
    {
        $query    = Item::with('kategori');
        $search   = $request->search;
        $searchBy = $request->search_by; // 'item' | 'category' | null (both)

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

        return view('admin.item_management', compact('items', 'categories'));
    }

    public function addItems(Request $request)
    {
        $request->validate([
            'items'               => 'required|array|min:1|max:3',
            'items.*.item_name'   => 'required|string|max:100',
            'items.*.id_kategori' => 'required|exists:kategoris,id',
            'items.*.item_qty'    => 'required|integer|min:0',
        ]);

        foreach ($request->items as $itemData) {
            Item::create([
                'item_name'   => $itemData['item_name'],
                'id_kategori' => $itemData['id_kategori'],
                'item_qty'    => $itemData['item_qty'],
            ]);
        }

        return redirect()->back()->with('success', 'Item berhasil ditambahkan.');
    }

    public function editItem(Request $request, $id)
    {
        $request->validate([
            'item_name'   => 'required|string|max:100',
            'id_kategori' => 'required|exists:kategoris,id',
            'item_qty'    => 'required|integer|min:0',
        ]);

        $item = Item::findOrFail($id);
        $item->item_name   = $request->item_name;
        $item->id_kategori = $request->id_kategori;
        $item->item_qty    = $request->item_qty;
        $item->save();

        return redirect()->route('adminItemManagement')->with('success', 'Item berhasil diperbarui.');
    }

    public function deleteItem($id)
    {
        Item::destroy($id);
        return redirect()->route('adminItemManagement')->with('success', 'Item berhasil dihapus.');
    }

    public function bulkDeleteItems(Request $request)
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'integer']);
        Item::whereIn('id', $request->ids)->delete();
        return redirect()->route('adminItemManagement')->with('success', 'Item terpilih berhasil dihapus.');
    }
}
