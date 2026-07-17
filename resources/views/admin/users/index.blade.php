@extends('admin.layouts.app')
@section('title', 'Utilisateurs')
@section('page-title', 'Utilisateurs')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
    <form class="d-flex gap-2" method="GET">
        <div class="position-relative search-box">
            <i class="bi bi-search"></i>
            <input type="text" name="search" placeholder="Rechercher un utilisateur..." value="{{ request('search') }}" class="form-control">
        </div>
        <select name="country" class="form-select" style="width:auto;border-radius:10px;font-size:14px;" onchange="this.form.submit()">
            <option value="">Tous les pays</option>
            @foreach($countries as $country)
                <option value="{{ $country }}" {{ request('country') == $country ? 'selected' : '' }}>{{ $country }}</option>
            @endforeach
        </select>
        <button class="btn btn-gold btn-sm px-3" style="border-radius:10px;">Filtrer</button>
    </form>
    <span class="text-muted" style="font-size:14px;">{{ $users->total() }} utilisateur(s)</span>
</div>

<div class="card-custom">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="padding-left:24px;">Utilisateur</th>
                    <th>Email / Tel</th>
                    <th>Pays</th>
                    <th>Produits</th>
                    <th>Statut</th>
                    <th>Inscrit le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td style="padding-left:24px;">
                        <div class="d-flex align-items-center gap-3">
                            @if($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" class="avatar-sm" style="object-fit:cover;">
                            @else
                                <div class="avatar-sm" style="background:linear-gradient(135deg,#FFD700,#E5A100);">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                            @endif
                            <div>
                                <div style="font-weight:600;">{{ $user->name }}</div>
                                @if($user->is_admin)<span class="badge bg-warning text-dark" style="font-size:10px;">Admin</span>@endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-size:13px;">{{ $user->email }}</div>
                        <div style="font-size:12px;color:#868E96;">{{ $user->phone ?? '-' }}</div>
                    </td>
                    <td>{{ $user->country ?? '-' }}</td>
                    <td><span class="badge bg-light text-dark">{{ $user->products_count }}</span></td>
                    <td>
                        @if($user->is_active)
                            <span class="badge-status badge-active">Actif</span>
                        @else
                            <span class="badge-status badge-cancelled">Inactif</span>
                        @endif
                    </td>
                    <td style="font-size:13px;">{{ $user->created_at->format('d/m/Y') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-secondary" style="border-radius:8px;" title="Voir">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.users.toggleActive', $user) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm {{ $user->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}" style="border-radius:8px;" title="{{ $user->is_active ? 'Desactiver' : 'Activer' }}">
                                    <i class="bi bi-{{ $user->is_active ? 'pause' : 'play' }}-fill"></i>
                                </button>
                            </form>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" style="border-radius:8px;" title="Supprimer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5 text-muted">Aucun utilisateur trouve.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $users->links() }}
</div>
@endsection
