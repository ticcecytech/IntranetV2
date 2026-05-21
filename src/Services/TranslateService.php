<?php

namespace App\Services;

use ErrorException;
use Stichoza\GoogleTranslate\GoogleTranslate;

class TranslateService
{
    private GoogleTranslate $translator;

    public function __construct()
    {
        $this->translator = new GoogleTranslate();
    }

    /**
     * @throws ErrorException
     */
    public function translate(string $text = null, string $source = 'en', string $target = 'es'): string
    {
        $this->translator->setSource($source);
        $this->translator->setTarget($target);

        return $this->translator->translate($text);
    }
}