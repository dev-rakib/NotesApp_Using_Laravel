<x-layouts.app-layout>
    <section class="ui-page">
        <div class="app-container max-w-3xl sm:px-6 lg:px-8">
            <header class="mb-6">
                <p class="ui-eyebrow">Create</p>
                <h1 class="ui-title">Compose New Note</h1>
                <p class="ui-subtitle">Capture information in a clean, structured format.</p>
            </header>

            <section class="ui-panel p-6">
                <form method="POST" action="{{ route('notes.store') }}">
                    @include('notes._form', ['submitLabel' => 'Save Note'])
                </form>
            </section>
        </div>
    </section>
</x-layouts.app-layout>
