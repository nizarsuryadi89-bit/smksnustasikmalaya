<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create {--name= : Nama lengkap admin} {--email= : Email login admin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Buat atau perbarui akun administrator untuk portal berita sekolah tanpa menyimpan kata sandi di kode.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = (string) ($this->option('name') ?: $this->ask('Nama lengkap admin', 'Admin SMKS NU'));
        $email = (string) ($this->option('email') ?: $this->ask('Email login admin', 'admin@smknutasikmalaya.sch.id'));
        $password = (string) $this->secret('Kata sandi admin (minimal 8 karakter)');
        $passwordConfirmation = (string) $this->secret('Ulangi kata sandi admin');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::query()->firstOrNew(['email' => $email]);
        $user->name = $name;
        $user->password = $password;
        $user->is_admin = true;
        $user->email_verified_at = now();
        $user->save();

        $this->info("Akun admin berhasil disiapkan untuk {$user->email}.");

        return self::SUCCESS;
    }
}
