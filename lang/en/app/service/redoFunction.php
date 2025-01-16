<?php

/*
|--------------------------------------------------------------------------
| Authentication Language Lines
|--------------------------------------------------------------------------
|
| The following language lines are used during authentication for various
| messages that we need to display to the user. You are free to modify
| these language lines according to your application's requirements.
|
*/

return [
    'prompt' => "Please rephrase a :field_name and make sure it is between :field_limit_min and :field_limit_max characters in length, including spaces. After composing, confirm that its character count falls within this range, if it is not, regenerate again until it satisfy limitations. Just reply with new value. Don\'t give any further explanations: :changeable_field_value. Language of the response should be :output_lang_name",
];
