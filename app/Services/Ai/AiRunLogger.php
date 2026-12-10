<?php

namespace App\Services\Ai;

use App\Models\AiMediaJob;
use App\Models\AiRun;
use App\Models\AiRunStep;
use Illuminate\Support\Collection;
use Throwable;

/**
 * Registra a execução do agente em etapas auditáveis, com tokens e custo
 * estimado. É a fonte do painel "Logs & Custos" do AI Studio.
 */
class AiRunLogger
{
    public function start(array $attributes): AiRun
    {
        $user = auth()->user();

        return AiRun::create([
            'tenant_id' => $attributes['tenant_id'] ?? $user?->current_tenant_id,
            'user_id' => $attributes['user_id'] ?? $user?->id,
            'conversation_id' => $attributes['conversation_id'] ?? null,
            'generated_page_id' => $attributes['generated_page_id'] ?? null,
            'kind' => $attributes['kind'] ?? 'chat',
            'mode' => $attributes['mode'] ?? 'page',
            'status' => $attributes['status'] ?? 'queued',
            'prompt' => (string) ($attributes['prompt'] ?? ''),
            'meta' => $attributes['meta'] ?? null,
            'started_at' => $attributes['started_at'] ?? now(),
        ]);
    }

    public function markRunning(AiRun $run): AiRun
    {
        $run->update([
            'status' => 'running',
            'started_at' => $run->started_at ?: now(),
        ]);

        return $run;
    }

    public function step(
        ?AiRun $run,
        string $phase,
        string $title,
        ?string $detail = null,
        string $status = 'done',
        array $meta = [],
        ?int $durationMs = null
    ): ?AiRunStep {
        if (! $run) {
            return null;
        }

        $sequence = (int) ($run->steps()->max('sequence') ?? 0) + 1;

        return AiRunStep::create([
            'run_id' => $run->id,
            'sequence' => $sequence,
            'phase' => $phase,
            'title' => $title,
            'detail' => $detail,
            'status' => $status,
            'duration_ms' => max(0, (int) ($durationMs ?? 0)),
            'meta' => $meta ?: null,
            'created_at' => now(),
        ]);
    }

    /**
     * Acumula uso de tokens de uma chamada de IA e registra a etapa.
     *
     * @param  array{input:int,output:int,total:int,raw:array}  $usage
     * @return array{input:int,output:int,total:int,usd:float,brl:float}
     */
    public function addAiUsage(
        AiRun $run,
        array $usage,
        ?string $provider = null,
        ?string $model = null,
        ?string $label = null,
        ?int $durationMs = null
    ): array {
        $input = max(0, (int) ($usage['input'] ?? 0));
        $output = max(0, (int) ($usage['output'] ?? 0));
        $total = max($input + $output, (int) ($usage['total'] ?? 0));
        $cost = $this->estimateCost($input, $output, $model ?: $run->model);

        $run->tokens_in = (int) $run->tokens_in + $input;
        $run->tokens_out = (int) $run->tokens_out + $output;
        $run->tokens_total = (int) $run->tokens_total + $total;
        $run->cost_usd = round((float) $run->cost_usd + $cost['usd'], 8);
        $run->cost_brl = round((float) $run->cost_brl + $cost['brl'], 8);
        $run->provider = $provider ?: $run->provider;
        $run->model = $model ?: $run->model;
        $run->save();

        if ($label !== null) {
            $this->step(
                $run,
                'ai',
                $label,
                "{$input} tokens de entrada · {$output} de saída · ~R$ ".number_format($cost['brl'], 4, ',', '.').' (US$ '.number_format($cost['usd'], 5, '.', '').')',
                'done',
                [
                    'tokens_in' => $input,
                    'tokens_out' => $output,
                    'cost_usd' => $cost['usd'],
                    'cost_brl' => $cost['brl'],
                    'provider' => $provider,
                    'model' => $model,
                ],
                $durationMs
            );
        }

        return $cost;
    }

