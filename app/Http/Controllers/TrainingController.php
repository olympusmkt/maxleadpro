<?php

namespace App\Http\Controllers;

use App\Models\TrainingLog;
use App\Models\TrainingProgress;
use App\Models\TrainingQuestion;
use App\Models\User;
use App\Services\TrainingCurriculumService;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    protected TrainingCurriculumService $curriculum;

    public function __construct(TrainingCurriculumService $curriculum)
    {
        $this->curriculum = $curriculum;
    }

    /**
     * Main immersive gamified Training Platform view.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $modules = $this->curriculum->getModules();
        $allSteps = $this->curriculum->getAllSteps();
        $visualGuide = $this->curriculum->getVisualGuide();

        $progressRows = TrainingProgress::where('user_id', $user->id)->get();
        $progressMap = $progressRows->keyBy('step_slug');
        $stats = $this->curriculum->computeUserStats($progressRows);

        // Team Leaderboard (scoped to current tenant users)
        $tenantId = $user->current_tenant_id;
        $teamUsers = User::whereHas('tenants', fn ($q) => $q->where('tenant_id', $tenantId))->get();
        $allTeamProgress = TrainingProgress::whereIn('user_id', $teamUsers->pluck('id'))->get()->groupBy('user_id');

        $leaderboard = $teamUsers->map(function (User $u) use ($allTeamProgress) {
            $rows = $allTeamProgress->get($u->id, collect());
            $uStats = $this->curriculum->computeUserStats($rows);
            return [
                'user_id' => $u->id,
                'name' => $u->name,
                'xp' => $uStats['total_xp'],
                'completion_pct' => $uStats['completion_pct'],
                'assertiveness_pct' => $uStats['assertiveness_pct'],
                'flow_efficiency_pct' => $uStats['flow_efficiency_pct'],
                'backtracks' => $uStats['total_backtracks'],
                'rank' => $uStats['rank'],
            ];
        })->sortByDesc('xp')->values();

        // Recent Logs (admins see entire team; operators see own logs)
        $logsQuery = TrainingLog::with('user')->orderByDesc('created_at');
        if (!$user->isAdmin()) {
            $logsQuery->where('user_id', $user->id);
        }
        $logs = $logsQuery->limit(60)->get();

        // Questions (admins see all; operators see own + answered)
        $questionsQuery = TrainingQuestion::with(['user', 'answerer'])->orderByRaw("CASE WHEN status = 'aberta' THEN 0 ELSE 1 END")->orderByDesc('created_at');
        if (!$user->isAdmin()) {
            $questionsQuery->where('user_id', $user->id);
        }
        $questions = $questionsQuery->get();

        // Difficulties summary for leadership (operators see only own flags)
        $difficultiesQuery = TrainingProgress::with('user')
            ->where('difficulty_flagged', true)
            ->orderByDesc('updated_at');
        if (! $user->isAdmin()) {
            $difficultiesQuery->where('user_id', $user->id);
        }
        $difficulties = $difficultiesQuery->get();

        // Determine recommended next step for guided resume
        $nextStepSlug = $allSteps[0]['slug'] ?? null;
        foreach ($allSteps as $s) {
            if (($progressMap[$s['slug']]->status ?? 'not_started') !== 'completed') {
                $nextStepSlug = $s['slug'];
                break;
            }
        }

        return view('admin.training', compact(
            'modules',
            'allSteps',
            'visualGuide',
            'progressMap',
            'stats',
            'leaderboard',
            'logs',
            'questions',
            'difficulties',
            'nextStepSlug'
        ));
    }

    /**
     * Unified AJAX endpoint for step events: start, backtrack, quiz, complete, difficulty.
     */
    public function recordEvent(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:start,backtrack,quiz,complete,difficulty',
            'step_slug' => 'required|string|max:64',
            'selected_option' => 'nullable|integer|min:0|max:10',
            'note' => 'nullable|string|max:1000',
            'time_spent' => 'nullable|integer|min:0|max:36000',
        ]);

        $step = $this->curriculum->findStep($validated['step_slug']);
        if (!$step) {
            return response()->json(['status' => 'error', 'message' => 'Etapa não encontrada.'], 404);
        }

        $user = auth()->user();
        $progress = TrainingProgress::firstOrCreate(
            ['user_id' => $user->id, 'step_slug' => $step['slug']],
            [
                'module_slug' => $step['module_slug'],
                'status' => 'in_progress',
                'xp_earned' => 0,
                'assertiveness_score' => 0,
                'attempts' => 0,
                'backtracks_count' => 0,
            ]
        );

        $action = $validated['action'];
        $xpDelta = 0;
        $payload = ['status' => 'success', 'action' => $action];

        if ($action === 'start') {
            if ($progress->status === 'not_started') {
                $progress->status = 'in_progress';
                $progress->save();
            }
            TrainingLog::create([
                'user_id' => $user->id,
                'module_slug' => $step['module_slug'],
                'step_slug' => $step['slug'],
                'event_type' => 'step_started',
                'xp_delta' => 0,
                'description' => "Iniciou/abriu o passo '{$step['title']}'.",
            ]);
        } elseif ($action === 'backtrack') {
            $progress->increment('backtracks_count');
            TrainingLog::create([
                'user_id' => $user->id,
                'module_slug' => $step['module_slug'],
                'step_slug' => $step['slug'],
                'event_type' => 'step_backtrack',
                'xp_delta' => 0,
                'description' => "Clicou em 'Voltar' na etapa '{$step['title']}' (total de retornos nesta etapa: {$progress->backtracks_count}).",
                'metadata' => ['backtracks_count' => $progress->backtracks_count],
            ]);
            $payload['backtracks_count'] = $progress->backtracks_count;
        } elseif ($action === 'quiz') {
            $selected = (int) ($validated['selected_option'] ?? -1);
            $correctIdx = (int) ($step['quiz']['correct'] ?? -1);
            $isCorrect = ($selected === $correctIdx);

            $progress->attempts = ($progress->attempts ?? 0) + 1;
            $progress->quiz_correct = $isCorrect;
            if ($isCorrect) {
                $score = $progress->attempts === 1 ? 100 : ($progress->attempts === 2 ? 75 : 50);
                $progress->assertiveness_score = max((int) $progress->assertiveness_score, $score);
            }
            $progress->save();

            TrainingLog::create([
                'user_id' => $user->id,
                'module_slug' => $step['module_slug'],
                'step_slug' => $step['slug'],
                'event_type' => $isCorrect ? 'quiz_correct' : 'quiz_wrong',
                'xp_delta' => 0,
                'description' => $isCorrect
                    ? "Acertou o desafio de validação em '{$step['title']}' (tentativa #{$progress->attempts})."
                    : "Errou o desafio de validação em '{$step['title']}' (tentativa #{$progress->attempts}).",
                'metadata' => ['selected' => $selected, 'attempts' => $progress->attempts],
            ]);

            $payload['correct'] = $isCorrect;
            $payload['correct_index'] = $correctIdx;
            $payload['explanation'] = $step['quiz']['explanation'] ?? '';
            $payload['attempts'] = $progress->attempts;
            $payload['assertiveness_score'] = $progress->assertiveness_score;
        } elseif ($action === 'complete') {
            $baseXp = (int) ($step['xp_base'] ?? 100);
            $assertBonus = $progress->quiz_correct
                ? ($progress->attempts <= 1 ? 50 : 25)
                : 0;
            $zeroBacktrackBonus = ($progress->backtracks_count === 0) ? 35 : 0;

            $targetXp = $baseXp + $assertBonus + $zeroBacktrackBonus;
            $oldXp = (int) $progress->xp_earned;
            $xpDelta = max(0, $targetXp - $oldXp);

            $progress->status = 'completed';
            $progress->xp_earned = max($oldXp, $targetXp);
            $progress->time_spent_seconds += (int) ($validated['time_spent'] ?? 0);
            if (!$progress->completed_at) {
                $progress->completed_at = now();
            }
            $progress->save();

            $bonusLabel = [];
            if ($assertBonus > 0) $bonusLabel[] = "+{$assertBonus} XP Assertividade";
            if ($zeroBacktrackBonus > 0) $bonusLabel[] = "+{$zeroBacktrackBonus} XP Fluxo Perfeito (0 voltas)";

            TrainingLog::create([
                'user_id' => $user->id,
                'module_slug' => $step['module_slug'],
                'step_slug' => $step['slug'],
                'event_type' => 'step_completed',
                'xp_delta' => $xpDelta,
                'description' => "Concluiu '{$step['title']}' (+{$xpDelta} XP" . (!empty($bonusLabel) ? ' · ' . implode(', ', $bonusLabel) : '') . ').',
                'metadata' => [
                    'base_xp' => $baseXp,
                    'assertiveness_bonus' => $assertBonus,
                    'zero_backtrack_bonus' => $zeroBacktrackBonus,
                    'backtracks_count' => $progress->backtracks_count,
                ],
            ]);

            $payload['xp_delta'] = $xpDelta;
            $payload['zero_backtrack_bonus'] = $zeroBacktrackBonus;
            $payload['assertiveness_bonus'] = $assertBonus;
        } elseif ($action === 'difficulty') {
            $note = trim((string) ($validated['note'] ?? 'Sinalizou dificuldade nesta etapa.'));
            $progress->difficulty_flagged = true;
            $progress->difficulty_note = $note;
            $progress->save();

            TrainingLog::create([
                'user_id' => $user->id,
                'module_slug' => $step['module_slug'],
                'step_slug' => $step['slug'],
                'event_type' => 'difficulty_reported',
                'xp_delta' => 0,
                'description' => "Sinalizou dificuldade em '{$step['title']}': {$note}",
                'metadata' => ['note' => $note],
            ]);

            $payload['message'] = 'Dificuldade registrada no log para acompanhamento da liderança!';
        }

        $freshRows = TrainingProgress::where('user_id', $user->id)->get();
        $payload['progress'] = $progress->fresh();
        $payload['stats'] = $this->curriculum->computeUserStats($freshRows);

        return response()->json($payload);
    }

    /**
     * Store a new question submitted from the floating "Nova dúvida" button.
     */
    public function storeQuestion(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string|min:5|max:2000',
            'category' => 'required|in:plataforma,marketing,scripts_objecoes,fechamento,outro',
            'priority' => 'required|in:baixa,media,alta',
            'module_slug' => 'nullable|string|max:64',
            'step_slug' => 'nullable|string|max:64',
            'screen_context' => 'nullable|string|max:120',
        ]);

        $user = auth()->user();

        $question = TrainingQuestion::create([
            'user_id' => $user->id,
            'module_slug' => $validated['module_slug'] ?? null,
            'step_slug' => $validated['step_slug'] ?? null,
            'screen_context' => $validated['screen_context'] ?? 'Treinamento Insano',
            'category' => $validated['category'],
            'priority' => $validated['priority'],
            'question' => trim($validated['question']),
            'status' => 'aberta',
        ]);

        TrainingLog::create([
            'user_id' => $user->id,
            'module_slug' => $question->module_slug,
            'step_slug' => $question->step_slug,
            'event_type' => 'question_created',
            'xp_delta' => 0,
            'description' => "Registrou nova dúvida ({$question->category}): " . mb_substr($question->question, 0, 120),
            'metadata' => ['question_id' => $question->id, 'priority' => $question->priority],
        ]);

        if ($request->expectsJson()) {
            $question->load('user');
            return response()->json([
                'status' => 'success',
                'message' => 'Dúvida registrada com sucesso! Nossa liderança já foi notificada no painel.',
                'question' => $question,
            ]);
        }

        return redirect()->back()->with('success', 'Dúvida registrada com sucesso!');
    }

    /**
     * Answer an open training question (admin/manager action).
     */
    public function answerQuestion(Request $request, TrainingQuestion $question)
    {
        abort_unless($request->user()?->isAdmin(), 403, 'Somente administradores podem responder dúvidas.');

        $validated = $request->validate([
            'answer' => 'required|string|min:3|max:3000',
        ]);

        $question->update([
            'answer' => trim($validated['answer']),
            'status' => 'respondida',
            'answered_by' => auth()->id(),
            'answered_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Resposta salva e marcada como resolvida!');
    }
}
