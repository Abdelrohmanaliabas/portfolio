<x-admin.layouts.app>
    <div class="flex items-center justify-between gap-4">
        <h1 class="text-2xl font-semibold">Edit: {{ $project->name }}</h1>
        <a class="glass-button" href="{{ route('admin.projects.index') }}">Back</a>
    </div>

    <div class="mt-6">
        @include('admin.projects.form', [
            'action' => route('admin.projects.update', $project),
            'method' => 'put',
            'project' => $project,
        ])
    </div>
</x-admin.layouts.app>
