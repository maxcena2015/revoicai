<?php

namespace App\Domain\BlacklistEmail\Service;

use App\Domain\BlacklistEmail\Model\BlacklistEmail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class BlacklistEmailService
{
    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validator(array $data)
    {
        return Validator::make($data, [
            'email' => ['required', 'string', 'email:rfc,filter', 'max:255', 'unique:blacklist_emails'],
        ]);
    }

    /**
     * Validate and add new email to blacklist
     *
     * @param  strimg  $email
     * @return \App\Domain\BlacklistEmail\Model\BlacklistEmail
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create($email)
    {
        $validator = $this->validator(['email' => $email]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $blacklist_email = BlacklistEmail::create(array_merge($validator->validated(),
            [
                'create_user_id' => Auth::id(),
            ]
        ));

        return $blacklist_email;
    }

    /**
     * Delete the given email from blacklist
     *
     * @param  string  $email
     * @return void
     */
    public function destroy($email)
    {
        $blacklist_email = BlacklistEmail::getBlacklistEmailByEmail($email);

        return $blacklist_email ? $blacklist_email->delete() : false;

    }

    /**
     * Get blacklist emails
     *
     * @return array
     */
    public function getBlacklistEmails()
    {
        return BlacklistEmail::getListEmails();
    }

    /**
     * Check email on blacklist
     *
     * @param  string  $email
     * @return bollean
     */
    public function checkEmailOnBlacklist($email)
    {
        return in_array(strtolower($email), $this->getBlacklistEmails());
    }
}
