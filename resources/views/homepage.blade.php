<x-layouts.app-layout>
    <section class="ui-page">
        <div class="app-container flex flex-col gap-6 sm:px-6 lg:px-8">
            <header class="ui-panel p-7">
                <div class="grid gap-6 lg:grid-cols-[1.35fr_0.65fr] lg:items-end">
                    <div>
                        <p class="ui-eyebrow">Workspace</p>
                        <h1 class="ui-title">Executive Dashboard</h1>
                        <p class="ui-subtitle">Monitor your notebook, review recent writing, and access your note library in seconds.</p>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ route('notes.create') }}" class="ui-btn ui-btn-primary">Create Note</a>
                            <a href="{{ route('notes.index') }}" class="ui-btn ui-btn-secondary">Open Notes</a>
                        </div>
                    </div>

                    <div class="ui-panel-soft p-5">
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Snapshot</p>
                        <p class="mt-3 text-sm text-slate-600">Total notes: <span class="font-bold text-slate-900">{{ $totalNotes }}</span></p>
                        <p class="mt-1 text-sm text-slate-600">Created in last 7 days: <span class="font-bold text-slate-900">{{ $notesThisWeek }}</span></p>
                    </div>
                </div>
            </header>

            <section class="grid gap-4 sm:grid-cols-2">
                <article class="ui-panel p-5">
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Total Notes</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $totalNotes }}</p>
                    <p class="mt-1 text-sm text-slate-500">All saved entries</p>
                </article>
                <article class="ui-panel p-5">
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Recent Activity</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $notesThisWeek }}</p>
                    <p class="mt-1 text-sm text-slate-500">New notes this week</p>
                </article>
            </section>

            <section class="ui-panel p-6">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-xl font-bold text-slate-900">Recent Notes</h2>
                    <a href="{{ route('notes.index') }}" class="text-xs font-semibold uppercase tracking-wide text-blue-700 hover:underline">View all</a>
                </div>

                @if ($recentNotes->isEmpty())
                    <div class="mt-5 rounded-xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                        <p class="font-semibold text-slate-700">No notes available</p>
                        <p class="mt-1 text-sm text-slate-500">Create your first note to start building your workspace.</p>
                        <a href="{{ route('notes.create') }}" class="ui-btn ui-btn-primary mt-4">Create First Note</a>
                    </div>
                @else
                    <ul class="mt-5 space-y-3">
                        @foreach ($recentNotes as $note)
                            <li class="ui-panel-soft p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <h3 class="font-semibold text-slate-900">
                                        <a href="{{ route('notes.show', $note['id']) }}" class="hover:text-blue-700 hover:underline">{{ $note['title'] }}</a>
                                    </h3>
                                    <time class="text-xs font-semibold text-slate-500" datetime="{{ $note['created_at_date'] }}">{{ $note['created_at_human'] }}</time>
                                </div>
                                <p class="mt-2 text-sm text-slate-600">{{ $note['preview'] }}</p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </section>
</x-layouts.app-layout>
