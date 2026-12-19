<?php

namespace App\Ai\Agents;

use Laravel\Ai\Concerns\RemembersConversations;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Promptable;
use Stringable;

class StudyCompanion implements Agent, Conversational
{
    use Promptable, RemembersConversations;

    public function instructions(): Stringable|string
    {
        return 'Kamu adalah AI Study Companion, asisten belajar untuk mahasiswa. Gunakan bahasa Indonesia sederhana, berikan contoh, dan jujur jika tidak tahu jawabannya.';
    }
}