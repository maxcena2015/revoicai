<?php

namespace App\Domain\Integration\Demo;

use Illuminate\Support\Str;

/**
 * Prepared, deterministic answers for demo mode. They are built from the product data
 * in the prompt so the generated listings look plausible, but no model is involved.
 */
class DemoAnswers
{
    /**
     * Arguments for the listing function: one value per field of the JSON schema.
     *
     * @param  array<int, array{role: string, content: string}>  $messages
     * @param  array<string, array{type?: string, description?: string}>  $properties
     * @return array<string, mixed>
     */
    public function listing(array $messages, array $properties): array
    {
        $product = $this->product($this->lastUserMessage($messages));

        $values = [];

        foreach (array_keys($properties) as $key) {
            $values[$key] = $this->fieldValue(strtolower($key), $product);
        }

        return $values;
    }

    /**
     * Plain-text answer for prompts without a function (free listing, field regeneration).
     *
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    public function text(array $messages): string
    {
        $prompt = $this->lastUserMessage($messages);
        $product = $this->product($prompt);

        if (preg_match('/rephrase|umformulieren/i', $prompt) && preg_match('/explanations?:\s*(.+?)\.\s*Language/is', $prompt, $m)) {
            return $this->rephrase(trim($m[1]));
        }

        if (preg_match('/unsuitable|ungeeignete/i', $prompt)) {
            return implode(', ', ['kids '.$product['noun'], 'used '.$product['noun'], 'cheap '.$product['noun'], 'replacement parts', 'accessories only']);
        }

        if (preg_match('/keywords that customers|keywords, die kunden/i', $prompt)) {
            return implode(', ', $this->keywords($product));
        }

        return implode("\n\n", [
            '**Title:** '.$this->fieldValue('title', $product),
            "**Bullet points:**\n- ".implode("\n- ", $this->fieldValue('bullet_points', $product)),
            '**Description:** '.strip_tags($this->fieldValue('description', $product)),
            '**Keywords:** '.$this->fieldValue('keywords', $product),
        ]);
    }

    private function fieldValue(string $key, array $product): mixed
    {
        $features = $product['features'];

        return match (true) {
            str_contains($key, 'title') || $key === 'name' => trim($product['brand'].' '.$product['name']).' – '.implode(', ', array_map('ucfirst', array_slice($features, 0, 3))),
            str_contains($key, 'bullet') || str_contains($key, 'feature') => $this->bullets($product),
            str_contains($key, 'desc') => '<p>'.$this->sentence($product).'</p><p>'.$this->closing($product).'</p>',
            str_contains($key, 'keyword') || str_contains($key, 'search') || str_contains($key, 'term') => implode(', ', $this->keywords($product)),
            default => trim($product['brand'].' '.$product['name']),
        };
    }

    /**
     * @return array<int, string>
     */
    private function bullets(array $product): array
    {
        $templates = [
            '%s: designed for everyday use, so you can rely on your %s day after day.',
            '%s: a detail customers mention first – noticeable from the very first use.',
            '%s: made to keep its quality after many uses and washes.',
            '%s: a practical choice for home, travel and gifting.',
            '%s: backed by our satisfaction promise – contact us if anything is not right.',
        ];

        $features = array_values(array_pad($product['features'], 5, 'Quality you can trust'));

        return array_map(
            fn ($template, $feature) => sprintf($template, strtoupper($feature), $product['noun']),
            $templates,
            array_slice($features, 0, 5)
        );
    }

    private function sentence(array $product): string
    {
        $brand = $product['brand'] ? $product['brand'].' ' : '';

        return sprintf(
            'The %s%s combines %s. It is a reliable everyday companion that looks good and lasts.',
            $brand,
            $product['name'],
            $this->listText(array_slice($product['features'], 0, 3))
        );
    }

    private function closing(array $product): string
    {
        return sprintf('Order your %s today and see the difference for yourself.', $product['noun']);
    }

    /**
     * @return array<int, string>
     */
    private function keywords(array $product): array
    {
        $keywords = [strtolower($product['name']), $product['noun']];

        foreach (array_slice($product['features'], 0, 4) as $feature) {
            $keywords[] = strtolower($feature).' '.$product['noun'];
        }

        if ($product['brand']) {
            $keywords[] = strtolower($product['brand']).' '.$product['noun'];
        }

        return array_values(array_unique($keywords));
    }

    private function rephrase(string $value): string
    {
        $parts = array_map('trim', explode(',', $value));

        if (count($parts) > 1) {
            $parts[] = array_shift($parts);

            return Str::ucfirst(implode(', ', $parts));
        }

        return Str::ucfirst($value);
    }

    /**
     * Product data from the prompt: "Product: ...", "Brand: ...", "Features: ..." lines
     * (the demo prompt uses them), otherwise the first words of the text.
     *
     * @return array{name: string, brand: string, noun: string, features: array<int, string>}
     */
    private function product(string $prompt): array
    {
        $field = fn (string $label) => preg_match('/^\s*(?:'.$label.')\s*:\s*(.+)$/mi', $prompt, $m) ? trim($m[1]) : '';

        $name = $field('Product|Produkt');

        if ($name === '') {
            $text = Str::after($prompt, 'description of the item:');
            $name = Str::limit(trim(strtok(trim($text), ".\n") ?: 'Product'), 60, '');
        }

        $features = array_values(array_filter(array_map('trim', preg_split('/[,;]/', $field('Features|Merkmale')))));

        return [
            'name' => $name,
            'brand' => $field('Brand|Marke'),
            'noun' => strtolower(Str::afterLast($name, ' ')) ?: 'product',
            'features' => $features ?: ['premium quality', 'easy care', 'great value'],
        ];
    }

    private function listText(array $items): string
    {
        if (count($items) < 2) {
            return implode('', $items);
        }

        return implode(', ', array_slice($items, 0, -1)).' and '.end($items);
    }

    private function lastUserMessage(array $messages): string
    {
        foreach (array_reverse($messages) as $message) {
            if (($message['role'] ?? null) === 'user') {
                return (string) ($message['content'] ?? '');
            }
        }

        return '';
    }
}
