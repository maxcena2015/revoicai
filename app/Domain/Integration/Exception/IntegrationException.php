<?php

namespace App\Domain\Integration\Exception;

use Exception;

class IntegrationException extends Exception
{
    /**
     * @var string
     */
    public $target;

    /**
     * @var \Illuminate\Support\Collection
     */
    public $innerContext;

    /**
     * @param  string  $target
     * @param  array  $context
     * @param  string  $message
     */
    public function __construct($target, $context = [], $message = '')
    {
        $this->target = $target;
        $this->innerContext = collect($context);
        parent::__construct('An error occurred with '.$target.($message ? ": $message" : ''), 400);
    }

    /**
     * Get the exception's context information.
     *
     * @param  string  $key
     * @return array
     */
    public function getContext($key)
    {
        return $this->innerContext->get($key);
    }

    /**
     * Get the exception's context information.
     *
     * @return array
     */
    public function context()
    {
        return $this->innerContext->toArray();
    }

    /**
     * Render the exception into an HTTP response.
     *
     * @return \Illuminate\Http\Response
     */
    public function render()
    {
        return back()->withErrors([$this->target => $this->message]);
    }
}
