@extends('admin.layouts.app')
@section('title', 'Commandes')
@section('page-title', 'Commandes')

@section('content')
<div class="d-flex flex-wrap gap-2 mb-4">
    @foreach($statusCounts as $key => $count)
    <a href="{{ $key === 'all' ? route('admin.orders.index') : route('admin.orders.index', ['status' => $key]) }}"
       class="btn btn-sm {{ (request('status') == $key || (!request('status') && $key == 'all')) ? 'btn-gold' : 'btn-outline-secondary' }}"
       style="border-radius:20px;padding:6px 16px;font-size:13px;">
        {{ ucfirst($key === 'all' ? 'Toutes' : $key) }}
        <span class="badge {{ (request('status') == $key || (!request('status') && $key == 'all')) ? 'bg-white text-dark' : 'bg-light text-dark' }} ms-1">{{ $count }}</span>
    </a>
    @endforeach
</div>

<div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
    <form class="d-flex gap-2" method="GET">
        @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        <div class="position-relative search-box">
            <i class="bi bi-search"></i>
            <input type="text" name="search" placeholder="Rechercher par N° commande..." value="{{ request('search') }}" class="form-control">
        </div>
        <button class="btn btn-gold btn-sm px-3" style="border-radius:10px;">Rechercher</button>
    </form>
    <span class="text-muted" style="font-size:14px;">{{ $orders->total() }} commande(s)</span>
</div>

<div class="card-custom">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="padding-left:24px;">N° Commande</th>
                    <th>Produit</th>
                    <th>Acheteur</th>
                    <th>Vendeur</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td style="padding-left:24px;font-weight:600;font-size:13px;">{{ $order->order_number }}</td>
                    <td style="font-size:13px;">{{ Str::limit($order->product->title ?? '-', 25) }}</td>
                    <td style="font-size:13px;">{{ $order->buyer->name ?? '-' }}</td>
                    <td style="font-size:13px;">{{ $order->seller->name ?? '-' }}</td>
                    <td>
                        <div style="font-weight:600;">{{ number_format($order->amount) }} FCFA</div>
                        @if($order->commission_amount > 0)
                        <div style="font-size:11px;color:var(--gold);">{{ $order->commission_rate }}% = {{ number_format($order->commission_amount) }}</div>
                        @endif
                    </td>
                    <td>
                        <span class="badge-status badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                    </td>
                    <td style="font-size:13px;">{{ $order->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary" style="border-radius:8px;">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-5 text-muted">Aucune commande trouvee.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $orders->links() }}
</div>
@endsection
