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
    'template_positive_keywords' => 'I need help creating a product listing for Amazon.

In the first step I need the 15 most relevant :target_output_lang: keywords that customers use to search for such an article. 

The list may not contain your own or third-party brands.

Please reply with the keyword list only.

The keywords should be on English.

Here is the description of the item:

:placeholder',
    'template_negative_keywords' => 'I need help creating a product listing for Amazon.

Identify 20 unsuitable :target_output_lang keywords that basically fit the product or category but perhaps describe different styles, cuts, sizes or types of the product and are unsuitable for this article.

Please only answer with the keyword list.

The keywords should be on English.

Here is the description of the item:

:placeholder',
    'template_listing' => "I need help creating a product listing for Amazon.

The product description consists of the following elements:

- Product title
- 5 bullet points
- Product description
- Keyword list

The following rules apply to the product title:
- The title must have a minimum of 80 and a maximum of 150 characters.
- The most important product facts and keywords in the first 50 characters of the title.
- The brand of the item is right at the beginning of the title.
- The title should be readable and not appear too choppy.
- Use word combinations but also individual words
- Include selected positive keywords if possible
- Don't use any of the negative keywords

The following rules apply to the 5 bullet points:
- Write 5 bullet points
- Each of the 5 bullet points must be a minimum of 165 characters long but a maximum of 200 characters long
- The 5 bullet points must be at least 900 characters long in total
- Start each paragraph with a descriptive advantage feature and then explain the product features in complete sentences in at least 165 characters per bullet point.
- All positive keywords listed below should be placed in the bullet points
- Don't use any of the negative keywords

The following rules apply to the product description:
- The product description has at least 1,500 characters
- The product description has a maximum of 2,000 characters
- The product description should be formatted as Markdown
- The product description uses positive keywords and other relevant keywords that have not yet been used
- The keywords can also be repeated in the product description
- Don't use any of the negative keywords

The following rules apply to the keyword list:
- The keywords in the keyword list are in one line and are separated by commas
- The keyword list should contain, among other things, typical typos of positive keywords.
- Do not use your own or third-party brands in the keywords.
- Each word should only appear once. Try to avoid repeating words.
- The keyword list consists of a maximum of 230 letters. Don't use commas. Remove duplicate words. Write everything in lower case.

Here is the description of the item:

:placeholder

Here are the positive keywords:

:positive_keywords

Here are the negative keywords:

:negative_keywords

Just reply with the listing. Don't give any further explanations. Format the listing as Markdown. Your answer should contain four Level 2 subheadings (##):

- Product title
- Bullet points
- Product description
- Keywords

The listing should be on :target_output_lang.",
    'template_mattermost_webhook' => '### ChatGPT Listing Creator

:placeholder

E-Mail: :email_adress

Output language: :output_lang',
];
