@php use Illuminate\Support\Carbon; @endphp

@extends('layouts.app')

@section('header_title')
    Cards
@endsection

@section('content')
    <div class="cards-container">

        <div class="cards-header">
            <div>
                <h1>Cards</h1>
                <p>{{ $cards->total() }} cards</p>
            </div>

            <a href="{{ route('cards.form') }}" class="btn btn-primary">
                + Add
            </a>
        </div>

        <div class="cards-list">

            @foreach ($cards as $card)

                <a href="{{ route('cards.one', $card->id) }}" class="card-item">

                    <div class="card-info">

                        <span class="gift-card-label">
                            GIFT CARD
                        </span>

                        <p class="card-number">
                            {{ implode(' ', str_split($card->card_number, 4)) }}
                        </p>

                        <div class="card-details">

                            <span>
                                Activation:
                                <strong>
                                    {{ Carbon::parse($card->activation_date)->format('d.m.Y H:i') }}
                                </strong>
                            </span>

                            <span>
                                Expiration:
                                <strong>
                                    {{ Carbon::parse($card->expiration_date)->format('d.m.Y') }}
                                </strong>
                            </span>

                        </div>

                    </div>

                </a>

            @endforeach

        </div>

        <div class="pagination">
            {{ $cards->links() }}
        </div>

    </div>
@endsection
