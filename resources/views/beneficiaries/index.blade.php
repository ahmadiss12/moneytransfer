@extends('layouts.user')

@section('title', 'Beneficiaries')
@section('page-title', 'Beneficiaries')
@section('page-subtitle', 'Manage your trusted recipients.')

@push('styles')
<style>
    .filters-card,
    .beneficiary-form-card {
        background: #fff;
        border: 1px solid #E5E7EB;
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
    }
    .filters-row {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        align-items: center;
    }
    .filters-row .form-group {
        flex: 1;
        min-width: 200px;
    }
    .filters-row .form-group input,
    .filters-row .form-group select {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1.5px solid #E5E7EB;
        border-radius: 10px;
        font-size: 0.95rem;
    }
    .filters-row .form-group input:focus,
    .filters-row .form-group select:focus {
        outline: none;
        border-color: #00b67a;
        box-shadow: 0 0 0 3px rgba(0, 182, 122, 0.12);
    }
    .filters-row .actions {
        margin-left: auto;
    }
    .btn-green {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.85rem 1.5rem;
        border-radius: 10px;
        border: none;
        background: linear-gradient(135deg, #00b67a, #009966);
        color: #fff;
        font-weight: 600;
        text-decoration: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .btn-green:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(0, 182, 122, 0.25);
    }
    .beneficiaries-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 1.25rem;
    }
    .beneficiary-card {
        border: 1px solid #E5E7EB;
        border-radius: 18px;
        padding: 1.5rem;
        background: #fff;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
        display: flex;
        flex-direction: column;
        gap: 1rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .beneficiary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 20px rgba(15, 23, 42, 0.1);
    }
    .beneficiary-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
    }
    .beneficiary-name {
        font-size: 1.1rem;
        font-weight: 600;
        color: #111827;
        margin: 0;
    }
    .beneficiary-phone {
        margin: 0.2rem 0 0;
        color: #6b7280;
        font-size: 0.9rem;
    }
    .badge {
        padding: 0.3rem 0.75rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 600;
        background: #ECFDF5;
        color: #059669;
    }
    .beneficiary-details p {
        margin: 0.25rem 0;
        font-size: 0.9rem;
        color: #4b5563;
    }
    .beneficiary-details span {
        font-weight: 600;
        color: #111827;
    }
    .beneficiary-actions {
        display: flex;
        gap: 0.75rem;
        margin-top: auto;
    }
    .btn-secondary,
    .btn-danger {
        flex: 1;
        text-align: center;
        padding: 0.65rem 1rem;
        border-radius: 10px;
        border: 1.5px solid #E5E7EB;
        background: #fff;
        color: #374151;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .btn-secondary:hover {
        background: #F9FAFB;
    }
    .btn-danger {
        border-color: #FCA5A5;
        color: #B91C1C;
    }
    .btn-danger:hover {
        background: #FEF2F2;
    }
    .alert {
        padding: 0.75rem 1rem;
        border-radius: 10px;
        margin-bottom: 1rem;
        font-size: 0.875rem;
        font-weight: 500;
    }
    .alert-success {
        background: #DCFCE7;
        color: #166534;
        border: 1px solid #BBF7D0;
    }
    .alert-error {
        background: #FEE2E2;
        color: #B91C1C;
        border: 1px solid #FCA5A5;
    }
    .transfer-confirm-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15,23,42,0.18);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        padding: 1rem;
    }
    .transfer-confirm-card {
        background: #fff;
        border-radius: 16px;
        padding: 1.5rem 1.75rem;
        box-shadow: 0 20px 40px rgba(15,23,42,0.25);
        max-width: 380px;
        width: 100%;
        text-align: left;
    }
    .transfer-confirm-card h3 {
        margin: 0 0 0.5rem;
        font-size: 1.1rem;
        font-weight: 600;
        color: #111827;
    }
    .transfer-confirm-card p {
        margin: 0 0 1.25rem;
        font-size: 0.9rem;
        color: #6B7280;
    }
    .transfer-confirm-actions {
        display: flex;
        gap: 0.75rem;
    }
    .transfer-confirm-actions .btn-secondary {
        flex: 1;
        padding: 0.875rem 1rem;
        background: #fff;
        color: #6b7280;
        border: 1.5px solid #E5E7EB;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9375rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .transfer-confirm-actions .btn-secondary:hover {
        background: #f9fafb;
        border-color: #d1d5db;
    }
    .transfer-confirm-actions .btn-primary {
        flex: 1;
        padding: 0.875rem 1rem;
        background: linear-gradient(135deg, #F87171, #DC2626);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9375rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .transfer-confirm-actions .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(248, 113, 113, 0.3);
    }
    .transfer-alert {
        margin-bottom: 1rem;
        padding: 0.75rem 1rem;
        border-radius: 10px;
        font-size: 0.875rem;
        font-weight: 500;
    }
    .transfer-alert-success {
        background: #DCFCE7;
        border: 1px solid #BBF7D0;
        color: #166534;
    }
    .transfer-alert-error {
        background: #FEE2E2;
        border: 1px solid #FCA5A5;
        color: #B91C1C;
    }
    @media (max-width: 640px) {
        .filters-row {
            flex-direction: column;
            align-items: stretch;
        }
        .filters-row .actions {
            width: 100%;
        }
        .btn-green {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
    <div class="filters-card">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        <div class="filters-row">
            <div class="form-group">
                <input type="text" id="beneficiarySearch" placeholder="Search beneficiaries..." value="{{ $searchTerm }}">
            </div>
            <div class="form-group">
                <select id="beneficiaryCategory">
                    <option value="all">All categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" {{ $activeCategory === $category ? 'selected' : '' }}>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="actions">
                <a href="{{ route('beneficiaries.create') }}" class="btn-green">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Beneficiary
                </a>
            </div>
        </div>
    </div>

    <div id="beneficiariesGrid">
        @include('beneficiaries.partials.card-grid', ['beneficiaries' => $beneficiaries])
    </div>
@endsection

@push('modals')
    <div class="transfer-confirm-overlay" id="deleteConfirmModal" style="display:none;">
        <div class="transfer-confirm-card">
            <h3>Delete Beneficiary</h3>
            <p id="deleteConfirmText">Are you sure you want to delete this beneficiary?</p>
            <div class="transfer-confirm-actions">
                <button type="button" class="btn-secondary" id="deleteCancelBtn">Cancel</button>
                <button type="button" class="btn-primary" id="deleteConfirmBtn">Delete</button>
            </div>
        </div>
    </div>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('beneficiarySearch');
        const categorySelect = document.getElementById('beneficiaryCategory');
        const gridContainer = document.getElementById('beneficiariesGrid');
        const deleteModal = document.getElementById('deleteConfirmModal');
        const deleteText = document.getElementById('deleteConfirmText');
        const deleteCancelBtn = document.getElementById('deleteCancelBtn');
        const deleteConfirmBtn = document.getElementById('deleteConfirmBtn');
        let deleteForm = null;

        function fetchBeneficiaries() {
            if (!searchInput || !categorySelect || !gridContainer) return;

            const params = new URLSearchParams({
                search: searchInput.value || '',
                category: categorySelect.value || 'all'
            });

            fetch(`{{ route('beneficiaries.index') }}?${params.toString()}`, {
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            })
                .then(res => res.json())
                .then(data => {
                    gridContainer.innerHTML = data.html;
                })
                .catch(() => {
                    // fallback: ignore
                });
        }

        function debounce(fn, delay = 400) {
            let timeout;
            return (...args) => {
                clearTimeout(timeout);
                timeout = setTimeout(() => fn.apply(null, args), delay);
            };
        }

        const debouncedFetch = debounce(fetchBeneficiaries, 300);

        searchInput?.addEventListener('input', debouncedFetch);
        categorySelect?.addEventListener('change', fetchBeneficiaries);

        // Delegated click handler so it still works after AJAX updates
        gridContainer?.addEventListener('click', (event) => {
            const btn = event.target.closest('.js-delete-beneficiary');
            if (!btn) return;

            const form = btn.closest('form');
            if (!form) return;

            deleteForm = form;
            if (deleteText && btn.dataset.name) {
                deleteText.textContent = `Are you sure you want to delete ${btn.dataset.name}?`;
            }

            if (deleteModal) {
                deleteModal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }
        });

        function closeDeleteModal() {
            deleteForm = null;
            if (deleteModal) {
                deleteModal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }

        deleteCancelBtn?.addEventListener('click', closeDeleteModal);

        deleteConfirmBtn?.addEventListener('click', () => {
            if (deleteForm) {
                // Submit the form
                deleteForm.submit();
            }
        });

        // Close modal when clicking outside
        deleteModal?.addEventListener('click', (event) => {
            if (event.target === deleteModal) {
                closeDeleteModal();
            }
        });
    });
</script>
@endpush

