<?php

namespace App\Console\Commands;

use App\Models\StaffProfile;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BootstrapFirstStaff extends Command
{
    protected $signature = 'aesss:bootstrap-first-staff';

    protected $description = 'Provision the first StaffProfile from the local console during initial setup';

    public function handle(): int
    {
        if (! app()->environment('local')) {
            $this->components->error('This initial setup command is available only in the local environment.');

            return self::FAILURE;
        }

        if (StaffProfile::query()->exists()) {
            $this->components->error('A StaffProfile already exists. Use User Role Management to grant additional Staff access.');

            return self::FAILURE;
        }

        $email = trim((string) $this->ask('Email address of the existing user to receive initial Staff access'));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->components->error('Enter a valid email address.');

            return self::INVALID;
        }

        $user = User::query()->where('ucaEmail', $email)->first();
        if (! $user) {
            $this->components->error('No existing AESSS user has that email. Register the account first, then run this command again.');

            return self::FAILURE;
        }

        $staffName = trim((string) $this->ask('Staff name', $user->parentProfile?->pName ?? $user->ucaEmail));
        $phoneNumber = trim((string) $this->ask('Staff phone number', $user->parentProfile?->pPhoneNumber ?? ''));

        if ($staffName === '' || $phoneNumber === '') {
            $this->components->error('Staff name and phone number are required.');

            return self::INVALID;
        }

        if (! $user->isActive()) {
            $this->components->error('The account must be active.');
            return self::FAILURE;
        }
        if (! $this->confirm("Grant the first Staff access to {$user->ucaEmail}?", false)) {
            $this->components->info('No Staff access was granted.');

            return self::INVALID;
        }

        $created = DB::transaction(function () use ($user, $staffName, $phoneNumber): bool {
            if (StaffProfile::query()->lockForUpdate()->exists()) {
                return false;
            }

            $lockedUser = User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();
            if ($lockedUser->staffProfile()->exists()) {
                return false;
            }

            $lockedUser->staffProfile()->create([
                'sName' => $staffName,
                'sPhoneNumber' => $phoneNumber,
            ]);

            return true;
        });

        if (! $created) {
            $this->components->error('Staff access changed while this command was running; no profile was created.');

            return self::FAILURE;
        }

        $this->components->info("Initial Staff access was granted to {$user->ucaEmail}.");

        return self::SUCCESS;
    }
}
