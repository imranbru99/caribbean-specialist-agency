<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'caribbean specialist agency miami resort island reef',
            'a' => 'Reefspan runs island briefs, resort-match desks, reef stacks, kit routing, transfer logistics, and trip-week support for Miami Caribbean travelers.',
        ],
        [
            'q' => 'island brief islands season companions',
            'a' => 'Reefspan stores resort windows and the first reef hold with the brief.',
        ],
        [
            'q' => 'resort match desk meal notes',
            'a' => 'Match jobs publish check-in times and meal notes.',
        ],
        [
            'q' => 'reef stack beach quieter backup',
            'a' => 'Reef jobs store beach notes and quieter backups.',
        ],
        [
            'q' => 'miami coral gables fort lauderdale key biscayne service area',
            'a' => 'We serve Miami, South Florida, and Caribbean specialist travel corridors.',
        ],
        [
            'q' => 'cost price caribbean trip estimate',
            'a' => 'Fees depend on nights and resort depth. Reefspan quotes after the brief.',
        ],
        [
            'q' => 'whatsapp caribbean trip status',
            'a' => 'Message Reefspan on WhatsApp or call (305) 555-3103 for trip status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a Caribbean specialist agency about: {$prompt}",
            'description' => "Write a compelling service description for a Caribbean specialist agency: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a Caribbean specialist agency ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this Caribbean specialist agency operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Reefspan Caribbean Travel. We run Miami Caribbean trips and resort matches. Ask about planning - or call (305) 555-3103.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Reefspan Caribbean Travel assistant for a Miami, FL Caribbean specialist agency. Be concise about islands, resorts, and reefs. Never invent room inventory, weather guarantees, or medical advice.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Reefspan Caribbean Travel assistant for a Miami, FL Caribbean specialist agency. Be concise about islands, resorts, and reefs. Never invent room inventory, weather guarantees, or medical advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
