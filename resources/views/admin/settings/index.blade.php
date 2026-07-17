@extends('admin.layouts.app')
@section('title', 'Parametres')
@section('page-title', 'Parametres')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-custom">
            <div class="card-header">
                <span><i class="bi bi-credit-card me-2" style="color:var(--gold);"></i>Configuration KPay — Mobile Money</span>
                <span class="badge {{ $kpayMode === 'live' ? 'bg-success' : 'bg-warning text-dark' }}" style="font-size:12px;">
                    {{ $kpayMode === 'live' ? 'PRODUCTION' : 'TEST (Sandbox)' }}
                </span>
            </div>
            <div class="p-4">
                <form method="POST" action="{{ route('admin.settings.update') }}">
                    @csrf @method('PUT')

                    {{-- Mode --}}
                    <div class="mb-4">
                        <label class="form-label" style="font-size:14px;font-weight:600;">Environnement</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="kpay_mode" value="test" id="modeTest" {{ $kpayMode !== 'live' ? 'checked' : '' }}>
                                <label class="form-check-label" for="modeTest">
                                    <span class="badge bg-warning text-dark me-1">TEST</span> Sandbox — aucun argent reel
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="kpay_mode" value="live" id="modeLive" {{ $kpayMode === 'live' ? 'checked' : '' }}>
                                <label class="form-check-label" for="modeLive">
                                    <span class="badge bg-success me-1">LIVE</span> Production — transactions reelles
                                </label>
                            </div>
                        </div>
                    </div>

                    <hr>

                    {{-- Commission --}}
                    <div class="mb-4 p-3" style="background:#FAFBFC;border-radius:14px;border:1px solid #F1F3F5;">
                        <label class="form-label" style="font-size:14px;font-weight:600;">
                            <i class="bi bi-percent me-1 text-muted"></i> Commission sur les ventes
                        </label>
                        <div class="d-flex align-items-center gap-3">
                            <div class="input-group" style="max-width:200px;">
                                <input type="number" name="sales_commission" class="form-control" style="border-radius:10px 0 0 10px;font-size:18px;font-weight:700;text-align:center;"
                                       value="{{ $commission }}" min="0" max="50" step="0.5">
                                <span class="input-group-text" style="border-radius:0 10px 10px 0;font-weight:700;font-size:18px;background:var(--gold-light);color:var(--gold-dark);border-color:#F1F3F5;">%</span>
                            </div>
                            <div style="font-size:13px;color:#868E96;">
                                Pourcentage preleve sur chaque vente.<br>
                                <strong>Exemple :</strong> sur une vente de <strong>10 000 FCFA</strong> a <strong>{{ $commission }}%</strong>,
                                Relux percoit <strong>{{ number_format(10000 * $commission / 100) }} FCFA</strong>,
                                le vendeur recoit <strong>{{ number_format(10000 - 10000 * $commission / 100) }} FCFA</strong>.
                            </div>
                        </div>
                    </div>

                    <hr>

                    {{-- API Key --}}
                    <div class="mb-3">
                        <label class="form-label" style="font-size:14px;font-weight:600;">
                            <i class="bi bi-key me-1 text-muted"></i> Cle API (X-API-Key)
                        </label>
                        <div class="input-group">
                            <input type="password" name="kpay_api_key" class="form-control" style="border-radius:10px 0 0 10px;font-family:monospace;font-size:14px;"
                                   value="{{ $settings['kpay_api_key'] }}"
                                   placeholder="kpay_test_xxxx ou kpay_live_xxxx" id="apiKeyInput">
                            <button type="button" class="btn btn-outline-secondary" style="border-radius:0 10px 10px 0;" onclick="togglePassword('apiKeyInput', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="form-text">Prefixe <code>kpay_test_</code> pour sandbox, <code>kpay_live_</code> pour production.</div>
                    </div>

                    {{-- Secret Key --}}
                    <div class="mb-3">
                        <label class="form-label" style="font-size:14px;font-weight:600;">
                            <i class="bi bi-shield-lock me-1 text-muted"></i> Cle Secrete (X-Secret-Key)
                        </label>
                        <div class="input-group">
                            <input type="password" name="kpay_secret_key" class="form-control" style="border-radius:10px 0 0 10px;font-family:monospace;font-size:14px;"
                                   value="{{ $settings['kpay_secret_key'] }}"
                                   placeholder="sk_test_xxxx ou sk_live_xxxx" id="secretKeyInput">
                            <button type="button" class="btn btn-outline-secondary" style="border-radius:0 10px 10px 0;" onclick="togglePassword('secretKeyInput', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="form-text">Prefixe <code>sk_test_</code> pour sandbox, <code>sk_live_</code> pour production.</div>
                    </div>

                    {{-- Webhook Secret --}}
                    <div class="mb-4">
                        <label class="form-label" style="font-size:14px;font-weight:600;">
                            <i class="bi bi-arrow-repeat me-1 text-muted"></i> Secret Webhook
                        </label>
                        <div class="input-group">
                            <input type="password" name="kpay_webhook_secret" class="form-control" style="border-radius:10px 0 0 10px;font-family:monospace;font-size:14px;"
                                   value="{{ $settings['kpay_webhook_secret'] }}"
                                   placeholder="Votre secret webhook KPay" id="webhookSecretInput">
                            <button type="button" class="btn btn-outline-secondary" style="border-radius:0 10px 10px 0;" onclick="togglePassword('webhookSecretInput', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="form-text">Utilise pour verifier la signature HMAC-SHA256 des webhooks.</div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-gold px-4" style="border-radius:10px;">
                            <i class="bi bi-check-lg me-1"></i> Enregistrer
                        </button>
                    </div>
                </form>

                <hr>

                {{-- Test Connection --}}
                <form method="POST" action="{{ route('admin.settings.testKpay') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-gold" style="border-radius:10px;">
                        <i class="bi bi-wifi me-1"></i> Tester la connexion KPay
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        {{-- Guide --}}
        <div class="card-custom p-4 mb-4">
            <h6 style="font-weight:700;" class="mb-3"><i class="bi bi-info-circle me-2" style="color:var(--gold);"></i>Guide de configuration</h6>
            <div style="font-size:13px;color:#495057;">
                <div class="mb-3">
                    <strong>1. Creer un compte KPay</strong><br>
                    Rendez-vous sur <code>admin.kpay.site</code> et creez une application.
                </div>
                <div class="mb-3">
                    <strong>2. Recuperer vos cles</strong><br>
                    Dans le tableau de bord KPay, section <em>API Keys</em>, copiez votre cle API et cle secrete.
                </div>
                <div class="mb-3">
                    <strong>3. Configurer le webhook</strong><br>
                    URL de callback :<br>
                    <code style="font-size:11px;word-break:break-all;">{{ url('/api/webhooks/kpay') }}</code>
                </div>
                <div class="mb-3">
                    <strong>4. Tester</strong><br>
                    Utilisez les cles <code>kpay_test_</code> en sandbox avant de passer en production.
                </div>
            </div>
        </div>

        {{-- Providers --}}
        <div class="card-custom p-4">
            <h6 style="font-weight:700;" class="mb-3"><i class="bi bi-phone me-2" style="color:var(--green);"></i>Operateurs supportes</h6>
            <div style="font-size:13px;">
                <div class="d-flex justify-content-between mb-2 py-1" style="border-bottom:1px solid #F1F3F5;">
                    <span>Cameroun</span>
                    <span class="text-muted">MTN, Orange</span>
                </div>
                <div class="d-flex justify-content-between mb-2 py-1" style="border-bottom:1px solid #F1F3F5;">
                    <span>Cote d'Ivoire</span>
                    <span class="text-muted">MTN, Orange</span>
                </div>
                <div class="d-flex justify-content-between mb-2 py-1" style="border-bottom:1px solid #F1F3F5;">
                    <span>Senegal</span>
                    <span class="text-muted">Free, Orange</span>
                </div>
                <div class="d-flex justify-content-between mb-2 py-1" style="border-bottom:1px solid #F1F3F5;">
                    <span>Gabon</span>
                    <span class="text-muted">Airtel</span>
                </div>
                <div class="d-flex justify-content-between mb-2 py-1" style="border-bottom:1px solid #F1F3F5;">
                    <span>Congo</span>
                    <span class="text-muted">Airtel, MTN</span>
                </div>
                <div class="d-flex justify-content-between mb-2 py-1" style="border-bottom:1px solid #F1F3F5;">
                    <span>RD Congo</span>
                    <span class="text-muted">Vodacom, Airtel, Orange</span>
                </div>
                <div class="d-flex justify-content-between mb-2 py-1" style="border-bottom:1px solid #F1F3F5;">
                    <span>Benin</span>
                    <span class="text-muted">MTN, Moov</span>
                </div>
                <div class="d-flex justify-content-between mb-2 py-1">
                    <span>+ Kenya, Rwanda, Ouganda, Zambie...</span>
                    <span></span>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>
@endpush
@endsection
