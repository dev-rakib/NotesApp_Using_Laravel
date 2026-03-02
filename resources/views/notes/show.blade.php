<x-layouts.app-layout>
    <section class="ui-page">
        <div class="app-container max-w-4xl sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <a href="{{ route('notes.index') }}" class="text-sm font-semibold text-slate-600 hover:text-blue-700">&larr; Back to Notes</a>
                    <h1 class="ui-title">{{ $note->title }}</h1>
                    <p class="mt-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Created {{ \Illuminate\Support\Carbon::createFromTimestamp((int) $note->created_at)->toDayDateTimeString() }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('notes.edit', $note) }}" class="ui-btn ui-btn-secondary">Edit</a>
                    <form method="POST" action="{{ route('notes.destroy', $note) }}" onsubmit="return confirm('Delete this note: {{ addslashes($note->title) }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="ui-btn ui-btn-danger">Delete</button>
                    </form>
                </div>
            </div>

            <article class="ui-panel p-7 text-[15px] leading-7 text-slate-700">
                {!! nl2br(e($note->description)) !!}
            </article>
        </div>
    </section>
</x-layouts.app-layout>
