@extends('layouts.app')

@section('header_title')
    Create Gift Card
@endsection

@section('content')

    <div class="create-card-container">

        <form
            id="create-card-form"
            class="create-card-form"
            method="POST"
            action="{{ route('cards.create') }}"
        >
            @csrf

            <div class="create-card-content">

                <h1>Create Gift Card</h1>

                <div class="form-group">
                    <label for="card_number">
                        Enter Card Number <span class="required">*</span>
                    </label>
                    <input type="text" id="card_number" name="card_number" required>
                </div>

                <div class="form-group">
                    <label for="pin">
                        Enter PIN <span class="required">*</span>
                    </label>
                    <input type="text" id="pin" name="pin" required>
                </div>

                <div class="form-group">
                    <label for="activation_date">
                        Choose Activation Date <span class="required">*</span>
                    </label>
                    <input type="datetime-local" id="activation_date" name="activation_date" required>
                </div>

                <div class="form-group">
                    <label for="expiration_date">
                        Choose Expiration Date <span class="required">*</span>
                    </label>
                    <input type="date" id="expiration_date" name="expiration_date" required>
                </div>

                <div class="form-group">
                    <label for="balance">
                        Enter Balance <span class="required">*</span>
                    </label>
                    <input type="number" id="balance" name="balance" step="0.01" min="0" required>
                </div>

            </div>

        </form>

        <div class="create-card-actions">

            <button type="submit" form="create-card-form" class="create-card-button">
                Create
            </button>

            <a href="{{ route('cards') }}" class="back-button">
                ← Back
            </a>

        </div>

    </div>

@endsection
