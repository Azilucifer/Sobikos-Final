<?php

namespace App\GraphQL\Mutations;

use App\Models\BoardingHouse;
use App\Models\Room;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

final class CreateKamar
{
    /**
     * @param  array<string, mixed>  $args
     */
    public function __invoke(mixed $_, array $args): Room
    {
        $user = $this->resolveUser();

        if (! $user) {
            throw new AuthenticationException('Autentikasi diperlukan untuk menambahkan kamar.');
        }

        if (! $user->isManager()) {
            throw new AuthorizationException('Hanya pemilik kos atau administrator yang dapat menambahkan kamar.');
        }

        $boardingHouse = BoardingHouse::findOrFail($args['boarding_house_id']);

        if (! $user->ownsOrIsAdmin($boardingHouse->user_id)) {
            throw new AuthorizationException('Anda tidak berhak menambahkan kamar ke kos milik pengguna lain.');
        }

        return Room::create([
            'boarding_house_id' => $boardingHouse->id,
            'name'              => $args['name'],
            'price_per_month'   => (int) round((float) $args['price_per_month']),
            'room_type'         => $args['room_type'] ?? 'Standard',
            'square_feet'       => (int) round((float) ($args['square_feet'] ?? 0)),
            'capacity'          => (int) ($args['capacity'] ?? 1),
            'is_available'      => (bool) ($args['is_available'] ?? true),
        ]);
    }

    private function resolveUser(): ?User
    {
        if (Auth::check()) {
            return Auth::user();
        }

        $request = request();
        $email = $request->getUser();
        $password = $request->getPassword();

        if ($email && $password !== null) {
            $user = User::where('email', $email)->first();
            if ($user && Hash::check($password, $user->password)) {
                return $user;
            }
        }

        return null;
    }
}
