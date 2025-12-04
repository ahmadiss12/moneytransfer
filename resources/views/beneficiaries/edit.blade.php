@extends('layouts.user')

@section('title', 'Edit Beneficiary')
@section('page-title', 'Edit Beneficiary')
@section('page-subtitle', 'Update beneficiary information.')

@push('styles')
@include('beneficiaries.partials.form-styles')
@endpush

@section('content')
    <div class="beneficiary-form-card">
        @if($errors->any())
            <div class="alert alert-error" style="margin-bottom: 1rem;">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('beneficiaries.update', $beneficiary) }}">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label for="first_name">First Name</label>
                    <input type="text" name="first_name" id="first_name" value="{{ old('first_name', $beneficiary->first_name) }}" required>
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name</label>
                    <input type="text" name="last_name" id="last_name" value="{{ old('last_name', $beneficiary->last_name) }}" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $beneficiary->phone) }}" required>
                </div>
                <div class="form-group">
                    <label for="nickname">Nickname (optional)</label>
                    <input type="text" name="nickname" id="nickname" value="{{ old('nickname', $beneficiary->nickname) }}">
                </div>
                <div class="form-group">
                    <label for="relationship">Relationship (optional)</label>
                    <input type="text" name="relationship" id="relationship" value="{{ old('relationship', $beneficiary->relationship) }}">
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <select name="category" id="category" required>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ old('category', $beneficiary->category) === $category ? 'selected' : '' }}>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group" style="margin-top:1.25rem;">
                <label for="notes">Notes (optional)</label>
                <textarea name="notes" id="notes">{{ old('notes', $beneficiary->notes) }}</textarea>
            </div>
            <div class="form-actions">
                <a class="btn-outline" href="{{ route('beneficiaries.index') }}">Back</a>
                <button type="submit" class="btn-primary">Update Beneficiary</button>
            </div>
        </form>
    </div>
@endsection

