@extends('admin.layouts.app')
@section('title', 'Commande ' . $order->order_number)
@section('page-title', 'Detail commande')

@section('content')
<a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary mb-4" style="border-radius:10px;">
    <i class="bi bi-arrow-left me-1"></i> Retour
</a>

<div class="row g-4">
    <div class="col-lg-8">
        {{-- Order Info --}}
        <div class="card-custom p-4 mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h5 style="font-weight:700;margin:0;">{{ $order->order_number }}</h5>
                    <span style="font-size:13px;color:#868E96;">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <span class="badge-status badge-{{ $order->status }}" style="font-size:14px;padding:8px 16px;">{{ ucfirst($order->status) }}</span>
            </div>
            <hr>

            {{-- Product --}}
            <h6 style="font-weight:600;" class="mb-3">Produit</h6>
            <div class="d-flex align-items-center gap-3 mb-4">
                @if($order->product && $order->product->images->first())
                    <img src="{{ asset('storage/' . $order->product->images->first()->path) }}" style="width:80px;height:80px;border-radius:12px;object-fit:cover;">
                @else
                    <div style="width:80px;height:80px;border-radius:12px;background:#F1F3F5;display:flex;align-items:center;justify-content:center;"><i class="bi bi-image" style="font-size:28px;color:#CED4DA;"></i></div>
                @endif
                <div>
                    <div style="font-weight:600;font-size:16px;">{{ $order->product->title ?? 'Produit supprime' }}</div>
                    <div style="font-size:22px;font-weight:700;color:var(--gold);">{{ number_format($order->amount) }} FCFA</div>
                </div>
            </div>

            {{-- Commission --}}
            @if($order->commission_rate > 0)
            <div class="p-3 mb-4" style="background:#FAFBFC;border-radius:12px;border:1px solid #F1F3F5;">
                <div class="row g-2" style="font-size:14px;">
                    <div class="col-4 text-center">
                        <div class="text-muted mb-1">Montant total</div>
                        <div style="font-size:18px;font-weight:700;">{{ number_format($order->amount) }} FCFA</div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="text-muted mb-1">Commission ({{ $order->commission_rate }}%)</div>
                        <div style="font-size:18px;font-weight:700;color:var(--gold);">{{ number_format($order->commission_amount) }} FCFA</div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="text-muted mb-1">Vendeur recoit</div>
                        <div style="font-size:18px;font-weight:700;color:var(--green);">{{ number_format($order->seller_amount) }} FCFA</div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Delivery --}}
            <h6 style="font-weight:600;" class="mb-3">Livraison</h6>
            <div class="row g-3" style="font-size:14px;">
                <div class="col-6"><span class="text-muted">Mode:</span> <strong>{{ $order->delivery_option ?? '-' }}</strong></div>
                <div class="col-6"><span class="text-muted">Adresse:</span> <strong>{{ $order->delivery_address ?? '-' }}</strong></div>
                <div class="col-6"><span class="text-muted">Ville:</span> <strong>{{ $order->delivery_city ?? '-' }}</strong></div>
                <div class="col-6"><span class="text-muted">Telephone:</span> <strong>{{ $order->delivery_phone ?? '-' }}</strong></div>
            </div>

            <hr>

            {{-- Payment --}}
            <h6 style="font-weight:600;" class="mb-3">Paiement</h6>
            <div class="row g-3" style="font-size:14px;">
                <div class="col-6"><span class="text-muted">Methode:</span> <strong>{{ $order->payment_method ?? '-' }}</strong></div>
                <div class="col-6"><span class="text-muted">Statut:</span> <strong>{{ ucfirst($order->payment_status ?? '-') }}</strong></div>
                <div class="col-6"><span class="text-muted">Transaction ID:</span> <strong>{{ $order->transaction_id ?? '-' }}</strong></div>
            </div>
        </div>

        {{-- Review --}}
        @if($order->review)
        <div class="card-custom p-4">
            <h6 style="font-weight:600;" class="mb-3">Avis</h6>
            <div class="d-flex gap-2 mb-2">
                @for($i = 1; $i <= 5; $i++)
                    <i class="bi bi-star{{ $i <= $order->review->rating ? '-fill' : '' }}" style="color:#FFD700;font-size:18px;"></i>
                @endfor
                <span class="ms-2" style="font-weight:600;">{{ $order->review->rating }}/5</span>
            </div>
            <p style="font-size:14px;color:#495057;">{{ $order->review->comment ?? 'Aucun commentaire.' }}</p>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        {{-- Buyer & Seller --}}
        <div class="card-custom p-4 mb-4">
            <h6 style="font-weight:600;" class="mb-3">Acheteur</h6>
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="avatar-sm" style="background:linear-gradient(135deg,#00875A,#2D9B6E);">{{ strtoupper(substr($order->buyer->name ?? 'U', 0, 2)) }}</div>
                <div>
                    <div style="font-weight:600;">{{ $order->buyer->name ?? 'Inconnu' }}</div>
                    <div style="font-size:13px;color:#868E96;">{{ $order->buyer->email ?? '' }}</div>
                </div>
            </div>

            <hr>

            <h6 style="font-weight:600;" class="mb-3">Vendeur</h6>
            <div class="d-flex align-items-center gap-3">
                <div class="avatar-sm" style="background:linear-gradient(135deg,#FFD700,#E5A100);">{{ strtoupper(substr($order->seller->name ?? 'U', 0, 2)) }}</div>
                <div>
                    <div style="font-weight:600;">{{ $order->seller->name ?? 'Inconnu' }}</div>
                    <div style="font-size:13px;color:#868E96;">{{ $order->seller->email ?? '' }}</div>
                </div>
            </div>
        </div>

        {{-- Status Update --}}
        <div class="card-custom p-4">
            <h6 style="font-weight:600;" class="mb-3">Modifier le statut</h6>
            <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}">
                @csrf @method('PATCH')
                <select name="status" class="form-select mb-3" style="border-radius:10px;">
                    @foreach(['pending', 'paid', 'shipped', 'delivered', 'completed', 'cancelled', 'refunded'] as $s)
                        <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-gold w-100" style="border-radius:10px;">Mettre a jour</button>
            </form>
        </div>

        {{-- Timeline --}}
        <div class="card-custom p-4 mt-4">
            <h6 style="font-weight:600;" class="mb-3">Chronologie</h6>
            <div style="font-size:13px;">
                <div class="d-flex gap-2 mb-2">
                    <i class="bi bi-circle-fill" style="font-size:8px;margin-top:6px;color:var(--gold);"></i>
                    <div><strong>Cree</strong><br><span class="text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</span></div>
                </div>
                @if($order->paid_at)
                <div class="d-flex gap-2 mb-2">
                    <i class="bi bi-circle-fill" style="font-size:8px;margin-top:6px;color:var(--green);"></i>
                    <div><strong>Paye</strong><br><span class="text-muted">{{ \Carbon\Carbon::parse($order->paid_at)->format('d/m/Y H:i') }}</span></div>
                </div>
                @endif
                @if($order->shipped_at)
                <div class="d-flex gap-2 mb-2">
                    <i class="bi bi-circle-fill" style="font-size:8px;margin-top:6px;color:#4DABF7;"></i>
                    <div><strong>Expedie</strong><br><span class="text-muted">{{ \Carbon\Carbon::parse($order->shipped_at)->format('d/m/Y H:i') }}</span></div>
                </div>
                @endif
                @if($order->delivered_at)
                <div class="d-flex gap-2 mb-2">
                    <i class="bi bi-circle-fill" style="font-size:8px;margin-top:6px;color:var(--green);"></i>
                    <div><strong>Livre</strong><br><span class="text-muted">{{ \Carbon\Carbon::parse($order->delivered_at)->format('d/m/Y H:i') }}</span></div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
