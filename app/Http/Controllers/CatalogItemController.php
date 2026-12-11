<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogItemRequest;
use App\Models\CatalogItem;
use Illuminate\Http\Request;

class CatalogItemController extends Controller
{
    public function index(Request $request)
    {
        $items = CatalogItem::query()
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'ilike', '%'.$request->query('search').'%'))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->query('type')))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->query('category')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->when(
                in_array($request->query('sort'), ['price_asc', 'price_desc'], true),
                fn ($q) => $q->orderBy('price', $request->query('sort') === 'price_desc' ? 'desc' : 'asc'),
                fn ($q) => $q->orderBy('name')
            )
            ->paginate(12)
            ->withQueryString();

        $categories = CatalogItem::query()->distinct()->orderBy('category')->pluck('category');

        return view('catalog.index', compact('items', 'categories'));
    }

    public function create()
    {
        return view('catalog.create', ['item' => new CatalogItem(['type' => 'servico', 'status' => 'ativo'])]);
    }

    public function store(CatalogItemRequest $request)
    {
        CatalogItem::create($this->clean($request->validated()));

        return redirect()->route('catalog.index')->with('success', 'Item cadastrado com sucesso!');
    }

    public function edit(CatalogItem $item)
    {
        return view('catalog.edit', compact('item'));
    }

    public function update(CatalogItemRequest $request, CatalogItem $item)
    {
        $item->update($this->clean($request->validated()));

        return redirect()->route('catalog.index')->with('success', 'Item atualizado com sucesso!');
    }

    public function destroy(CatalogItem $item)
    {
        if ($item->bookings()->exists()) {
            return back()->with('error', 'Este item já foi usado em agendamentos. Inative-o em vez de excluir.');
        }

        $item->delete();

        return redirect()->route('catalog.index')->with('success', 'Item excluído.');
    }

    /** Serviço não tem estoque; produto não tem duração. */
    private function clean(array $data): array
    {
        if ($data['type'] === 'servico') {
            $data['stock'] = null;
        } else {
            $data['duration_minutes'] = null;
        }
        return $data;
    }
}
