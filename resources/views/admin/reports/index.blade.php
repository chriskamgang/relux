@extends('admin.layouts.app')
@section('title', 'Rapports')
@section('page-title', 'Rapports & Statistiques')

@section('content')
<div class="row g-4">
    {{-- Top Sellers --}}
    <div class="col-lg-6">
        <div class="card-custom">
            <div class="card-header">
                <span><i class="bi bi-trophy me-2" style="color:var(--gold);"></i>Meilleurs vendeurs</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="padding-left:24px;">#</th>
                            <th>Vendeur</th>
                            <th>Ventes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topSellers as $i => $seller)
                        <tr>
                            <td style="padding-left:24px;">
                                @if($i < 3)
                                    <span style="font-size:18px;">{{ ['🥇','🥈','🥉'][$i] }}</span>
                                @else
                                    <span class="text-muted">{{ $i + 1 }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-sm" style="background:linear-gradient(135deg,#FFD700,#E5A100);width:32px;height:32px;font-size:12px;">{{ strtoupper(substr($seller->name, 0, 2)) }}</div>
                                    <span style="font-weight:500;">{{ $seller->name }}</span>
                                </div>
                            </td>
                            <td><span class="badge bg-success" style="font-size:13px;">{{ $seller->sold_count }}</span></td>
                        </tr>
                        @endforeach
                        @if($topSellers->isEmpty())
                        <tr><td colspan="3" class="text-center py-4 text-muted">Aucune vente encore.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Top Categories --}}
    <div class="col-lg-6">
        <div class="card-custom">
            <div class="card-header">
                <span><i class="bi bi-tags me-2" style="color:var(--green);"></i>Categories populaires</span>
            </div>
            <div class="p-4">
                @foreach($topCategories as $cat)
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        @if($cat->icon)<i class="bi {{ $cat->icon }}" style="color:var(--gold);"></i>@endif
                        <span style="font-weight:500;">{{ $cat->name }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="progress" style="width:120px;height:8px;border-radius:4px;">
                            <div class="progress-bar" style="width:{{ $topCategories->max('products_count') > 0 ? ($cat->products_count / $topCategories->max('products_count') * 100) : 0 }}%;background:var(--gold);border-radius:4px;"></div>
                        </div>
                        <span class="badge bg-light text-dark">{{ $cat->products_count }}</span>
                    </div>
                </div>
                @endforeach
                @if($topCategories->isEmpty())
                <p class="text-center text-muted">Aucune categorie.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Monthly Orders --}}
    <div class="col-lg-8">
        <div class="card-custom">
            <div class="card-header">
                <span><i class="bi bi-graph-up me-2" style="color:var(--gold);"></i>Commandes mensuelles</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="padding-left:24px;">Mois</th>
                            <th>Commandes</th>
                            <th>Revenus</th>
                            <th>Tendance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($monthlyOrders as $month)
                        <tr>
                            <td style="padding-left:24px;font-weight:600;">{{ $month->month }}</td>
                            <td><span class="badge bg-light text-dark">{{ $month->count }}</span></td>
                            <td style="font-weight:600;color:var(--gold);">{{ number_format($month->revenue ?? 0) }} FCFA</td>
                            <td>
                                <div class="progress" style="width:100px;height:8px;border-radius:4px;">
                                    <div class="progress-bar" style="width:{{ $monthlyOrders->max('count') > 0 ? ($month->count / $monthlyOrders->max('count') * 100) : 0 }}%;background:var(--green);border-radius:4px;"></div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @if($monthlyOrders->isEmpty())
                        <tr><td colspan="4" class="text-center py-4 text-muted">Aucune commande encore.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Users by Country --}}
    <div class="col-lg-4">
        <div class="card-custom">
            <div class="card-header">
                <span><i class="bi bi-globe-americas me-2" style="color:var(--green);"></i>Utilisateurs par pays</span>
            </div>
            <div class="p-4">
                @foreach($usersByCountry as $entry)
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span style="font-weight:500;">{{ $entry->country }}</span>
                    <div class="d-flex align-items-center gap-2">
                        <div class="progress" style="width:80px;height:8px;border-radius:4px;">
                            <div class="progress-bar" style="width:{{ $usersByCountry->max('count') > 0 ? ($entry->count / $usersByCountry->max('count') * 100) : 0 }}%;background:var(--gold);border-radius:4px;"></div>
                        </div>
                        <span class="badge bg-light text-dark">{{ $entry->count }}</span>
                    </div>
                </div>
                @endforeach
                @if($usersByCountry->isEmpty())
                <p class="text-center text-muted">Aucune donnee.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
