<?php
namespace GutenStyle\Deps\BitApps\WPValidator\Rules;

use GutenStyle\Deps\BitApps\WPValidator\Helpers;
use GutenStyle\Deps\BitApps\WPValidator\Rule;

class RequiredRule extends Rule
{
    use Helpers;

    private $message = 'The :attribute field is required';

    public function validate($value): bool
    {
        return !$this->isEmpty($value);
    }

    public function message()
    {
        return $this->message;
    }
}
