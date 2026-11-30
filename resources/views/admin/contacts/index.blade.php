@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Customer Contact Messages</h4>

        {{-- <div class="btn-group btn-group-sm">
            <a href="{{ route('admin.contacts.index') }}"
                class="btn {{ !request('status') ? 'btn-dark' : 'btn-outline-dark' }}">All</a>
            <a href="{{ route('admin.contacts.index', ['status' => 'unread']) }}"
                class="btn {{ request('status') === 'unread' ? 'btn-dark' : 'btn-outline-dark' }}">Unread</a>
            <a href="{{ route('admin.contacts.index', ['status' => 'read']) }}"
                class="btn {{ request('status') === 'read' ? 'btn-dark' : 'btn-outline-dark' }}">Read</a>
        </div> --}}
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        {{-- <th>#</th> --}}
                        <th>Status</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($contacts as $contact)
                        <tr id="contact-row-{{ $contact->id }}" class="{{ !$contact->is_read ? 'table-warning' : '' }}">
                            {{-- <td>{{ $contacts->firstItem() + $loop->index }}</td> --}}
                            <td id="contact-status-{{ $contact->id }}">
                                @if ($contact->is_read)
                                    <span class="badge bg-secondary">Read</span>
                                @else
                                    <span class="badge bg-warning text-dark">Unread</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $contact->name }}</td>
                            <td>{{ $contact->email }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($contact->message, 50) }}</td>
                            <td class="text-muted small">{{ $contact->created_at->format('d M Y, h:i A') }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button type="button"
                                        class="btn btn-sm btn-outline-primary view-contact-btn"
                                        title="View Message"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewContactModal"
                                        data-id="{{ $contact->id }}"
                                        data-name="{{ $contact->name }}"
                                        data-email="{{ $contact->email }}"
                                        data-message="{{ $contact->message }}"
                                        data-date="{{ $contact->created_at->format('d M Y, h:i A') }}"
                                        data-is-read="{{ $contact->is_read ? '1' : '0' }}"
                                        data-read-url="{{ route('admin.contacts.mark-read', $contact) }}">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>

                                    <button type="button"
                                        class="btn btn-sm btn-outline-danger delete-btn"
                                        title="Delete"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal"
                                        data-url="{{ route('admin.contacts.destroy', $contact) }}">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No messages yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $contacts->links() }}
        </div>
    </div>
</div>

<!-- View Message Modal -->
<div class="modal fade custom-modal-font" id="viewContactModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fa-solid fa-envelope-open-text me-1"></i> Contact Message
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-1"><strong>Name:</strong> <span id="modal-contact-name"></span></p>
                <p class="mb-1"><strong>Email:</strong> <span id="modal-contact-email"></span></p>
                <p class="mb-3 text-muted small"><strong>Date:</strong> <span id="modal-contact-date"></span></p>
                <div class="p-3 bg-light rounded border" id="modal-contact-message" style="white-space: pre-line;"></div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    document.querySelectorAll('.view-contact-btn').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const isRead = this.dataset.isRead === '1';
            const readUrl = this.dataset.readUrl;

            document.getElementById('modal-contact-name').textContent = this.dataset.name;
            document.getElementById('modal-contact-email').textContent = this.dataset.email;
            document.getElementById('modal-contact-date').textContent = this.dataset.date;
            document.getElementById('modal-contact-message').textContent = this.dataset.message;

            if (!isRead && csrfToken) {
                fetch(readUrl, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        this.dataset.isRead = '1';

                        const row = document.getElementById(`contact-row-${id}`);
                        if (row) row.classList.remove('table-warning');

                        const statusCell = document.getElementById(`contact-status-${id}`);
                        if (statusCell) statusCell.innerHTML = '<span class="badge bg-secondary">Read</span>';

                        const headerBadge = document.getElementById('header-unread-contact-badge');
                        if (headerBadge) {
                            if (data.unread_count > 0) {
                                headerBadge.textContent = data.unread_count;
                            } else {
                                headerBadge.classList.add('d-none');
                            }
                        }
                    }
                });
            }
        });
    });
});
</script>
@endpush
