<style>
    .beneficiary-form-card {
        background: #fff;
        border: 1px solid #E5E7EB;
        border-radius: 18px;
        padding: 1.75rem;
        box-shadow: 0 1px 3px rgba(15,23,42,0.08);
    }
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.25rem;
    }
    .form-group label {
        display: block;
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 0.4rem;
        color: #374151;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1.5px solid #E5E7EB;
        border-radius: 10px;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }
    .form-group textarea {
        min-height: 120px;
        resize: vertical;
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #00b67a;
        box-shadow: 0 0 0 3px rgba(0, 182, 122, 0.12);
    }
    .form-actions {
        margin-top: 2rem;
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .btn-outline {
        padding: 0.85rem 1.5rem;
        border-radius: 10px;
        border: 1.5px solid #E5E7EB;
        background: #fff;
        color: #374151;
        text-decoration: none;
        font-weight: 600;
    }
    .btn-primary {
        padding: 0.85rem 1.5rem;
        border-radius: 10px;
        border: none;
        background: linear-gradient(135deg,#00b67a,#009966);
        color: #fff;
        font-weight: 600;
        cursor: pointer;
        transition: transform .2s ease, box-shadow .2s ease;
    }
    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 20px rgba(0, 182, 122, 0.25);
    }
.alert {
    padding: 0.85rem 1rem;
    border-radius: 10px;
    margin-bottom: 1rem;
    font-size: 0.95rem;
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
</style>

