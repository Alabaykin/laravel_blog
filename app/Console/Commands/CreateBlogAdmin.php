<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CreateBlogAdmin extends Command
{
    protected $signature = 'blog:create-admin {email}';

    protected $description = 'Создать администратора блога';

    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->error('Запустите команду в интерактивном терминале.');

            return self::FAILURE;
        }

        $email = Str::lower(trim($this->argument('email')));
        $validator = Validator::make(['email' => $email], [
            'email' => 'required|email|max:254|unique:users',
        ]);

        if ($validator->fails()) {
            $this->error('Укажите корректный email, который ещё не используется.');

            return self::FAILURE;
        }

        $password = $this->secret('Пароль (от 12 символов, до 72 байт)');
        if (! is_string($password) || mb_strlen($password) < 12 || strlen($password) > 72) {
            $this->error('Пароль должен содержать от 12 символов и занимать до 72 байт.');

            return self::FAILURE;
        }

        if ($password !== $this->secret('Повторите пароль')) {
            $this->error('Пароли не совпадают.');

            return self::FAILURE;
        }

        $user = new User(['name' => 'Администратор', 'email' => $email, 'password' => $password]);
        $user->is_admin = true;
        $user->save();

        $this->info("Администратор {$email} создан.");

        return self::SUCCESS;
    }
}
