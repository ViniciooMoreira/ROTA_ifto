<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventNotice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EventNoticeController extends Controller
{
    public function store(Request $request, Event $event): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:1000'],
            'level' => ['required', 'in:info,alerta'],
        ], [], [
            'title' => 'o título do aviso',
            'message' => 'a mensagem',
            'level' => 'o tipo',
        ]);

        $event->notices()->create($data);

        return redirect()
            ->route('events.guide', $event)
            ->with('status', 'Aviso publicado no mural.');
    }

    public function destroy(EventNotice $notice): RedirectResponse
    {
        $eventId = $notice->event_id;
        $notice->delete();

        return redirect()
            ->route('events.guide', $eventId)
            ->with('status', 'Aviso removido.');
    }
}
