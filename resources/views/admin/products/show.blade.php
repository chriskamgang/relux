@extends('admin.layouts.app')
@section('title', $product->title)
@section('page-title', 'Detail produit')

@section('content')
<a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary mb-4" style="border-radius:10px;">
    <i class="bi bi-arrow-left me-1"></i> Retour
</a>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card-custom p-3">
            @if($product->images->count())
                <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner" style="border-radius:12px;">
                        @foreach($product->images as $i => $image)
                        <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                            <img src="{{ asset('storage/' . $image->path) }}" class="d-block w-100" style="height:360px;object-fit:cover;border-radius:12px;">
                        </div>
                        @endforeach
                    </div>
                    @if($product->images->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
                    <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
                    @endif
                </div>
            @else
                <div class="d-flex align-items-center justify-content-center" style="height:300px;background:#F1F3F5;border-radius:12px;">
                    <i class="bi bi-image" style="font-size:48px;color:#CED4DA;"></i>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card-custom p-4">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div>
                    <h4 class="mb-1" style="font-weight:700;">{{ $product->title }}</h4>
                    <span class="badge-status badge-{{ $product->status }}">{{ ucfirst($product->status) }}</span>
                    @if($product->is_negotiable)<span class="badge bg-info text-dark ms-1" style="font-size:12px;">Negociable</span>@endif
                </div>
                <h4 style="font-weight:700;color:var(--gold);">{{ number_format($product->price) }} FCFA</h4>
            </div>

            <hr>

            <div class="row g-3 mb-3" style="font-size:14px;">
                <div class="col-6"><span class="text-muted">Categorie:</span> <strong>{{ $product->category->name ?? '-' }}</strong></div>
                <div class="col-6"><span class="text-muted">Condition:</span> <strong>{{ ucfirst($product->condition ?? '-') }}</strong></div>
                <div class="col-6"><span class="text-muted">Marque:</span> <strong>{{ $product->brand ?? '-' }}</strong></div>
                <div class="col-6"><span class="text-muted">Taille:</span> <strong>{{ $product->size ?? '-' }}</strong></div>
                <div class="col-6"><span class="text-muted">Couleur:</span> <strong>{{ $product->color ?? '-' }}</strong></div>
                <div class="col-6"><span class="text-muted">Vues:</span> <strong>{{ $product->views_count }}</strong></div>
                <div class="col-6"><span class="text-muted">Favoris:</span> <strong>{{ $product->favorites->count() }}</strong></div>
                <div class="col-6"><span class="text-muted">Localisation:</span> <strong>{{ $product->city ?? '' }}, {{ $product->country ?? '-' }}</strong></div>
            </div>

            <hr>
            <h6 style="font-weight:600;">Description</h6>
            <p style="font-size:14px;color:#495057;">{{ $product->description ?? 'Aucune description.' }}</p>

            <hr>
            <h6 style="font-weight:600;">Vendeur</h6>
            <div class="d-flex align-items-center gap-3">
                @if($product->user->avatar ?? false)
                    <img src="{{ asset('storage/' . $product->user->avatar) }}" class="rounded-circle" style="width:44px;height:44px;object-fit:cover;">
                @else
                    <div class="avatar-sm" style="background:linear-gradient(135deg,#FFD700,#E5A100);">{{ strtoupper(substr($product->user->name ?? 'U', 0, 2)) }}</div>
                @endif
                <div>
                    <div style="font-weight:600;">{{ $product->user->name ?? 'Inconnu' }}</div>
                    <div style="font-size:13px;color:#868E96;">{{ $product->user->email ?? '' }}</div>
                </div>
                <a href="{{ route('admin.users.show', $product->user) }}" class="btn btn-sm btn-outline-gold ms-auto" style="border-radius:10px;">Voir profil</a>
            </div>

            <hr>
            <h6 style="font-weight:600;">Changer le statut</h6>
            <form method="POST" action="{{ route('admin.products.updateStatus', $product) }}" class="d-flex gap-2">
                @csrf @method('PATCH')
                <select name="status" class="form-select" style="width:auto;border-radius:10px;font-size:14px;">
                    @foreach(['active', 'sold', 'reserved', 'deleted'] as $s)
                        <option value="{{ $s }}" {{ $product->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-gold btn-sm px-3" style="border-radius:10px;">Mettre a jour</button>
            </form>
        </div>
    </div>
</div>
@endsection
