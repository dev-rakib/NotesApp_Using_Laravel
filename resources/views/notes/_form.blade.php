@csrf

@if ($errors->any())
    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
        Please review the highlighted fields.
    </div>
@endif

<div class="space-y-5">
    <div>
        <label for="title" class="mb-2 block text-sm font-semibold text-slate-700">Title</label>
        <input
            id="title"
            name="title"
            type="text"
            value="{{ old('title', $note->title ?? '') }}"
            class="ui-field @error('title') !border-red-400 !shadow-[0_0_0_4px_rgba(248,113,113,0.14)] @enderror"
            maxlength="150"
            aria-invalid="@error('title') true @else false @enderror"
            aria-describedby="title-help @error('title') title-error @enderror"
            required
        >
        <p id="title-help" class="mt-2 text-xs text-slate-500">Use a short, clear heading.</p>
        @error('title')
            <p id="title-error" class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">Description</label>
        <textarea
            id="description"
            name="description"
            rows="10"
            class="ui-field @error('description') !border-red-400 !shadow-[0_0_0_4px_rgba(248,113,113,0.14)] @enderror"
            aria-invalid="@error('description') true @else false @enderror"
            aria-describedby="description-help description-count @error('description') description-error @enderror"
            required
        >{{ old('description', $note->description ?? '') }}</textarea>
        <div class="mt-2 flex items-center justify-between gap-2 text-xs text-slate-500">
            <p id="description-help">Shortcut: <kbd class="ui-kbd">Ctrl</kbd> + <kbd class="ui-kbd">Enter</kbd> save.</p>
            <p id="description-count">0 characters</p>
        </div>
        @error('description')
            <p id="description-error" class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-6 flex items-center gap-2">
    <button type="submit" class="ui-btn ui-btn-primary">{{ $submitLabel ?? 'Save Note' }}</button>
    <a href="{{ route('notes.index') }}" class="ui-btn ui-btn-ghost">Cancel</a>
</div>

<script>
    (function () {
        const textarea = document.getElementById('description');
        const count = document.getElementById('description-count');

        if (!textarea || !count) {
            return;
        }

        const updateCount = () => {
            count.textContent = textarea.value.length + ' characters';
        };

        updateCount();
        textarea.addEventListener('input', updateCount);
        textarea.addEventListener('keydown', function (event) {
            if (event.ctrlKey && event.key === 'Enter') {
                event.preventDefault();
                textarea.closest('form')?.requestSubmit();
            }
        });
    })();
</script>
