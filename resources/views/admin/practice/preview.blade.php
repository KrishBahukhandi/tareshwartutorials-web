@vite('resources/js/app.js')
<div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-violet-100 px-5 py-4 text-sm text-violet-950">
    <p><strong>Student preview</strong> · Private draft. Scores aren’t saved.</p>
    <a href="{{ route('practice-admin.assignments.show', $preview->id, false) }}" class="font-semibold hover:underline">← Back to draft</a>
</div>
