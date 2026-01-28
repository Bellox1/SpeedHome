@extends('layouts.admin')

@section('content')
<div style="margin-bottom:2rem; display:flex; justify-content:space-between; align-items:center;">
    <div>
        <h1 style="font-size:2rem; color:var(--primary);">Messages de Contact</h1>
        <p style="color:var(--text-muted)">Messages reçus depuis le formulaire de contact général.</p>
    </div>
</div>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Sujet</th>
                <th>Message</th>
            </tr>
        </thead>
        <tbody>
            @forelse($messages as $msg)
                <tr>
                    <td>{{ $msg->created_at->format('d/m/Y H:i') }}</td>
                    <td style="font-weight:700;">{{ $msg->name }}</td>
                    <td>{{ $msg->email }}</td>
                    <td>
                        <span style="background:#e0f2fe; color:#0369a1; padding:0.3rem 0.8rem; border-radius:12px; font-size:0.85rem; font-weight:600;">
                            {{ $msg->subject }}
                        </span>
                    </td>
                    <td style="max-width:300px; line-height:1.5;">{{ Str::limit($msg->message, 100) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center; padding:3rem; color:var(--text-muted);">
                        Aucun message reçu pour le moment.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:2rem;">
    {{ $messages->links() }}
</div>
@endsection
