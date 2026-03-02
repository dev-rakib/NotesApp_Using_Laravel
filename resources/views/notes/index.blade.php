<x-layouts.app-layout>
    <section class="ui-page">
        <div class="app-container sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="ui-eyebrow">Library</p>
                    <h1 class="ui-title">Notes Directory</h1>
                    <p class="ui-subtitle">Filter, sort, and manage your notes with precision.</p>
                </div>
                <a href="{{ route('notes.create') }}" class="ui-btn ui-btn-primary">New Note</a>
            </div>

            <form method="GET" action="{{ route('notes.index') }}" class="ui-panel mb-6 p-4">
                <div class="grid gap-3 lg:grid-cols-[1.25fr_0.42fr_0.42fr_0.2fr_auto]">
                    <input id="note-search" type="search" name="q" value="{{ $search }}" placeholder="Search by title or note content" class="ui-field">
                    <select name="time" class="ui-field">
                        <option value="all" @selected($time === 'all')>Any time</option>
                        <option value="today" @selected($time === 'today')>Today</option>
                        <option value="week" @selected($time === 'week')>Last 7 days</option>
                        <option value="month" @selected($time === 'month')>Last 30 days</option>
                    </select>
                    <select name="sort" class="ui-field">
                        <option value="newest" @selected($sort === 'newest')>Newest first</option>
                        <option value="oldest" @selected($sort === 'oldest')>Oldest first</option>
                        <option value="az" @selected($sort === 'az')>Title A-Z</option>
                        <option value="za" @selected($sort === 'za')>Title Z-A</option>
                    </select>
                    <button type="submit" class="ui-btn ui-btn-primary">Apply</button>
                    @if ($search !== '' || $time !== 'all' || $sort !== 'newest')
                        <a href="{{ route('notes.index') }}" class="ui-btn ui-btn-secondary">Reset</a>
                    @endif
                </div>
                <p class="mt-3 text-xs font-semibold text-slate-500">Shortcut: <kbd class="ui-kbd">/</kbd> focus search.</p>
            </form>

            <p class="mb-4 text-sm font-semibold text-slate-600">{{ $totalMatching }} {{ \Illuminate\Support\Str::plural('result', $totalMatching) }}</p>

            @if ($notes->isEmpty())
                <div class="ui-panel p-8 text-center">
                    <p class="text-lg font-semibold text-slate-700">No results found</p>
                    <p class="mt-1 text-sm text-slate-500">Adjust search terms or create a new note.</p>
                    <a href="{{ route('notes.create') }}" class="ui-btn ui-btn-primary mt-4">Create Note</a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($notes as $note)
                        <article class="ui-panel p-5">
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                <h2 class="text-lg font-bold text-slate-900">
                                    <a href="{{ route('notes.show', $note) }}" class="hover:text-blue-700 hover:underline">{{ $note->title }}</a>
                                </h2>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ \Illuminate\Support\Carbon::createFromTimestamp((int) $note->created_at)->diffForHumans() }}</p>
                            </div>
                            <p class="mt-2 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit(strip_tags((string) $note->description), 180) }}</p>

                            <div class="mt-4 flex flex-wrap items-center gap-2">
                                <a href="{{ route('notes.show', $note) }}" class="ui-btn ui-btn-secondary !py-1.5 !text-xs">Open</a>
                                <a href="{{ route('notes.edit', $note) }}" class="ui-btn ui-btn-ghost !py-1.5 !text-xs">Edit</a>
                                <form method="POST" action="{{ route('notes.destroy', $note) }}" onsubmit="return confirm('Delete this note: {{ addslashes($note->title) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ui-btn ui-btn-ghost !py-1.5 !text-xs !text-red-600 hover:!bg-red-50">Delete</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8">{{ $notes->links() }}</div>
            @endif
        </div>
    </section>
</x-layouts.app-layout>

<script>
    window.addEventListener('keydown', function (event) {
        if (event.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) {
            event.preventDefault();
            document.getElementById('note-search')?.focus();
        }
    });
</script>
