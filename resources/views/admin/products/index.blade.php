@extends('admin.layouts.app')
@section('title', 'Produits')
@section('page-title', 'Produits')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
    <form class="d-flex gap-2 flex-wrap" method="GET">
        <div class="position-relative search-box">
            <i class="bi bi-search"></i>
            <input type="text" name="search" placeholder="Rechercher un produit..." value="{{ request('search') }}" class="form-control">
        </div>
        <select name="status" class="form-select" style="width:auto;border-radius:10px;font-size:14px;" onchange="this.form.submit()">
            <option value="">Tous les statuts</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif</option>
            <option value="sold" {{ request('status') == 'sold' ? 'selected' : '' }}>Vendu</option>
            <option value="reserved" {{ request('status') == 'reserved' ? 'selected' : '' }}>Reserve</option>
        </select>
        <select name="category_id" class="form-select" style="width:auto;border-radius:10px;font-size:14px;" onchange="this.form.submit()">
            <option value="">Toutes les categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button class="btn btn-gold btn-sm px-3" style="border-radius:10px;">Filtrer</button>
    </form>
    <span class="text-muted" style="font-size:14px;">{{ $products->total() }} produit(s)</span>
</div>

<div class="card-custom">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="padding-left:24px;">Produit</th>
                    <th>Vendeur</th>
                    <th>Categorie</th>
                    <th>Prix</th>
                    <th>Favoris</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td style="padding-left:24px;">
                        <div class="d-flex align-items-center gap-3">
                            @if($product->images->first())
                                <img src="{{ asset('storage/' . $product->images->first()->path) }}" style="width:44px;height:44px;border-radius:10px;object-fit:cover;">
                            @else
                                <div style="width:44px;height:44px;border-radius:10px;background:#F1F3F5;display:flex;align-items:center;justify-content:center;"><i class="bi bi-image text-muted"></i></div>
                            @endif
                            <div>
                                <div style="font-weight:600;">{{ Str::limit($product->title, 28) }}</div>
                                @if($product->brand)<span style="font-size:12px;color:#868E96;">{{ $product->brand }}</span>@endif
                            </div>
                        </div>
                    </td>
                    <td style="font-size:13px;">{{ $product->user->name ?? '-' }}</td>
                    <td><span class="badge bg-light text-dark" style="font-size:12px;">{{ $product->category->name ?? '-' }}</span></td>
                    <td style="font-weight:600;">{{ number_format($product->price) }} FCFA</td>
                    <td><span class="badge bg-light text-danger"><i class="bi bi-heart-fill me-1"></i>{{ $product->favorites_count }}</span></td>
                    <td>
                        <span class="badge-status badge-{{ $product->status }}">{{ ucfirst($product->status) }}</span>
                    </td>
                    <td style="font-size:13px;">{{ $product->created_at->format('d/m/Y') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-outline-secondary" style="border-radius:8px;">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Supprimer ce produit ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" style="border-radius:8px;"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-5 text-muted">Aucun produit trouve.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $products->links() }}
</div>
@endsection