    /**
     * @return array{input:int,output:int,total:int,usd:float,brl:float}
     */
    public function estimateCost(int $inputTokens, int $outputTokens, ?string $model = null): array
    {
        $pricing = (array) config('services.ai.pricing', []);
        $inputPrice = (float) ($pricing['input_usd_per_million'] ?? 0.27);
        $outputPrice = (float) ($pricing['output_usd_per_million'] ?? 1.10);
        $usdBrl = (float) ($pricing['usd_brl'] ?? config('services.ai_media.usd_brl', 5.40));

        $usd = (($inputTokens / 1_000_000) * $inputPrice) + (($outputTokens / 1_000_000) * $outputPrice);

        return [
            'input' => $inputTokens,
            'output' => $outputTokens,
            'total' => $inputTokens + $outputTokens,
            'usd' => round($usd, 8),
            'brl' => round($usd * $usdBrl, 8),
        ];
    }

    public function complete(AiRun $run, array $result, ?string $reply = null): AiRun
    {
        $finishedAt = now();
        $duration = $run->started_at
            ? (int) round(max(0, $run->started_at->diffInMilliseconds($finishedAt)))
            : (int) ($run->duration_ms ?? 0);

        $run->update([
            'status' => 'completed',
            'reply' => $reply ?: ($result['reply'] ?? $run->reply),
            'result' => $result,
            'duration_ms' => $duration,
            'finished_at' => $finishedAt,
        ]);

        $proposalCount = is_array($result['proposals'] ?? null) ? count($result['proposals']) : 0;
        $this->step(
            $run,
            'done',
            'Execução concluída',
            "Resposta entregue · {$proposalCount} proposta(s) · ".$this->formatTokens($run).' · ~R$ '.number_format((float) $run->cost_brl, 4, ',', '.'),
            'done',
            [
                'proposals' => $proposalCount,
                'tokens_total' => $run->tokens_total,
                'cost_brl' => $run->cost_brl,
            ],
            null
        );

        return $run->fresh(['steps']);
    }

    public function fail(AiRun $run, Throwable|string $error): AiRun
    {
        $message = $error instanceof Throwable ? $error->getMessage() : (string) $error;
        $finishedAt = now();
        $duration = $run->started_at
            ? (int) round(max(0, $run->started_at->diffInMilliseconds($finishedAt)))
            : (int) ($run->duration_ms ?? 0);

        $run->update([
            'status' => 'failed',
            'error' => mb_substr($message, 0, 4000),
            'duration_ms' => $duration,
            'finished_at' => $finishedAt,
        ]);

        $this->step($run, 'error', 'Execução interrompida', mb_substr($message, 0, 2000), 'failed', [], null);

        return $run->fresh(['steps']);
    }

    public function serializeRun(AiRun $run, bool $withResult = true): array
    {
        $run->loadMissing(['steps', 'conversation', 'page']);

        return [
            'id' => $run->id,
            'kind' => $run->kind,
            'mode' => $run->mode,
            'status' => $run->status,
            'prompt' => $run->prompt,
            'reply' => $run->reply,
            'provider' => $run->provider,
            'model' => $run->model,
            'tokens_in' => (int) $run->tokens_in,
            'tokens_out' => (int) $run->tokens_out,
            'tokens_total' => (int) $run->tokens_total,
            'cost_usd' => (float) $run->cost_usd,
            'cost_brl' => (float) $run->cost_brl,
            'duration_ms' => (int) $run->duration_ms,
            'error' => $run->error,
            'meta' => $run->meta ?? [],
            'conversation_id' => $run->conversation_id,
            'conversation_title' => $run->conversation?->title,
            'page_id' => $run->generated_page_id,
            'page_name' => $run->page?->lead?->name,
            'started_at' => $run->started_at?->toIso8601String(),
            'finished_at' => $run->finished_at?->toIso8601String(),
            'created_at' => $run->created_at?->toIso8601String(),
            'steps' => $run->steps->map(fn (AiRunStep $step) => $this->serializeStep($step))->values(),
            'result' => $withResult ? $run->result : null,
        ];
    }

