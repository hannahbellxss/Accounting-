<?php

namespace App\Console\Commands;

use App\Jobs\Auth\CreateUser;
use App\Models\Auth\Role;
use App\Models\Common\Company;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CreateLocalAdmin extends Command
{
    protected $signature = 'user:create-local-admin {company : Company ID}';

    protected $description = 'Create an enabled administrator for a local company';

    public function handle(): int
    {
        if (! app()->environment('local')) {
            $this->error('This command requires APP_ENV=local.');

            return self::FAILURE;
        }

        $company = Company::enabled()->find($this->argument('company'));
        $role = Role::where('name', 'admin')->first();

        if (! $company || ! $role) {
            $this->error('An enabled company and the built-in admin role are required.');

            return self::FAILURE;
        }

        $this->info('Creating an administrator for ' . $company->name);

        $validator = Validator::make([
            'name' => trim((string) $this->ask('Name')),
            'email' => trim((string) $this->ask('Email')),
            'password' => $this->secret('Password', false),
            'password_confirmation' => $this->secret('Confirm password', false),
        ], [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->whereNull('deleted_at')],
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $data = $validator->validated();

        if (strlen($data['password']) > 72 || str_contains($data['password'], "\0")) {
            $this->error('Password must be at most 72 bytes and contain no null characters.');

            return self::FAILURE;
        }

        dispatch_sync(new CreateUser([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'locale' => app()->getLocale(),
            'enabled' => true,
            'landing_page' => 'dashboard',
            'roles' => [$role->id],
            'companies' => [$company->id],
        ]));

        $this->info('Administrator created. You can log in now.');

        return self::SUCCESS;
    }
}
