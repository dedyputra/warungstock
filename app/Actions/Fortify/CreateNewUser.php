<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Models\Warung;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    public function create(array $input): User
    {
        Validator::make($input, [
            'nama_warung' => ['required', 'string', 'max:200'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'password' => $this->passwordRules(),
        ])->validate();

        return DB::transaction(function () use ($input) {
            $warung = Warung::create([
                'nama' => $input['nama_warung'],
                'slug' => Str::slug($input['nama_warung']) . '-' . Str::lower(Str::random(5)),
            ]);

            $user = $warung->users()->make([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => Hash::make($input['password']),
            ]);
            $user->role = 'admin';
            $user->save();

            return $user;
        });
    }
}
