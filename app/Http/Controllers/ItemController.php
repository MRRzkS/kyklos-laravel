<?php

namespace App\Http\Controllers;

use App\Http\Requests\ItemRequest;
use App\Models\Item;
use App\Support\RecordStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        $items = Item::visible()
            ->when($search !== '', fn ($query) => $query->where(
                fn ($match) => $match->where('sku', 'like', "%{$search}%")
                    ->orWhere('item_name', 'like', "%{$search}%")
            ))
            ->orderBy('item_name')
            ->paginate(15)
            ->withQueryString();

        return view('master.items.index', compact('items', 'search'));
    }

    public function create(): View
    {
        return view('master.items.create', [
            'item' => new Item(['status' => RecordStatus::ACTIVE]),
        ]);
    }

    public function store(ItemRequest $request): RedirectResponse
    {
        Item::create($request->validated());

        return redirect()->route('items.index')->with('success', 'Barang baru berhasil disimpan.');
    }

    public function edit(Item $item): View
    {
        return view('master.items.edit', compact('item'));
    }

    public function update(ItemRequest $request, Item $item): RedirectResponse
    {
        $item->update($request->validated());

        return redirect()->route('items.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        $item->archive();

        return redirect()->route('items.index')->with('success', 'Barang berhasil diarsipkan.');
    }
}
