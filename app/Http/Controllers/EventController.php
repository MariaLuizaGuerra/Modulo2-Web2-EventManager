<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Event;
use App\Models\Submission;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::withCount('submissions')->orderBy('date')->paginate(9);
        return view('events.index', compact('events'));
    }

    public function create()
    {
        Gate::authorize('create', Event::class);
        return view('events.form', ['event' => new Event]);
    }

    public function store(EventRequest $request)
    {
        Gate::authorize('create', Event::class);
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }
        Event::create($data);
        return redirect()->route('events.index')->with('success', 'Evento criado com sucesso!');
    }

    public function show(Event $event)
    {
        $event->load('submissions.user');
        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        Gate::authorize('update', $event);
        return view('events.form', compact('event'));
    }

    public function update(EventRequest $request, Event $event)
    {
        Gate::authorize('update', $event);
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            if ($event->cover) {
                Storage::disk('public')->delete($event->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }
        $event->update($data);
        return redirect()->route('events.index')->with('success', 'Evento atualizado com sucesso!');
    }

    public function destroy(Event $event)
    {
        Gate::authorize('delete', $event);
        $event->delete();
        return redirect()->route('events.index')->with('success', 'Evento enviado para a lixeira.');
    }

    public function trash()
    {
        Gate::authorize('restore', Event::class);
        $events = Event::onlyTrashed()->get();
        return view('events.trash', compact('events'));
    }

    public function restore($id)
    {
        Gate::authorize('restore', Event::class);
        Event::onlyTrashed()->findOrFail($id)->restore();
        return redirect()->route('events.trash')->with('success', 'Evento restaurado!');
    }

    public function forceDelete($id)
    {
        Gate::authorize('delete', Event::class);
        $event = Event::onlyTrashed()->findOrFail($id);
        if ($event->cover) {
            Storage::disk('public')->delete($event->cover);
        }
        foreach (Submission::withTrashed()->where('event_id', $id)->get() as $submission) {
            Storage::disk('public')->delete($submission->file);
        }
        $event->forceDelete();
        return redirect()->route('events.trash')->with('success', 'Evento excluído permanentemente.');
    }
}
