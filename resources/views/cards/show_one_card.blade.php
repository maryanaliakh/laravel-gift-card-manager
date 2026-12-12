@php
    use Illuminate\Support\Carbon;

    $activationDate = Carbon::parse($card->activation_date);
    $expirationDate = Carbon::parse($card->expiration_date);
@endphp

@extends('layouts.app')

@section('header_title')
    Card
@endsection

@section('content')

    @vite('resources/css/cards/show_one_card.css')

    <div class="card-details-container">

        <div class="gift-card">

            <div class="gift-card-header">

                <span class="gift-card-label">
                    GIFT CARD
                </span>

            </div>

            <div class="gift-card-number">
                {{ implode(' ', str_split($card->card_number, 4)) }}
            </div>

            <div class="gift-card-balance">
                <span>Balance</span>

                <strong>
                    {{ number_format($card->balance, 2, ',', ' ') }} zł
                </strong>
            </div>

            <div class="gift-card-info">

                <div>
                    <span>PIN</span>
                    <strong>{{ $card->pin }}</strong>
                </div>

                <div>
                    <span>Activation</span>
                    <strong>
                        {{ $activationDate->format('d.m.Y H:i') }}
                    </strong>
                </div>

                <div>
                    <span>Expiration</span>
                    <strong>
                        {{ $expirationDate->format('d.m.Y') }}
                    </strong>
                </div>

            </div>

        </div>

        <div class="card-actions">

            <a href="{{ route('cards') }}" class="card-action card-action-back">
                ← Back
            </a>

            <a href="{{ route('cards.edit', $card->id) }}" class="card-action card-action-primary">
                Edit
            </a>

            <a href="{{ route('cards.delete', $card->id) }}" class="card-action card-action-danger">
                Delete
            </a>

        </div>

    </div>

@endsection
