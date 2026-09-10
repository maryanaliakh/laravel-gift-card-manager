<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;

class CardsController extends Controller
{
    public function getCards()
    {
        if(!auth()->check()){
            return redirect()->route('login');
        }
        $cards = Card::where('user_id', auth()->id())->orderBy('id', 'desc')->paginate(3);

        return view('cards.show')->with('cards', $cards);
    }

    public function getOneCard($id)
    {
        $card = Card::where([
            'user_id' => auth()->id(),
            'id' => $id
        ])->orderBy('id', 'desc')->first();

        if (!$card) {
            abort(403);
        }

        return view('cards.show_one_card')->with('card', $card);
    }

    public function getForm()
    {
        return view('cards.create');
    }

    public function edit($id, Request $request)
    {
        $card = Card::findOrFail($id);

        return view('cards.edit')->with('card', $card);
    }

    public function create(Request $request)
    {
        $request->validate([
            'card_number' => 'required|digits:20',
            'pin' => 'required|digits:4',
            'activation_date' => 'required|date|after:yesterday',
            'expiration_date' => 'required|date|after:activation_date',
            'balance' => 'required|numeric|decimal:2|min:0',
        ]);

        $card = new Card();
        $card->card_number = $request->input('card_number');
        $card->pin = $request->input('pin');
        $card->activation_date = $request->input('activation_date');
        $card->expiration_date = $request->input('expiration_date');
        $card->balance = $request->input('balance');
        $card->user_id = auth()->id();
        $card->save();

        return redirect()->route('cards');
    }

    public function update($id, Request $request)
    {
        $data = $request->validate([
            'card_number' => 'required|digits:20',
            'pin' => 'required|digits:4',
            'activation_date' => 'required|date|after:yesterday',
            'expiration_date' => 'required|date|after:activation_date',
            'balance' => 'required|numeric|decimal:2|min:0',
        ]);

        $card = Card::findOrFail($id);

        if ($card->user_id !== auth()->id()) {
            abort(403);
        }

        $card->card_number = $data['card_number'];
        $card->pin = $data['pin'];
        $card->activation_date = $data['activation_date'];
        $card->expiration_date = $data['expiration_date'];
        $card->balance = $data['balance'];
        $card->save();

        return redirect()->route('cards.one', $id);
    }

    public function delete($id)
    {
        $card = Card::findOrFail($id);

        if ($card->user_id !== auth()->id()) {
            abort(403);
        }

        $card->delete();

        return redirect()->route('cards');
    }
}
