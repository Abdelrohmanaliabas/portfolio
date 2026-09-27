<form method="post" action="{{ $action }}" enctype="multipart/form-data" class="glass rounded-3xl p-8">
    @csrf
    @if ($method !== 'post')
        @method($method)
    @endif

    <div class="grid gap-4 lg:grid-cols-2">
        <div>
            <label class="label" for="name">Project Name</label>
            <input id="name" name="name" class="input" value="{{ old('name', $project->name) }}" />
            @error('name') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="slug">Slug (optional)</label>
            <input id="slug" name="slug" class="input" value="{{ old('slug', $project->slug) }}" />
            @error('slug') <p class="error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="mt-4">
        <label class="label" for="description">Description</label>
        <textarea id="description" name="description" rows="4" class="input resize-none">{{ old('description', $project->description) }}</textarea>
        @error('description') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="mt-4">
        <label class="label" for="skills">Skills (comma separated)</label>
        <input
            id="skills"
            name="skills"
            class="input"
            value="{{ old('skills', is_array($project->skills) ? implode(', ', $project->skills) : '') }}"
            placeholder="Laravel, Tailwind, MySQL"
        />
        @error('skills') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-2">
        <div>
            <label class="label" for="demo_url">Live / Repo URL</label>
            <input id="demo_url" name="demo_url" class="input" value="{{ old('demo_url', $project->demo_url) }}" />
            @error('demo_url') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="github_url">GitHub URL</label>
            <input id="github_url" name="github_url" class="input" value="{{ old('github_url', $project->github_url) }}" />
            @error('github_url') <p class="error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-2">
        <div>
            <label class="label" for="cover_image">Project Image</label>
            <input id="cover_image" name="cover_image" type="file" accept="image/*" class="input py-2" />
            @error('cover_image') <p class="error">{{ $message }}</p> @enderror
            @if ($project->cover_image_path)
                <p class="mt-2 text-xs text-stone-600 dark:text-stone-300">
                    Current: <a class="underline" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($project->cover_image_path) }}" target="_blank" rel="noreferrer">View</a>
                </p>
            @endif
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="sort_order">Sort Order</label>
                <input id="sort_order" name="sort_order" type="number" min="0" class="input" value="{{ old('sort_order', $project->sort_order ?? 0) }}" />
                @error('sort_order') <p class="error">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-end gap-2">
                <label class="inline-flex items-center gap-2 text-sm text-stone-800 dark:text-stone-200">
                    <input type="hidden" name="is_published" value="0" />
                    <input
                        type="checkbox"
                        name="is_published"
                        value="1"
                        class="h-4 w-4 rounded border-stone-300 bg-white/60 text-amber-700 focus:ring-amber-500 dark:border-white/10 dark:bg-white/10 dark:text-amber-300"
                        @checked(old('is_published', $project->exists ? $project->is_published : true))
                    />
                    Published
                </label>
            </div>
        </div>
    </div>

    <div class="mt-6 flex flex-wrap gap-3">
        <button class="primary-button" type="submit">Save</button>
        <a class="glass-button" href="{{ route('admin.projects.index') }}">Cancel</a>
    </div>
</form>
