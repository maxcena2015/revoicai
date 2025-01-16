<?php

namespace App\Domain\User\Service;

use App\Domain\User\Facade\TeamService;
use App\Domain\User\Model\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\UpdatesUserPasswords;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;
use Laravel\Fortify\Rules\Password;
use Laravel\Jetstream\Jetstream;

class UserService implements UpdatesUserProfileInformation, UpdatesUserPasswords
{
    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorCreate(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', new Password, 'confirmed'],
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorAdminCreate(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', new Password, 'confirmed'],
            'personalTeamName' => ['nullable', 'string', 'max:255'],
        ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorUpdate(User $user, array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'photo' => ['nullable', 'mimes:jpg,jpeg,png', 'max:1024'],
            'lang' => ['nullable', 'in:'.implode(',', config('app.locales'))],
        ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorUpdateIsAdmin(User $user, array $data)
    {
        return Validator::make($data, [
            'is_admin' => ['required', 'boolean'],
        ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorUpdatePassword(User $user, array $data, array $options)
    {
        $validator = Validator::make($data, [
            'current_password' => ['required', 'string', 'current_password:web'],
            'password' => ['required', 'string', 'min:8', new Password, 'confirmed'],
        ], [
            'current_password.current_password' => __('app/service/user.passwordNotMatchCurrent'),
        ]);

        if (isset($options['verify_current'])) {
            $validator = $validator->after(function ($validator) use ($user, $data) {
                if (! isset($data['current_password']) || ! Hash::check($data['current_password'], $user->password)) {
                    $validator->errors()->add('current_password', __('app/service/user.passwordNotMatchCurrent'));
                }
            });
        }

        return $validator;
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorUpdateLanguage(array $data)
    {
        return Validator::make($data, [
            'lang' => ['nullable', 'in:'.implode(',', config('app.locales'))],
        ]);
    }

    /**
     * Validate and create a newly registered user.
     *
     * @paran array $data
     *
     * @return \App\Domain\User\Model\User
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create(array $data)
    {
        $validator = $this->validatorCreate($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return tap(User::create([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'password' => Hash::make($data['password']),
        ]), function ($user) {
            TeamService::createPersonal($user);
        });
    }

    /**
     * Validate and create a new user via admin.
     *
     * @return \App\Domain\User\Model\User
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function adminCreate(array $data)
    {
        $validator = $this->validatorAdminCreate($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'password' => Hash::make($data['password']),
            'email_verified_at' => now(),
        ]);

        if ($personal_team = TeamService::createPersonal($user, $data['personalTeamName'])) {
            $user->update(['current_team_id' => $personal_team->id]);
        }

        return $user;
    }

    /**
     * @return \App\Domain\User\Model\User
     *
     * @throws \Illuminate\Validation\ValidationException|Exception
     */
    public function update(User $user, array $data)
    {
        $validator = $this->validatorUpdate($user, $data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        if (isset($data['photo'])) {
            $user->updateProfilePhoto($data['photo']);
        }

        if (isset($data['delete_photo']) && $data['delete_photo']) {
            $user->deleteProfilePhoto();
        }

        if ($data['email'] !== $user->email &&
            $user instanceof MustVerifyEmail) {
            $this->updateVerifiedUser($user, $data);
        } else {
            $user->fill($validator->validated())->save();
        }

        return $user;
    }

    /**
     * @param  array  $data
     * @return \App\Domain\User\Model\User
     *
     * @throws \Illuminate\Validation\ValidationException|Exception
     */
    public function updateIsAdmin(User $user, $data)
    {
        $validator = $this->validatorUpdateIsAdmin($user, $data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $user->forceFill($validator->validated())->save();

        return $user;
    }

    /**
     * Update the given verified user's profile information.
     *
     * @param  mixed  $user
     * @return void
     */
    protected function updateVerifiedUser($user, array $data)
    {
        $user->forceFill([
            'email' => $data['email'],
            'email_verified_at' => null,
        ])->save();

        $user->sendEmailVerificationNotification();
    }

    /**
     * @return \App\Domain\User\Model\User
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function updatePassword(User $user, array $data, array $options)
    {
        $validator = $this->validatorUpdatePassword($user, $data, $options);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $user->forceFill([
            'password' => Hash::make($data['password']),
        ])->save();

        return $user;
    }

    /**
     * @return \App\Domain\User\Model\User
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function updateLanguage(User $user, array $data)
    {
        $validator = $this->validatorUpdateLanguage($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $user->forceFill([
            'lang' => $data['lang'],
        ])->save();

        Cookie::queue(Cookie::make('locale', $user->lang, config('app.locale_minutes_cookie')));

        return $user;
    }

    /**
     * @return \App\Domain\User\Model\User
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function resetTwoFactor(User $user)
    {
        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
        ])->save();

        return $user;
    }

    /**
     * @return void
     */
    public function delete(User $user)
    {
        TeamService::deleteTeams($user);

        $user->deleteProfilePhoto();
        $user->tokens->each->delete();
        $user->delete();
    }
}
