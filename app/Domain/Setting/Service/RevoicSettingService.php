<?php

namespace App\Domain\Setting\Service;

use App\Domain\Setting\Model\RevoicSetting;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class RevoicSettingService
{
    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validator(array $data)
    {
        return Validator::make($data, [
            'key' => ['required', 'string'],
            'value' => ['nullable'],
            'description' => ['nullable', 'string'],
        ]);
    }

    /**
     * Validate and create a Revoic Settings.
     *
     * @return \App\Domain\Setting\Model\RevoicSetting
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create(array $data)
    {
        $validator = $this->validator($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $setting = RevoicSetting::create($validator->validated());

        return $setting;
    }

    /**
     * Validate and Update a Revoic Setting.
     *
     * @return \App\Domain\Setting\Model\RevoicSetting
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(RevoicSetting $setting, array $data)
    {
        $validator = $this->validator($data);

        if ($validator->fails()) {

            throw new ValidationException($validator);
        }

        $setting->update($validator->validated());

        return $setting;
    }

    /**
     * Delete the given Revoic Settings
     *
     * @return void
     */
    public function destroy(RevoicSetting $setting)
    {
        $setting->delete();
    }
}
