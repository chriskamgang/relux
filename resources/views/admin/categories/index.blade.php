@extends('admin.layouts.app')
@section('title', 'Categories')
@section('page-title', 'Categories')

@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card-custom">
            <div class="card-header">
                <span>Nouvelle categorie</span>
            </div>
            <div class="p-4">
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" style="font-size:14px;font-weight:600;">Nom</label>
                        <input type="text" name="name" class="form-control" style="border-radius:10px;" required placeholder="Ex: Vetements">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-size:14px;font-weight:600;">Icone (Bootstrap Icons)</label>
                        <input type="text" name="icon" class="form-control" style="border-radius:10px;" placeholder="Ex: bi-bag">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-size:14px;font-weight:600;">Categorie parente</label>
                        <select name="parent_id" class="form-select" style="border-radius:10px;">
                            <option value="">Aucune (categorie principale)</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-gold w-100" style="border-radius:10px;">
                        <i class="bi bi-plus-lg me-1"></i> Ajouter
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card-custom">
            <div class="card-header">
                <span>Liste des categories</span>
                <span class="badge bg-light text-dark">{{ $categories->count() }}</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="padding-left:24px;">Categorie</th>
                            <th>Produits</th>
                            <th>Sous-cat.</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                        <tr>
                            <td style="padding-left:24px;">
                                <div class="d-flex align-items-center gap-2">
                                    @if($category->icon)
                                        <i class="bi {{ $category->icon }}" style="font-size:20px;color:var(--gold);"></i>
                                    @endif
                                    <strong>{{ $category->name }}</strong>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark">{{ $category->products_count }}</span></td>
                            <td><span class="badge bg-light text-dark">{{ $category->children->count() }}</span></td>
                            <td>
                                @if($category->is_active)
                                    <span class="badge-status badge-active">Active</span>
                                @else
                                    <span class="badge-status badge-cancelled">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-outline-secondary" style="border-radius:8px;" data-bs-toggle="modal" data-bs-target="#editModal{{ $category->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    @if($category->products_count === 0)
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Supprimer cette categorie ?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" style="border-radius:8px;"><i class="bi bi-trash"></i></button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @if($category->children->count())
                            @foreach($category->children as $child)
                            <tr>
                                <td style="padding-left:48px;">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-arrow-return-right text-muted"></i>
                                        {{ $child->name }}
                                    </div>
                                </td>
                                <td>-</td>
                                <td>-</td>
                                <td>
                                    @if($child->is_active)<span class="badge-status badge-active">Active</span>@else<span class="badge-status badge-cancelled">Inactive</span>@endif
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $child) }}" onsubmit="return confirm('Supprimer ?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" style="border-radius:8px;"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Edit Modals --}}
@foreach($categories as $category)
<div class="modal fade" id="editModal{{ $category->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:16px;border:none;">
            <div class="modal-header" style="border-bottom:1px solid #F1F3F5;">
                <h6 class="modal-title" style="font-weight:600;">Modifier: {{ $category->name }}</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" style="font-size:14px;font-weight:600;">Nom</label>
                        <input type="text" name="name" class="form-control" style="border-radius:10px;" value="{{ $category->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-size:14px;font-weight:600;">Icone</label>
                        <input type="text" name="icon" class="form-control" style="border-radius:10px;" value="{{ $category->icon }}">
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }}>
                        <label class="form-check-label">Active</label>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #F1F3F5;">
                    <button type="button" class="btn btn-light" style="border-radius:10px;" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-gold" style="border-radius:10px;">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection
