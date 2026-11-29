<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmissionRequest;
use App\Models\Event;
use App\Models\Submission;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    public function index()
    {
        $query = Submission::with('event', 'user');
        if (!Auth::user()->isAdmin()) {
            $query->where('user_id', Auth::id());
        }
        $submissions = $query->latest()->paginate(10);
        return view('submissions.index', compact('submissions'));
    }

    public function create()
    {
        $events = Event::orderBy('title')->get();
        return view('submissions.form', ['submission' => new Submission, 'events' => $events]);
    }

    public function store(SubmissionRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $data['file'] = $request->file('file')->store('works', 'public');
        Submission::create($data);
        return redirect()->route('submissions.index')->with('success', 'Trabalho enviado com sucesso!');
    }

    public function edit(Submission $submission)
    {
        Gate::authorize('update', $submission);
        $events = Event::withTrashed()->whereNull('deleted_at')->orWhere('id', $submission->event_id)->orderBy('title')->get();
        return view('submissions.form', compact('submission', 'events'));
    }

    public function update(SubmissionRequest $request, Submission $submission)
    {
        Gate::authorize('update', $submission);
        $data = $request->validated();
        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($submission->file);
            $data['file'] = $request->file('file')->store('works', 'public');
        }
        $submission->update($data);
        return redirect()->route('submissions.index')->with('success', 'Trabalho atualizado com sucesso!');
    }

    public function destroy(Submission $submission)
    {
        Gate::authorize('delete', $submission);
        $submission->delete();
        return redirect()->route('submissions.index')->with('success', 'Trabalho enviado para a lixeira.');
    }

    public function trash()
    {
        $query = Submission::onlyTrashed()->with('event', 'user');
        if (!Auth::user()->isAdmin()) {
            $query->where('user_id', Auth::id());
        }
        $submissions = $query->get();
        return view('submissions.trash', compact('submissions'));
    }

    public function restore($id)
    {
        $submission = Submission::onlyTrashed()->findOrFail($id);
        Gate::authorize('restore', $submission);
        $submission->restore();
        return redirect()->route('submissions.trash')->with('success', 'Trabalho restaurado!');
    }

    public function pdf(Submission $submission)
    {
        Gate::authorize('view', $submission);
        $submission->load('event', 'user');
        return Pdf::loadView('submissions.pdf', compact('submission'))
            ->download('comprovante-' . $submission->id . '.pdf');
    }

    public function forceDelete($id)
    {
        $submission = Submission::onlyTrashed()->findOrFail($id);
        Gate::authorize('delete', $submission);
        Storage::disk('public')->delete($submission->file);
        $submission->forceDelete();
        return redirect()->route('submissions.trash')->with('success', 'Trabalho excluído permanentemente.');
    }
}
