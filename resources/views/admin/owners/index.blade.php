@extends('layouts.admin')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
    <div>
        <h1 style="font-size: 2rem; color: var(--primary-dark); font-weight: 800;">Propriétaires & Agents</h1>
        <p style="color: var(--text-muted);">Gestion des partenaires de la plateforme SPEED HOME.</p>
    </div>
</div>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Identité</th>
                <th>Contact</th>
                <th>Patrimoine</th>
                <th>Rejoint le</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($owners as $owner)
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <div style="width: 45px; height: 45px; background: var(--secondary-grad); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.2rem; box-shadow: 0 4px 10px rgba(40, 98, 58, 0.2);">
                                {{ substr($owner->name, 0, 1) }}
                            </div>
                            <div>
                                <div style="font-weight: 700; color: var(--primary-dark);">{{ $owner->name }}</div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $owner->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="font-weight: 600;">{{ $owner->phone ?? '—' }}</td>
                    <td>
                        <span style="background: #f1f5f9; padding: 0.4rem 1rem; border-radius: 30px; font-size: 0.8rem; font-weight: 700; color: var(--primary-dark);">
                            {{ $owner->properties_count }} logéments
                        </span>
                    </td>
                    <td style="color: var(--text-muted); font-size: 0.9rem;">
                        {{ $owner->created_at->format('d/m/Y') }}
                    </td>
                    <td>
                        <a href="{{ route('admin.owners.show', $owner) }}" class="btn-primary" style="background: white; color: var(--primary-dark); border: 1px solid #e2e8f0; padding: 0.5rem 1rem; font-size: 0.8rem;">
                            Gérer le profil
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
