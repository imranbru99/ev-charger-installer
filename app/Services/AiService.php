<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    protected array $faq = [
        'level 2 charger' => 'A Level 2 charger (240V) typically delivers 19–40+ miles of range per hour—far faster than a standard 120V outlet. Voltara installs hardwired and plug-in Level 2 units for homes, multifamily, and light commercial sites across the Austin metro.',
        'how long timeline' => 'Most residential Level 2 installs take 3–6 hours once the load calculation and permit are cleared. Panel upgrades or long conduit runs can extend to a full day. Fleet multi-port installs are scheduled as multi-day projects.',
        'cost price estimate' => 'Voltara residential Level 2 installs typically range from $850–$2,800 for straightforward runs, and $3,200–$8,500 when a panel upgrade or trench is required. Fleet and commercial pricing depends on ports, amperage, and utility coordination.',
        'panel upgrade load' => 'We run a NEC load calculation before every install. If your panel lacks capacity, we quote a right-sized upgrade or load-management EVSE so you are not surprised on install day.',
        'warranty' => 'Voltara includes a 3-year workmanship warranty on labor and mounting. Equipment warranties follow the charger manufacturer (often 3–5 years). We register eligible units for you.',
        'process steps' => 'Our process: 1) Site survey & load calc, 2) Permit / HOA packet, 3) Panel or circuit prep, 4) Conduit & charger mount, 5) Energize, commission, and walkthrough with your app.',
        'permits hoa' => 'We handle City of Austin and common Travis County permit packages. HOA exterior mounting rules are checked before we drill. Multifamily installs may need property-manager approval.',
        'contact book' => 'Call or text Voltara Chargeworks at (512) 555-0188, email hello@voltaracharge.com, or use the contact form. Serving Austin, Round Rock, Cedar Park, Pflugerville, Georgetown, and nearby Central Texas communities.',
        'admin login' => 'Staff access the ERP at /admin. Contact your manager if you need credentials reset—never share passwords in chat.',
        'inventory chargers' => 'We stock Level 2 EVSE units, NEMA receptacles, breakers, wire, conduit, and mounting kits. Low-stock SKUs appear on the Inventory screen in admin.',
    ];

    public function chat(string $question, ?string $sessionId = null): array
    {
        $answer = null;
        $source = 'faq';

        if ($key = config('services.openai.key')) {
            try {
                $answer = $this->callOpenAi($question, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $answer = null;
            }
        }

        if (! $answer && ($gemini = config('services.gemini.key'))) {
            try {
                $answer = $this->callGemini($question, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $answer = null;
            }
        }

        if (! $answer) {
            $answer = $this->faqAnswer($question);
            $source = 'faq';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'question' => $question,
            'answer' => $answer,
            'source' => $source,
        ]);

        return ['answer' => $answer, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $system = match ($type) {
            'blog' => 'Write an SEO blog post for Voltara Chargeworks about residential and fleet EV charger installation in Austin, TX. Use clear headings and practical tips.',
            'description' => 'Write a compelling service description for Voltara Chargeworks EV charger installation.',
            'suggestion' => 'Suggest operational automations for a US EV charger installer SME ERP.',
            'troubleshoot' => 'Help a Voltara admin troubleshoot an EV charger install operations issue.',
            default => 'You are a helpful assistant for Voltara Chargeworks.',
        };

        if ($key = config('services.openai.key')) {
            try {
                return $this->callOpenAi($prompt, $key, $system);
            } catch (\Throwable) {
                // fall through
            }
        }

        return $this->demoGenerate($type, $prompt);
    }

    protected function faqAnswer(string $question): string
    {
        $q = Str::lower($question);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $keys => $answer) {
            $score = 0;
            foreach (explode(' ', $keys) as $word) {
                if (str_contains($q, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $answer;
            }
        }

        return $best ?? 'Thanks for reaching out to Voltara Chargeworks! We install Level 2 home and fleet EV chargers across the Austin metro. Call (512) 555-0188 or leave details on our contact form for a free site survey and load calculation.';
    }

    protected function demoGenerate(string $type, string $prompt): string
    {
        return match ($type) {
            'blog' => "# EV Charger Planning for {$prompt}\n\nAustin drivers are switching to overnight Level 2 charging so every morning starts with a full pack. At Voltara Chargeworks we size circuits to the NEC, mount weather-rated EVSE correctly, and commission the app so your garage or parking bay just works.\n\nKey takeaways: confirm panel capacity early, plan conduit paths before drywall finishes, and choose hardwired vs NEMA plug based on future vehicle flexibility.",
            'description' => "Voltara Chargeworks installs inspection-ready Level 2 EV chargers for Austin homes, multifamily, and light fleet lots. We handle load calculations, permits, panel upgrades when needed, and clean commissioning. Prompt focus: {$prompt}",
            'suggestion' => "Automation ideas for Voltara ERP:\n1. Auto-create site-survey appointments when a contact form mentions 'Level 2' or 'Tesla'.\n2. Low-stock alerts when 40A/48A breakers or EVSE units drop below reorder points.\n3. Invoice drafts generated when a job moves to 'completed'.\n4. WhatsApp follow-up 24 hours after load-calc visits.\n5. AI draft blog posts from completed install photo tags.\nContext: {$prompt}",
            'troubleshoot' => "Troubleshooting guide for: {$prompt}\n\n1. Confirm the job status and assigned electrician in Jobs.\n2. Check appointment conflicts on the calendar (survey vs install).\n3. Verify invoice payment status before scheduling panel upgrade day.\n4. Review inventory for the EVSE SKU reserved on that job.\n5. If AI chat is offline, FAQ fallback still answers common charger questions.",
            default => "Voltara demo response for: {$prompt}",
        };
    }

    protected function callOpenAi(string $prompt, string $key, ?string $system = null): string
    {
        $system ??= 'You are the helpful AI for Voltara Chargeworks, a US EV charger installer in Austin, TX. Be concise and practical.';

        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    ['role' => 'system', 'content' => $system],
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', '');
    }

    protected function callGemini(string $prompt, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [[
                    'parts' => [[
                        'text' => "You are Voltara Chargeworks AI. Answer helpfully about Level 2 EV charger installation.\n\nUser: {$prompt}",
                    ]],
                ]],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', '');
    }
}
