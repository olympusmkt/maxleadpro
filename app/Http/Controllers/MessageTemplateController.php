<?php

namespace App\Http\Controllers;

use App\Models\MessageTemplate;
use Illuminate\Http\Request;

class MessageTemplateController extends Controller
{
    public function index()
    {
        $templates = MessageTemplate::orderBy('scenario', 'asc')->orderBy('usage_count', 'asc')->get();
        return view('admin.message-templates', compact('templates'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'scenario' => 'required|string',
            'content' => 'required|string',
        ]);

        MessageTemplate::create([
            'scenario' => $request->scenario,
            'content' => $request->content,
            'is_active' => true,
        ]);

        return redirect()->route('admin.messages')->with('success', 'Mensagem criada com sucesso.');
    }

    public function update(Request $request, MessageTemplate $template)
    {
        $request->validate([
            'scenario' => 'required|string',
            'content' => 'required|string',
            'is_active' => 'boolean',
        ]);

        $template->update([
            'scenario' => $request->scenario,
            'content' => $request->content,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.messages')->with('success', 'Mensagem atualizada com sucesso.');
    }

    public function destroy(MessageTemplate $template)
    {
        $template->delete();
        return redirect()->route('admin.messages')->with('success', 'Mensagem removida com sucesso.');
    }
}
