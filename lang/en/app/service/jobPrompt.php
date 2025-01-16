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
    'systemContent' => 'You are a machine that only returns and replies with valid, iterable RFC8259 compliant JSON in your responses.',
    'translationMessageBlock' => 'Now I will provide you with the information on which the product listing should be created according to the rules defined above. Please use only the provided information and do not invent any additional information. Note that the provided information might be in another language, but the listing must be written completely in :language. All expressions from another language including product names must be translated to :language.',
    'placeholdersAreRequired' => 'Placeholders are required. You need to update fields on page of your prompt for the current language',
    'descriptionIsRequired' => 'Description are required. You need to add this on page of your prompt for the current language',
];
