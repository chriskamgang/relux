@extends('admin.layouts.app')
@section('title', $user->name)
@section('page-title', 'Detail utilisateur')

@section('content')
<a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary mb-4" style="border-radius:10px;">
    <i class="bi bi-arrow-left me-1"></i> Retour
</a>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-custom p-4 text-center">
            @if($user->avatar)
                <img src="{{ asset('storage/' . $user->avatar) }}" class="rounded-circle mb-3" style="width:100px;height:100px;object-fit:cover;">
            @else
                <div class="mx-auto mb-3" style="width:100px;height:100px;border-radius:50%;background:linear-gradient(135deg,#FFD700,#E5A100);display:flex;align-items:center;justify-content:center;font-size:36px;color:#fff;font-weight:700;">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
            @endif
            <h5 class="mb-1">{{ $user->name }}</h5>
            <p class="text-muted mb-2" style="font-size:14px;">{{ $user->email }}</p>
            @if($user->is_admin)<span class="badge bg-warning text-dark">Admin</span>@endif
            @if($user->is_active)<span class="badge bg-success">Actif</span>@else<span class="badge bg-danger">Inactif</span>@endif

            <hr>
            <div class="row text-center g-3">
                <div class="col-4">
                    <div style="font-size:24px;font-weight:700;color:var(--dark);">{{ $user->products_count }}</div>
                    <div style="font-size:12px;color:#868E96;">Produits</div>
                </div>
                <div class="col-4">
                    <div style="font-size:24px;font-weight:700;color:var(--dark);">{{ $user->favorites_count }}</div>
                    <div style="font-size:12px;color:#868E96;">Favoris</div>
                </div>
                <div class="col-4">
                    <div style="font-size:24px;font-weight:700;color:var(--gold);">{{ number_format($user->total_sales) }}</div>
                    <div style="font-size:12px;color:#868E96;">Ventes (FCFA)</div>
                </div>
            </div>
            <hr>
            <div class="text-start" style="font-size:14px;">
                <div class="mb-2"><i class="bi bi-phone me-2 text-muted"></i>{{ $user->phone ?? 'Non renseigne' }}</div>
                <div class="mb-2"><i class="bi bi-geo-alt me-2 text-muted"></i>{{ $user->city ?? '' }} {{ $user->country ?? 'Non renseigne' }}</div>
                <div class="mb-2"><i class="bi bi-star me-2 text-muted"></i>{{ $user->average_rating ? number_format($user->average_rating, 1) . '/5' : 'Pas encore note' }}</div>
                <div><i class="bi bi-calendar me-2 text-muted"></i>Inscrit le {{ $user->created_at->format('d/m/Y') }}</div>
            </div>
            <hr>
            <div class="d-flex gap-2 justify-content-center">
                <form method="POST" action="{{ route('admin.users.toggleActive', $user) }}">
                    @csrf @method('PATCH')
                    <button class="btn btn-sm {{ $user->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}" style="border-radius:10px;">
                        <i class="bi bi-{{ $user->is_active ? 'pause' : 'play' }}-fill me-1"></i>{{ $user->is_active ? 'Desactiver' : 'Activer' }}
                    </button>
                </form>
                @if($user->id !== auth()->id())
                <form method="POST" action="{{ route('admin.users.toggleAdmin', $user) }}">
                    @csrf @method('PATCH')
                    <button class="btn btn-sm btn-outline-gold" style="border-radius:10px;">
                        <i class="bi bi-shield me-1"></i>{{ $user->is_admin ? 'Retirer admin' : 'Rendre admin' }}
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-custom">
            <div class="card-header">
                <span>Derniers produits</span>
                <span class="badge bg-light text-dark">{{ $user->products_count }}</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="padding-left:24px;">Produit</th>
                            <th>Prix</th>
                            <th>Statut</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($user->products as $product)
                        <tr>
                            <td style="padding-left:24px;">
                                <div class="d-flex align-items-center gap-3">
                                    @if($product->images->first())
                                        <img src="{{ asset('storage/' . $product->images->first()->path) }}" style="width:40px;height:40px;border-radius:8px;object-fit:cover;">
                                    @else
                                        <div style="width:40px;height:40px;border-radius:8px;background:#F1F3F5;display:flex;align-items:center;justify-content:center;"><i class="bi bi-image text-muted"></i></div>
                                    @endif
                                    <span style="font-weight:500;">{{ Str::limit($product->title, 30) }}</span>
                                </div>
                            </td>
                            <td style="font-weight:600;">{{ number_format($product->price) }} FCFA</td>
                            <td>
                                <span class="badge-status badge-{{ $product->status }}">{{ ucfirst($product->status) }}</span>
                            </td>
                            <td style="font-size:13px;">{{ $product->created_at->format('d/m/Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-4 text-muted">Aucun produit.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
