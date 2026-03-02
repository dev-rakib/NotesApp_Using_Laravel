<x-layouts.app-layout>
    <section class="ui-page">
        <div class="app-container max-w-3xl sm:px-6 lg:px-8">
            <header class="mb-6">
                <p class="ui-eyebrow">Edit</p>
                <h1 class="ui-title">Refine Note</h1>
                <p class="ui-subtitle">Update details and keep your notes accurate.</p>
            </header>

            <section class="ui-panel p-6">
                <form method="POST" action="{{ route('notes.update', $note) }}">
                    @method('PUT')
                    @include('notes._form', ['submitLabel' => 'Save Changes'])
                </form>
            </section>
        </div>
    </section>
</x-layouts.app-layout>
