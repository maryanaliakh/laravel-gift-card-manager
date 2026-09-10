<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_cards(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get(route('cards'));

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_view_own_card(): void
    {
        $user = User::factory()->create();

        $card = Card::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('cards.one', $card->id));

        $response->assertStatus(200);
    }

    public function test_authenticated_user_cannot_view_another_users_card(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();

        $card = Card::factory()->create([
            'user_id' => $anotherUser->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('cards.one', $card->id));

        $response->assertStatus(403);
    }

    public function test_authenticated_user_cannot_view_nonexistent_card(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/cards/99999');

        $response->assertStatus(403);
    }

    public function test_authenticated_user_can_create_card(): void
    {
        $user = User::factory()->create();
        $this->travelTo('2000-01-01T00:00:00');


        $response = $this
            ->actingAs($user)
            ->post(route('cards.create'), [
                'card_number' => '12345678901234561111',
                'pin' => '1234',
                'activation_date' => '2021-10-01T10:10:00',
                'expiration_date' => '2022-10-01',
                'balance' => '100.00',
            ]);

        $response->assertStatus(302);

        $response->assertSessionDoesntHaveErrors();

        $this->assertDatabaseHas('cards', [
            'card_number' => '12345678901234561111',
            'pin' => '1234',
            'activation_date' => '2021-10-01T10:10:00',
            'expiration_date' => '2022-10-01',
            'balance' => 100,
            'user_id' => $user->id,
        ]);
    }

    public function test_authenticated_user_can_update_own_card(): void
    {
        $user = User::factory()->create();
        $card = Card::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->post(route('cards.update', $card->id), [
                'card_number' => '98765432109876543210',
                'pin' => '5678',
                'activation_date' => '2027-10-01T10:10:00',
                'expiration_date' => '2028-10-01',
                'balance' => '200.00',
            ]);

        $response->assertStatus(302);

        $this->assertDatabaseHas('cards', [
            'id' => $card->id,
            'card_number' => '98765432109876543210',
            'pin' => '5678',
            'balance' => 200,
            'user_id' => $user->id,
        ]);
    }

    public function test_authenticated_user_cannot_update_another_users_card(): void {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $card = Card::factory()->create([
            'user_id' => $anotherUser->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->post(route('cards.update', $card->id), [
                'card_number' => '98765432109876543210',
                'pin' => '5678',
                'activation_date' => '2027-10-01T10:10:00',
                'expiration_date' => '2028-10-01',
                'balance' => '200.00',
            ]);
        $response->assertStatus(403);

        $this->assertDatabaseHas('cards', [
            'id' => $card->id,
            'user_id' => $anotherUser->id,
        ]);
    }

    public function test_authenticated_user_can_delete_own_card(): void
    {
        $user = User::factory()->create();

        $card = Card::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('cards.delete', $card->id));

        $response->assertStatus(302);

        $this->assertDatabaseMissing('cards', [
            'id' => $card->id,
        ]);
    }

    public function test_authenticated_user_cannot_delete_another_users_card(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();

        $card = Card::factory()->create([
            'user_id' => $anotherUser->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('cards.delete', $card->id));

        $response->assertStatus(403);

        $this->assertDatabaseHas('cards', [
            'id' => $card->id,
            'user_id' => $anotherUser->id,
        ]);
    }



    public function test_guest_cannot_view_cards(): void
    {
        $response = $this->get('/cards');

        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_create_card(): void
    {
        $response = $this->post('/cards/create');

        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_update_card(): void
    {
        $card = Card::factory()->create();

        $response = $this
            ->post(route('cards.update', $card->id), [
                'card_number' => '98765432109876543210',
                'pin' => '5678',
                'activation_date' => '2027-10-01T10:10:00',
                'expiration_date' => '2028-10-01',
                'balance' => '200.00',
            ]);

        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_delete_card(): void
    {
        $card = Card::factory()->create();

        $response = $this->get(route('cards.delete', $card->id));

        $response->assertRedirect('/login');
    }
}
