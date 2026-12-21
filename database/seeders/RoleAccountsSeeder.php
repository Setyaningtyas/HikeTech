<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class RoleAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $configuredAccounts = 0;

        foreach ([
            'employee' => User::ROLE_EMPLOYEE,
            'admin' => User::ROLE_ADMIN,
        ] as $accountType => $role) {
            $account = config("role_accounts.{$accountType}", []);

            if ($this->hasConfiguredValues($account)) {
                $this->seedAccount($accountType, $role, $account);
                $configuredAccounts++;
            }
        }

        if ($configuredAccounts === 0) {
            throw new InvalidArgumentException(
                'Configure a complete employee account or admin account in .env.',
            );
        }
    }

    private function hasConfiguredValues(mixed $account): bool
    {
        if (! \is_array($account)) {
            return true;
        }

        foreach ($account as $value) {
            if ($value !== null && (! \is_string($value) || trim($value) !== '')) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<string, mixed>  $account
     */
    private function seedAccount(string $accountType, string $role, mixed $account): void
    {
        if (
            ! \is_array($account)
            || ! \is_string($account['name'] ?? null)
            || trim($account['name']) === ''
            || ! \is_string($account['email'] ?? null)
            || filter_var($account['email'], FILTER_VALIDATE_EMAIL) === false
            || \strlen($account['email']) > 254
            || ! \is_string($account['password'] ?? null)
            || \strlen($account['password']) < 8
            || \strlen($account['password']) > 64
        ) {
            throw new InvalidArgumentException(
                "Periksa {$accountType}: nama, email valid (maksimal 254 karakter), dan password 8-64 karakter wajib diisi di .env.",
            );
        }

        $email = strtolower(trim($account['email']));
        $user = User::firstOrNew(['email' => $email]);
        $isNewUser = ! $user->exists;

        $user->name = trim($account['name']);
        $user->role = $role;

        if ($isNewUser) {
            $user->password = Hash::make($account['password']);
        }

        $user->save();
    }
}
