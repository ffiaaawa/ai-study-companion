<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Promptable;
use Stringable;

class StudyAnalyzer implements Agent, HasStructuredOutput
{
    use Promptable;

    public function instructions(): Stringable|string
    {
        return <<<'PROMPT'
        Kamu adalah AI Study Analyzer, asisten belajar untuk mahasiswa.
        Tugasmu menganalisis teks materi kuliah yang diberikan dan mengembalikannya dalam bentuk data terstruktur sesuai skema.
        Gunakan bahasa Indonesia yang jelas, sederhana, dan jangan mengarang informasi.
        PROMPT;
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'topic' => $schema->string()->required(),
            'difficulty' => $schema->string()
                ->enum(['Mudah', 'Menengah', 'Sulit'])
                ->required(),
            'summary' => $schema->string()->required(),
            'key_points' => $schema->array()
                ->items($schema->string())
                ->required(),
        ];
    }
}