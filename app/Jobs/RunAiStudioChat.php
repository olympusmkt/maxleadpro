<?php

namespace App\Jobs;

use App\Models\AiConversation;
use App\Models\AiRun;
use App\Models\User;
use App\Services\Ai\AiRunLogger;
use App\Services\Ai\AiStudioService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class RunAiStudioChat implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 320;

    public function __construct(
        public int $runId,
        public string $prompt,
        public array $filePaths = [],
        public array $skillIds = [],
        public ?string $modelKey = null,
        public ?string $videoKey = null,
    ) {}

    public function handle(AiStudioService $studio, AiRunLogger $runs): void
    {
        $run = AiRun::withoutGlobalScopes()->find($this->runId);
        if (! $run) {
            return;
        }

        $previousUser = auth()->user();
        $user = $run->user_id ? User::find($run->user_id) : null;
        if ($user) {
            if ($run->tenant_id) {
                $user->current_tenant_id = $run->tenant_id;
            }
            auth()->setUser($user);
        }

        try {
            $runs->markRunning($run);
            $runs->step($run, 'queue', 'Worker iniciou a execução', 'Job retirado da fila e iniciado pelo worker.', 'done');

            $conversation = AiConversation::with('page.lead')->find($run->conversation_id);
            if (! $conversation) {
                throw new \RuntimeException('Conversa do AI Studio não encontrada para este run.');
            }

            $studio->chat(
                $conversation,
                $this->prompt,
                $this->filePaths,
                $this->skillIds,
                $this->modelKey,
                $this->videoKey,
                $run
            );
        } catch (Throwable $e) {
            $runs->fail($run, $e);
            throw $e;
        } finally {
            // Em execução síncrona (sync) preserva o usuário autenticado da
            // requisição; no worker limpa o guard para não vazar contexto.
            if ($previousUser) {
                auth()->setUser($previousUser);
            } else {
                auth()->forgetGuards();
            }
        }
    }

    public function failed(Throwable $exception): void
    {
        $run = AiRun::withoutGlobalScopes()->find($this->runId);
        if ($run && $run->status !== 'failed') {
            app(AiRunLogger::class)->fail($run, $exception);
        }
    }
}
