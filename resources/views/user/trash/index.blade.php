@include('user.include.header')

<main class="content-area">
    @include('user.partials.dashboard-feedback')

    <div class="mb-4">
        <h1 class="h3 mb-1">Trash</h1>
        <p class="text-muted mb-0">Restore deleted items or permanently delete them. Permanent deletion cannot be undone.</p>
    </div>

    <section class="card mb-4" aria-labelledby="trashed-sites-heading">
        <div class="card-header bg-white"><h2 id="trashed-sites-heading" class="h5 mb-0">Sites &amp; locations</h2></div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Site</th><th>Location</th><th>Deleted</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($deletedSites as $site)
                        <tr>
                            <td>{{ $site->name }}</td>
                            <td>{{ $site->city }}, {{ $site->province }}</td>
                            <td>{{ $site->deleted_at->format('M j, Y') }}</td>
                            <td class="text-nowrap">
                                <form class="d-inline" method="POST" action="{{ route('user.trash.restore', ['type' => 'sites', 'id' => $site->id]) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-primary" type="submit">Restore</button>
                                </form>
                                <form class="d-inline" method="POST"
                                    action="{{ route('user.trash.force-delete', ['type' => 'sites', 'id' => $site->id]) }}"
                                    data-confirm="Permanently delete this site and its linked records? This cannot be undone."
                                    data-confirm-title="Permanently delete site?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Permanently delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="text-center text-muted py-4" colspan="4">No deleted sites.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($deletedSites->hasPages())
            <div class="card-body">{{ $deletedSites->links() }}</div>
        @endif
    </section>

    <section class="card mb-4" aria-labelledby="trashed-chemicals-heading">
        <div class="card-header bg-white"><h2 id="trashed-chemicals-heading" class="h5 mb-0">Chemical usage</h2></div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Chemical</th><th>Site</th><th>Date used</th><th>Deleted</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($deletedUsages as $usage)
                        <tr>
                            <td>{{ $usage->chemical_name }}</td>
                            <td>{{ $usage->site?->name ?? 'Site unavailable' }}</td>
                            <td>{{ $usage->usage_date->format('M j, Y') }}</td>
                            <td>{{ $usage->deleted_at->format('M j, Y') }}</td>
                            <td class="text-nowrap">
                                <form class="d-inline" method="POST" action="{{ route('user.trash.restore', ['type' => 'chemical-usages', 'id' => $usage->id]) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-primary" type="submit">Restore</button>
                                </form>
                                <form class="d-inline" method="POST"
                                    action="{{ route('user.trash.force-delete', ['type' => 'chemical-usages', 'id' => $usage->id]) }}"
                                    data-confirm="Permanently delete this chemical usage record? This cannot be undone."
                                    data-confirm-title="Permanently delete chemical usage?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Permanently delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="text-center text-muted py-4" colspan="5">No deleted chemical usage records.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($deletedUsages->hasPages())
            <div class="card-body">{{ $deletedUsages->links() }}</div>
        @endif
    </section>

    <section class="card" aria-labelledby="trashed-reminders-heading">
        <div class="card-header bg-white"><h2 id="trashed-reminders-heading" class="h5 mb-0">Schedule reminders</h2></div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Reminder</th><th>Site</th><th>Due</th><th>Deleted</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($deletedReminders as $reminder)
                        <tr>
                            <td>{{ $reminder->title }}</td>
                            <td>{{ $reminder->site?->name ?? 'All sites' }}</td>
                            <td>{{ $reminder->due_at->format('M j, Y g:i A') }}</td>
                            <td>{{ $reminder->deleted_at->format('M j, Y') }}</td>
                            <td class="text-nowrap">
                                <form class="d-inline" method="POST" action="{{ route('user.trash.restore', ['type' => 'reminders', 'id' => $reminder->id]) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-primary" type="submit">Restore</button>
                                </form>
                                <form class="d-inline" method="POST"
                                    action="{{ route('user.trash.force-delete', ['type' => 'reminders', 'id' => $reminder->id]) }}"
                                    data-confirm="Permanently delete this reminder? This cannot be undone."
                                    data-confirm-title="Permanently delete reminder?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Permanently delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="text-center text-muted py-4" colspan="5">No deleted reminders.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($deletedReminders->hasPages())
            <div class="card-body">{{ $deletedReminders->links() }}</div>
        @endif
    </section>
</main>

@include('user.include.footer')
