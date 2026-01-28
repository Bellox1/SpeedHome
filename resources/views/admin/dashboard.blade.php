@extends('layouts.admin')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <span class="value" style="color: var(--secondary-main);">{{ $pendingCount }}</span>
        <span class="label">En Attente</span>
    </div>
    <div class="stat-card">
        <span class="value">{{ $publishedCount }}</span>
        <span class="label">Publiés</span>
    </div>
    <div class="stat-card">
        <span class="value" style="color: var(--primary-main);">{{ $recentContacts->count() }}</span>
        <span class="label">Nouveaux Contacts</span>
    </div>
</div>

<h3 style="font-size: 1.5rem; color: var(--primary-dark); font-weight: 800; margin-bottom: 1.5rem;">
    <i class="fas fa-paper-plane" style="color: var(--secondary-main); margin-right: 0.5rem;"></i>
    Dernières Demandes de Visite
</h3>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Étudiant</th>
                <th>Téléphone</th>
                <th>Logement</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentContacts as $contact)
                <tr>
                    <td style="font-weight: 700;">{{ $contact->student_name }}</td>
                    <td>{{ $contact->student_phone }}</td>
                    <td style="color: var(--primary-main); font-weight: 600;">{{ $contact->property->title }}</td>
                    <td style="color: var(--text-muted); font-size: 0.9rem;">{{ $contact->created_at->diffForHumans() }}</td>
                    <td>
                        <span style="background: var(--bg-light); color: var(--secondary-main); padding: 0.4rem 0.8rem; border-radius: 8px; font-weight: 700; font-size: 0.75rem;">NOUVEAU</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
