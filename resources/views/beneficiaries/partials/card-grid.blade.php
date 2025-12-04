<div class="beneficiaries-grid">
    @forelse($beneficiaries as $beneficiary)
        <div class="beneficiary-card">
            <div class="beneficiary-card-header">
                <div>
                    <p class="beneficiary-name">{{ $beneficiary->full_name }}</p>
                    <p class="beneficiary-phone">{{ $beneficiary->phone }}</p>
                </div>
                <span class="badge badge-category">{{ $beneficiary->category }}</span>
            </div>
            <div class="beneficiary-details">
                @if($beneficiary->nickname)
                    <p><span>Nickname:</span> {{ $beneficiary->nickname }}</p>
                @endif
                @if($beneficiary->relationship)
                    <p><span>Relationship:</span> {{ $beneficiary->relationship }}</p>
                @endif
                @if($beneficiary->notes)
                    <p><span>Notes:</span> {{ $beneficiary->notes }}</p>
                @endif
            </div>
            <div class="beneficiary-actions">
                <a href="{{ route('beneficiaries.edit', $beneficiary) }}" class="btn-secondary">Edit</a>
                <form method="POST" action="{{ route('beneficiaries.destroy', $beneficiary) }}" class="delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                            class="btn-danger js-delete-beneficiary"
                            data-name="{{ $beneficiary->full_name }}">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
            </svg>
            <p>No beneficiaries found.</p>
        </div>
    @endforelse
</div>

