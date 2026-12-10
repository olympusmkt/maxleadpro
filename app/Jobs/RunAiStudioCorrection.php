<?php

namespace App\Jobs;

use App\Models\AiEditProposal;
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

class RunAiStudioCorrection implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 320;

    public function __construct(public int $runId, public int $proposalId) {}

    public function handle(AiStudioService $studio, AiRunLogger $runs): void
    {
        $run = AiRun::withoutGlobalScopes()->find($this->runId);
        $proposal = AiEditProposal::withoutGlobalScopes()->find($this->proposalId);

        if (! $run || ! $proposal) {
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
            $runs->step($run, 'queue', 'Worker iniciou a correção', 'Proposta #'.$proposal->id.' retirada da fila.', 'done');
            $studio->correctFileProposal($proposal, $run);
        } catch (Throwable $e) {
            $runs->fail($run, $e);
            throw $e;
        } finally {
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
