@include('admin.include.header')

<div class="content-area">
    <div class="mb-4">
        <h1 class="page-title mb-1">Newsletter Subscribers</h1>
        <p class="text-muted mb-0">Email addresses submitted through the website footer.</p>
    </div>

    <form method="GET" class="card card-body mb-4">
        <div class="input-group">
            <input class="form-control" type="search" name="search" value="{{ request('search') }}" aria-label="Search newsletter subscribers" placeholder="Search by email address">
            <button class="btn btn-primary" type="submit">Search</button>
            @if (request()->filled('search'))
                <a class="btn btn-outline-secondary" href="{{ route('admin.newsletter-subscribers.index') }}">Clear</a>
            @endif
        </div>
    </form>

    <section class="card table-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="table-header-blue">
                        <th>Email address</th>
                        <th>Subscribed on</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($subscribers as $subscriber)
                        <tr>
                            <td><a href="mailto:{{ $subscriber->email }}">{{ $subscriber->email }}</a></td>
                            <td>{{ $subscriber->subscribed_at->format('M j, Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted py-4" colspan="2">No newsletter subscribers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body">{{ $subscribers->links() }}</div>
    </section>
</div>

@include('admin.include.footer')
