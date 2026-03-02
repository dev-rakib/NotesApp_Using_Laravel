<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'totalNotes' => 0,
            'notesThisWeek' => 0,
            'recentNotes' => collect(),
        ];

        try {
            $notes = Note::query();

            $data['totalNotes'] = (clone $notes)->count();
            $data['notesThisWeek'] = (clone $notes)
                ->where('created_at', '>=', now()->subDays(7)->timestamp)
                ->count();

            $data['recentNotes'] = (clone $notes)
                ->select(['id', 'title', 'description', 'created_at'])
                ->orderByDesc('created_at')
                ->limit(5)
                ->get()
                ->map(function (object $note) {
                    $timestamp = is_numeric($note->created_at)
                        ? (int) $note->created_at
                        : strtotime((string) $note->created_at);

                    $createdAt = $timestamp ? Carbon::createFromTimestamp($timestamp) : null;

                    return [
                        'id' => $note->id,
                        'title' => $note->title,
                        'preview' => Str::limit(strip_tags((string) $note->description), 110),
                        'created_at_human' => $createdAt?->diffForHumans() ?? 'Unknown',
                        'created_at_date' => $createdAt?->toDateString() ?? '',
                    ];
                });
        } catch (QueryException) {
            // Keep defaults when the notes table is not migrated yet.
        }

        return view('homepage', $data);
    }
}
