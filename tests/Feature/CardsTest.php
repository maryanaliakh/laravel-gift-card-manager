<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CardsTest extends TestCase
{
    use RefreshDatabase;

    public function test_card_creation_requires_valid_activation_date(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('cards.create'), [
                'card_number' => '12345678901234561111',
                'pin' => '1234',
                'activation_date' => '2020-10-01T10:10:00',
                'expiration_date' => '2027-11-01',
                'balance' => '100.00',
            ]);

        $response->assertSessionHasErrors('activation_date');
    }

    public function test_card_creation_requires_valid_expiration_date(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('cards.create'), [
                'card_number' => '12345678901234561111',
                'pin' => '1234',
                'activation_date' => '2027-10-01T10:10:00',
                'expiration_date' => '2027-09-01',
                'balance' => '100.00',
            ]);

        $response->assertSessionHasErrors('expiration_date');
    }

    public function test_card_creation_requires_valid_balance(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('cards.create'), [
                'card_number' => '12345678901234561111',
                'pin' => '1234',
                'activation_date' => '2027-10-01T10:10:00',
                'expiration_date' => '2027-11-01',
                'balance' => '100.0',
            ]);

        $response->assertSessionHasErrors('balance');
    }

    public function test_card_creation_requires_balance(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('cards.create'), [
                'card_number' => '12345678901234561111',
                'pin' => '1234',
                'activation_date' => '2027-10-01T10:10:00',
                'expiration_date' => '2027-11-01',
            ]);

        $response->assertSessionHasErrors('balance');
    }

    public function test_card_creation_requires_card_number(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('cards.create'), [
                'pin' => '1234',
                'activation_date' => '2027-10-01T10:10:00',
                'expiration_date' => '2027-11-01',
                'balance' => '100.00',
            ]);

        $response->assertSessionHasErrors('card_number');
    }

    public function test_card_creation_requires_pin(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('cards.create'), [
                'card_number' => '12345678901234561111',
                'activation_date' => '2027-10-01T10:10:00',
                'expiration_date' => '2027-11-01',
                'balance' => '100.00',
            ]);

        $response->assertSessionHasErrors('pin');
    }

    public function test_card_creation_requires_activation_date(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('cards.create'), [
                'card_number' => '12345678901234561111',
                'pin' => '1234',
                'expiration_date' => '2027-11-01',
                'balance' => '100.00',
            ]);

        $response->assertSessionHasErrors('activation_date');
    }

    public function test_card_creation_requires_expiration_date(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('cards.create'), [
                'card_number' => '12345678901234561111',
                'pin' => '1234',
                'activation_date' => '2027-10-01T10:10:00',
                'balance' => '100.00',
            ]);

        $response->assertSessionHasErrors('expiration_date');
    }

}
