<x-admin.layouts.app>
    <div class="flex items-center justify-between gap-4">
        <h1 class="text-2xl font-semibold">Projects</h1>
        <a class="primary-button" href="{{ route('admin.projects.create') }}">+ New Project</a>
    </div>

    <div class="mt-6 overflow-hidden rounded-3xl border border-stone-200/70 bg-white dark:border-white/10 dark:bg-white/5">
        <table class="w-full text-sm">
            <thead class="bg-stone-100 text-stone-700 dark:bg-white/5 dark:text-stone-200">
                <tr>
                    <th class="px-4 py-3 text-right font-semibold">Name</th>
                    <th class="px-4 py-3 text-right font-semibold">Published</th>
                    <th class="px-4 py-3 text-right font-semibold">Order</th>
                    <th class="px-4 py-3 text-right font-semibold">Links</th>
                    <th class="px-4 py-3 text-right font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200/70 dark:divide-white/10">
                @forelse ($projects as $project)
                    <tr class="align-top">
                        <td class="px-4 py-3">
                            <div class="font-semibold">{{ $project->name }}</div>
                            <div class="mt-1 text-xs text-stone-500 dark:text-stone-300">{{ $project->slug }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="badge">{{ $project->is_published ? 'Yes' : 'No' }}</span>
                        </td>
                        <td class="px-4 py-3">{{ $project->sort_order }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-2">
                                @if ($project->demo_url)
                                    <a class="link-button" href="{{ $project->demo_url }}" target="_blank" rel="noreferrer">Live</a>
                                @endif
                                @if ($project->github_url)
                                    <a class="link-button" href="{{ $project->github_url }}" target="_blank" rel="noreferrer">GitHub</a>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a class="glass-button" href="{{ route('admin.projects.edit', $project) }}">Edit</a>
                                <form method="post" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('delete')
                                    <button class="glass-button" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-4 py-6 text-stone-600 dark:text-stone-300" colspan="5">No projects.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin.layouts.app>