    public function serializeStep(AiRunStep $step): array
    {
        return [
            'id' => $step->id,
            'sequence' => (int) $step->sequence,
            'phase' => $step->phase,
            'title' => $step->title,
            'detail' => $step->detail,
            'status' => $step->status,
            'duration_ms' => (int) $step->duration_ms,
            'meta' => $step->meta ?? [],
            'created_at' => $step->created_at?->toIso8601String(),
        ];
    }

    public function recentRuns(int $limit = 40): Collection
    {
        return AiRun::with(['steps', 'conversation', 'page.lead', 'user'])
            ->orderByDesc('id')
            ->limit(max(1, min(200, $limit)))
            ->get();
    }

    public function stats(): array
    {
        $today = now()->startOfDay();
        $month = now()->startOfMonth();

        $todayRuns = AiRun::where('created_at', '>=', $today);
        $monthRuns = AiRun::where('created_at', '>=', $month);

        return [
            'runs_today' => (clone $todayRuns)->count(),
            'runs_month' => (clone $monthRuns)->count(),
            'tokens_today' => (int) (clone $todayRuns)->sum('tokens_total'),
            'tokens_month' => (int) (clone $monthRuns)->sum('tokens_total'),
            'cost_today_brl' => round((float) (clone $todayRuns)->sum('cost_brl'), 4),
            'cost_month_brl' => round((float) (clone $monthRuns)->sum('cost_brl'), 4),
            'failures_today' => (clone $todayRuns)->where('status', 'failed')->count(),
            'failures_month' => (clone $monthRuns)->where('status', 'failed')->count(),
            'avg_duration_ms' => (int) round((float) (clone $monthRuns)->avg('duration_ms') ?: 0),
            'queued' => AiRun::whereIn('status', ['queued', 'running'])->count(),
        ];
    }

    public function mediaStats(): array
    {
        $today = now()->startOfDay();
        $month = now()->startOfMonth();

        $todayJobs = AiMediaJob::where('created_at', '>=', $today);
        $monthJobs = AiMediaJob::where('created_at', '>=', $month);

        return [
            'today_jobs' => (clone $todayJobs)->count(),
            'month_jobs' => (clone $monthJobs)->count(),
            'today_estimated_brl' => round((float) (clone $todayJobs)->sum('estimated_cost'), 4),
            'month_estimated_brl' => round((float) (clone $monthJobs)->sum('estimated_cost'), 4),
            'today_cost_brl' => round((float) (clone $todayJobs)->sum('cost'), 4),
            'month_cost_brl' => round((float) (clone $monthJobs)->sum('cost'), 4),
            'failed_today' => (clone $todayJobs)->where('status', 'failed')->count(),
        ];
    }

    public function recentMediaJobs(int $limit = 30): Collection
    {
        return AiMediaJob::with(['page.lead'])
            ->orderByDesc('id')
            ->limit(max(1, min(100, $limit)))
            ->get();
    }

    public function serializeMediaJob(AiMediaJob $job): array
    {
        return [
            'id' => $job->id,
            'kind' => $job->kind,
            'status' => $job->status,
            'model' => $job->model,
            'label' => $job->label,
            'target_key' => $job->target_key,
            'estimated_cost' => (float) $job->estimated_cost,
            'cost' => (float) $job->cost,
            'page_id' => $job->generated_page_id,
            'page_name' => $job->page?->lead?->name,
            'error' => $job->error,
            'created_at' => $job->created_at?->toIso8601String(),
            'completed_at' => $job->completed_at?->toIso8601String(),
        ];
    }

    protected function formatTokens(AiRun $run): string
    {
        return number_format((int) $run->tokens_total, 0, ',', '.').' tokens';
    }
}
