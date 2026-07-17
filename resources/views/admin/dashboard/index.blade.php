@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Utilisateurs</div>
                    <div class="stat-value">{{ number_format($stats['users']) }}</div>
                    <div class="stat-change text-success"><i class="bi bi-arrow-up"></i> {{ $stats['new_users_today'] }} aujourd'hui</div>
                </div>
                <div class="stat-icon" style="background:#E8F5E9;color:#00875A;"><i class="bi bi-people-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Produits actifs</div>
                    <div class="stat-value">{{ number_format($stats['active_products']) }}</div>
                    <div class="stat-change text-success"><i class="bi bi-arrow-up"></i> {{ $stats['new_products_today'] }} aujourd'hui</div>
                </div>
                <div class="stat-icon" style="background:#FFF3D6;color:#E5A100;"><i class="bi bi-box-seam-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Commandes</div>
                    <div class="stat-value">{{ number_format($stats['total_orders']) }}</div>
                    <div class="stat-change text-warning"><i class="bi bi-clock"></i> {{ $stats['pending_orders'] }} en attente</div>
                </div>
                <div class="stat-icon" style="background:#EDE7F6;color:#7C4DFF;"><i class="bi bi-receipt"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Chiffre d'affaires</div>
                    <div class="stat-value" style="font-size:22px;">{{ number_format($stats['revenue']) }} <small style="font-size:14px;">FCFA</small></div>
                    <div class="stat-change text-success"><i class="bi bi-arrow-up"></i> Ce mois</div>
                </div>
                <div class="stat-icon" style="background:#FFEBEE;color:#E63946;"><i class="bi bi-cash-stack"></i></div>
            </div>
        </div>
    </div>
</div>

{{-- Commission Banner --}}
@if($stats['commission_total'] > 0)
<div class="mb-4 p-3 d-flex align-items-center justify-content-between" style="background:linear-gradient(135deg,#FFF8E7,#FFF3D6);border-radius:14px;">
    <div class="d-flex align-items-center gap-3">
        <div class="stat-icon" style="background:var(--gold);color:#fff;width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;">
            <i class="bi bi-percent"></i>
        </div>
        <div>
            <div style="font-size:13px;color:#868E96;font-weight:500;">Total des commissions gagnees</div>
            <div style="font-size:24px;font-weight:800;color:var(--gold-dark);">{{ number_format($stats['commission_total']) }} FCFA</div>
        </div>
    </div>
    <a href="{{ route('admin.settings.index') }}" class="btn btn-sm btn-outline-gold" style="border-radius:10px;">
        <i class="bi bi-gear me-1"></i> Configurer
    </a>
</div>
@endif

<div class="row g-4">
    <!-- Recent Products -->
    <div class="col-xl-8">
        <div class="card-custom">
            <div class="card-header">
                <span><i class="bi bi-box-seam me-2"></i>Derniers produits</span>
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-gold">Voir tout</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="padding-left:24px;">Produit</th>
                            <th>Vendeur</th>
                            <th>Prix</th>
                            <th>Statut</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentProducts as $product)
                        <tr>
                            <td style="padding-left:24px;">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-sm" style="background:#F1F3F5;color:#868E96;font-size:12px;">
                                        <i class="bi bi-image"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight:600;">{{ Str::limit($product->title, 30) }}</div>
                                        <div style="font-size:12px;color:#868E96;">{{ $product->category->name ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $product->user->name ?? '-' }}</td>
                            <td style="font-weight:600;color:#E5A100;">{{ number_format($product->price) }} FCFA</td>
                            <td><span class="badge-status badge-{{ $product->status }}">{{ ucfirst($product->status) }}</span></td>
                            <td style="color:#868E96;font-size:13px;">{{ $product->created_at->format('d/m/Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">Aucun produit</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Users -->
    <div class="col-xl-4">
        <div class="card-custom">
            <div class="card-header">
                <span><i class="bi bi-people me-2"></i>Nouveaux membres</span>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-gold">Voir tout</a>
            </div>
            <div class="p-3">
                @forelse($recentUsers as $user)
                <div class="d-flex align-items-center gap-3 p-2 rounded-3 mb-2" style="background:#F8F9FA;">
                    <div class="avatar-sm" style="background:linear-gradient(135deg,#FFD700,#E5A100);">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div class="flex-grow-1">
                        <div style="font-weight:600;font-size:14px;">{{ $user->name }}</div>
                        <div style="font-size:12px;color:#868E96;">{{ $user->city ?? 'Non renseigne' }} &middot; {{ $user->created_at->diffForHumans() }}</div>
                    </div>
                </div>
                @empty
                <p class="text-center text-muted py-3">Aucun utilisateur</p>
                @endforelse
            </div>
        </div>

        <!-- Categories -->
        <div class="card-custom mt-4">
            <div class="card-header">
                <span><i class="bi bi-tags me-2"></i>Categories</span>
            </div>
            <div class="p-3">
                @foreach($categories as $cat)
                <div class="d-flex justify-content-between align-items-center py-2 px-2">
                    <span style="font-size:14px;">{{ $cat->name }}</span>
                    <span class="badge bg-light text-dark" style="font-size:12px;">{{ $cat->products_count }} produits</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
