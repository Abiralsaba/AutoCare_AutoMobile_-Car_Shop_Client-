<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

Artisan::command('autocare:staff {--role=admin}', function () {
    $role = $this->option('role');
    if (! in_array($role, ['admin', 'workshop'], true)) {
        $this->error('Choose the admin or workshop role.');

        return 1;
    }

    $name = (string) $this->ask('Full name');
    $email = Str::lower(trim((string) $this->ask('Email address')));
    $password = $this->secret('Password (at least 14 characters)');
    $confirmation = $this->secret('Repeat password');
    $validator = Validator::make(compact('name', 'email', 'password', 'confirmation') + ['password_confirmation' => $confirmation], [
        'name' => ['required', 'string', 'max:120'],
        'email' => ['required', 'email:rfc', 'max:254', 'unique:users,email'],
        'password' => ['required', 'string', 'max:128', 'confirmed', Password::min(14)],
    ]);
    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $message) {
            $this->error($message);
        }

        return 1;
    }

    $user = new User;
    $user->forceFill(compact('name', 'email', 'password', 'role'))->save();
    $this->info('Staff account created. Sign in at '.url('/admin').'.');

    return 0;
})->purpose('Create a staff account with a hidden password prompt');
