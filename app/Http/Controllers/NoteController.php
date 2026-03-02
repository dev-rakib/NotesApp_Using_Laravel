<?php

namespace App\Http\Controllers;

use App\Http\Requests\NoteRequest;
use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $time = (string) $request->query('time', 'all');
        $sort = (string) $request->query('sort', 'newest');

        $allowedTimes = ['all', 'today', 'week', 'month'];
        $allowedSorts = ['newest', 'oldest', 'az', 'za'];

        if (!in_array($time, $allowedTimes, true)) {
            $time = 'all';
        }

        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'newest';
        }

        $query = Note::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($searchQuery) use ($search) {
                    $searchQuery
                        ->where('title', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            })
            ->when($time === 'today', fn ($query) => $query->where('created_at', '>=', now()->startOfDay()->timestamp))
            ->when($time === 'week', fn ($query) => $query->where('created_at', '>=', now()->subDays(7)->timestamp))
            ->when($time === 'month', fn ($query) => $query->where('created_at', '>=', now()->subDays(30)->timestamp));

        match ($sort) {
            'oldest' => $query->orderBy('created_at'),
            'az' => $query->orderBy('title'),
            'za' => $query->orderByDesc('title'),
            default => $query->orderByDesc('created_at'),
        };

        $totalMatching = (clone $query)->count();

        $notes = $query
            ->paginate(10)
            ->withQueryString();

        return view('notes.index', [
            'notes' => $notes,
            'search' => $search,
            'time' => $time,
            'sort' => $sort,
            'totalMatching' => $totalMatching,
        ]);
    }

    public function create()
    {
        return view('notes.create');
    }

    public function store(NoteRequest $request)
    {
        $note = Note::create([
            ...$request->validated(),
            'created_at' => now()->timestamp,
        ]);

        return redirect()
            ->route('notes.show', $note)
            ->with('status', 'Note created successfully.');
    }

    public function show(Note $note)
    {
        return view('notes.show', compact('note'));
    }

    public function edit(Note $note)
    {
        return view('notes.edit', compact('note'));
    }

    public function update(NoteRequest $request, Note $note)
    {
        $note->update($request->validated());

        return redirect()
            ->route('notes.show', $note)
            ->with('status', 'Note updated successfully.');
    }

    public function destroy(Note $note)
    {
        $note->delete();

        return redirect()
            ->route('notes.index')
            ->with('status', 'Note deleted successfully.');
    }
}
