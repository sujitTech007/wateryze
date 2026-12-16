@include('admin.include.header')

<div class="content-area">
    <div class="mb-4">
        <h1 class="page-title mb-1">Contact Messages</h1>
        <p class="text-muted mb-0">Messages submitted through the public contact form.</p>
    </div>

    <form method="GET" class="card card-body mb-4">
        <div class="input-group">
            <input class="form-control" type="search" name="search" value="{{ request('search') }}" aria-label="Search contact messages" placeholder="Search name, email, industry, phone, or message">
            <button class="btn btn-primary" type="submit">Search</button>
            @if (request()->filled('search'))
                <a class="btn btn-outline-secondary" href="{{ route('admin.contact-messages.index') }}">Clear</a>
            @endif
        </div>
    </form>

    <section class="card table-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="table-header-blue">
                        <th>Submitted</th>
                        <th>Contact</th>
                        <th>Business type</th>
                        <th>Message</th>
                        <th>Confirmation</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($contactMessages as $contactMessage)
                        <tr>
                            <td class="text-nowrap">{{ $contactMessage->created_at->format('M j, Y H:i') }}</td>
                            <td>
                                <strong>{{ $contactMessage->name }}</strong>
                                <a class="d-block" href="mailto:{{ $contactMessage->email }}">{{ $contactMessage->email }}</a>
                                <a class="d-block" href="tel:{{ $contactMessage->country_code }}{{ $contactMessage->phone }}">{{ $contactMessage->country_code }} {{ $contactMessage->phone }}</a>
                            </td>
                            <td>{{ $contactMessage->business_type }}</td>
                            <td>
                                <details>
                                    <summary>Read message</summary>
                                    <p class="mb-0 mt-2" style="white-space:pre-line;">{{ $contactMessage->message }}</p>
                                </details>
                            </td>
                            <td>
                                @if ($contactMessage->confirmation_sent_at)
                                    <span class="badge bg-success">Sent</span>
                                    <span class="d-block small text-muted">{{ $contactMessage->confirmation_sent_at->format('M j, Y H:i') }}</span>
                                @else
                                    <span class="badge bg-warning text-dark">Not sent</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted py-4" colspan="5">No contact messages found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body">{{ $contactMessages->links() }}</div>
    </section>
</div>

@include('admin.include.footer')
