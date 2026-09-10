@extends('layouts.app')

@section('header_title')
    Edit Gift Card
@endsection

@section('content')

    <div class="edit-card-container">

        <form
            id="edit-card-form"
            class="edit-card-form"
            method="POST"
            action="{{ route('cards.update', $card->id) }}"
        >
            @csrf

            <div class="edit-card-content">

                <h1>Edit Gift Card</h1>

                <div class="form-group">
                    <label for="card_number">
                        Enter Card Number
                    </label>

                    <input type="text" id="card_number" name="card_number" value="{{ $card->card_number }}" required>
                </div>

                <div class="form-group">
                    <label for="pin">
                        Enter PIN
                    </label>

                    <input type="text" id="pin" name="pin" value="{{ $card->pin }}" required>
                </div>

                <div class="form-group">
                    <label for="activation_date">
                        Choose Activation Date
                    </label>

                    <input type="datetime-local" id="activation_date" name="activation_date" value="{{ $card->activation_date }}" required>
                </div>

                <div class="form-group">
                    <label for="expiration_date">
                        Choose Expiration Date
                    </label>

                    <input type="date" id="expiration_date" name="expiration_date" value="{{ $card->expiration_date }}" required>
                </div>

                <div class="form-group">
                    <label for="balance">
                        Enter Balance
                    </label>

                    <input type="number" id="balance" name="balance" step="0.01" min="0" value="{{ $card->balance }}" required>
                </div>

            </div>

        </form>

        <div class="edit-card-actions">

            <button type="submit" form="edit-card-form" class="edit-card-button">
                Save
            </button>

            <a href="{{ route('cards.one', $card->id) }}" class="back-button">
                ← Back
            </a>

        </div>

    </div>

@endsection
