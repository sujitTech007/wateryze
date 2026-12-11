@include('admin.include.header')

<div class="content-area">
    <div class="mb-4">
        <h1 class="page-title mb-1">Service Requests</h1>
        <p class="text-muted mb-0">Requests submitted through the service page form.</p>
    </div>

    <form method="GET" class="card card-body mb-4">
        <div class="input-group">
            <input class="form-control" type="search" name="search" value="{{ request('search') }}" aria-label="Search service requests" placeholder="Search name, business, email, phone, or location">
            <button class="btn btn-primary" type="submit">Search</button>
            @if (request()->filled('search'))
                <a class="btn btn-outline-secondary" href="{{ route('admin.service-requests.index') }}">Clear</a>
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
                        <th>Service request</th>
                        <th>Location</th>
                        <th>Message</th>
                        <th>Confirmation</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($serviceRequests as $serviceRequest)
                        <tr>
                            <td class="text-nowrap">{{ $serviceRequest->created_at->format('M j, Y H:i') }}</td>
                            <td>
                                <strong>{{ $serviceRequest->name }}</strong>
                                <span class="d-block">{{ $serviceRequest->business_name }}</span>
                                <a href="mailto:{{ $serviceRequest->email }}">{{ $serviceRequest->email }}</a>
                                <a class="d-block" href="tel:{{ $serviceRequest->phone }}">{{ $serviceRequest->phone }}</a>
                            </td>
                            <td>
                                <strong>{{ \App\Models\ServiceRequest::SERVICE_OPTIONS[$serviceRequest->service_interest] ?? $serviceRequest->service_interest }}</strong>
                                <span class="d-block">{{ \App\Models\ServiceRequest::REQUEST_TYPE_OPTIONS[$serviceRequest->request_type] ?? $serviceRequest->request_type }}</span>
                            </td>
                            <td>{{ $serviceRequest->location }}</td>
                            <td>
                                <details>
                                    <summary>Read message</summary>
                                    <p class="mb-0 mt-2" style="white-space:pre-line;">{{ $serviceRequest->message }}</p>
                                </details>
                            </td>
                            <td>
                                @if ($serviceRequest->confirmation_sent_at)
                                    <span class="badge bg-success">Sent</span>
                                    <span class="d-block small text-muted">{{ $serviceRequest->confirmation_sent_at->format('M j, Y H:i') }}</span>
                                @else
                                    <span class="badge bg-warning text-dark">Not sent</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted py-4" colspan="6">No service requests found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body">{{ $serviceRequests->links() }}</div>
    </section>
</div>

@include('admin.include.footer')
