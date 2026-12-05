<?php

declare(strict_types=1);

namespace KolaySms\Module;

/**
 * Replace {placeholder} tokens in an SMS template.
 */
final class Templates
{
    /**
     * @param array<string, scalar|null> $vars
     */
    public static function render(string $template, array $vars): string
    {
        $replace = [];
        foreach ($vars as $key => $value) {
            $replace['{' . $key . '}'] = (string) $value;
        }

        return strtr($template, $replace);
    }

    public static function hideOtp(string $context, string $message): string
    {
        if (0 === strpos($context, 'otp')) {
            return '[OTP message hidden]';
        }

        return $message;
    }
}
