<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\ChatSession;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('model:prune', ['--model' => [ChatSession::class]])->daily();

Artisan::command('admin:credentials {email}', function () {
    $email = trim($this->argument('email'));
    $password = $this->secret('Kata sandi admin baru', false);
    $confirmation = $this->secret('Ulangi kata sandi admin baru', false);
    $validator = Validator::make([
        'email' => $email,
        'password' => $password,
        'password_confirmation' => $confirmation,
    ], [
        'email' => 'required|email|max:254',
        'password' => 'required|string|min:16|max:72|confirmed',
    ]);
    if ($validator->fails() || strlen((string) $password) > 72) {
        $this->error('Gunakan email valid dan kata sandi yang sama pada kedua isian, minimal 16 karakter dan maksimal 72 byte.');

        return 1;
    }

    $user = User::firstOrNew(['email' => $email]);
    $user->name ??= $email;
    $user->password = $password;
    $user->is_admin = true;
    $user->remember_token = null;
    $user->save();

    $this->info('Akun admin disimpan. Sesi admin yang memakai kata sandi lama sudah tidak berlaku.');

    return 0;
})->purpose('Membuat akun admin atau mengganti kata sandinya secara interaktif');
