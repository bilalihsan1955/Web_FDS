<?php

namespace App\View\Composers;

use App\Chatbot\Chatbot;
use Roots\Acorn\View\Composer;

/**
 * Data widget chatbot untuk layout utama: `$fds_chatbot` berisi endpoint & sapaan, atau null bila nonaktif.
 */
class ChatbotWidget extends Composer
{
    protected static $views = ['layouts.app'];

    protected function override()
    {
        return ['fds_chatbot' => Chatbot::widget()];
    }
}
