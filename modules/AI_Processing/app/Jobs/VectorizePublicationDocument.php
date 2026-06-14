<?php

namespace Modules\AI_Processing\Jobs;

use App\Contracts\Settings\SettingRepositoryInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Laravel\Ai\Embeddings;

class VectorizePublicationDocument implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $publicationId,
        public string $attachmentPath,
        public ?string $mimeType = null,
    ) {}

    public function handle(SettingRepositoryInterface $settings): void
    {
        $config = $settings->getAiConfiguration();
        $provider = $config['ai_primary_provider'] ?? 'openai';

        $text = $this->extractTextPlaceholder();

        $chunks = $this->chunkText($text);

        foreach ($chunks as $index => $chunk) {
            try {
                Embeddings::for([$chunk])->generate();

                Log::info('AI chunk embedded', [
                    'publication_id' => $this->publicationId,
                    'chunk' => $index,
                    'provider' => $provider,
                ]);
            } catch (\Throwable $e) {
                Log::warning('AI embedding skipped (configure API keys in Settings)', [
                    'publication_id' => $this->publicationId,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    protected function extractTextPlaceholder(): string
    {
        return "Publication {$this->publicationId} document at {$this->attachmentPath}";
    }

    /** @return list<string> */
    protected function chunkText(string $text, int $size = 800): array
    {
        return str_split($text, $size) ?: [];
    }
}
