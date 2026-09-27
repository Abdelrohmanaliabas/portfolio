<x-layouts.app>
    <section id="home" class="mx-auto max-w-6xl px-4 pt-10">
        <div class="grid items-center gap-8 md:grid-cols-2">
            <div class="reveal" data-reveal style="--reveal-delay: 0ms">
                <p class="text-sm tracking-wide text-stone-700 dark:text-stone-300">Welcome ✨</p>
                <h1 class="mt-3 text-4xl font-semibold leading-tight md:text-5xl">
                    Hi, I'm <span class="text-amber-700 dark:text-amber-300">Abdelrahman Ali Abas</span>
                    <span class="block text-stone-800 dark:text-stone-200">Full Stack Developer (PHP)</span>
                </h1>
                <p class="mt-4 max-w-prose text-stone-700 dark:text-stone-300">
                    Motivated Full Stack Developer specializing in PHP (Laravel) with strong experience in building scalable, secure,
                    and user-friendly web applications. Proficient in backend development (Laravel, MySQL, RESTful APIs) and frontend
                    technologies (HTML, CSS, JavaScript, Bootstrap, Angular). Passionate about writing clean, maintainable code and
                    continuously learning modern technologies to deliver high-quality solutions.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="#projects" class="primary-button">My Projects</a>
                    <a class="glass-button" href="{{ asset('downloads/Abdelrahman_Ali_cv.pdf') }}" download>Download CV</a>
                    <a href="#contact" class="glass-button">Contact</a>
                </div>

                <div class="mt-5 flex flex-wrap gap-2">
                    <a class="icon-link" href="https://github.com/Abdelrohmanaliabas" target="_blank" rel="noreferrer" aria-label="GitHub">
                        <x-icon name="github" class="h-5 w-5" />
                    </a>
                    <a class="icon-link" href="https://linkedin.com/in/abdelrohman-ali-abdo-abas-96913424a" target="_blank" rel="noreferrer" aria-label="LinkedIn">
                        <x-icon name="linkedin" class="h-5 w-5" />
                    </a>
                </div>
            </div>

            <div class="relative reveal" data-reveal style="--reveal-delay: 120ms">
                <div class="absolute -inset-2 rounded-3xl bg-gradient-to-tr from-amber-200/40 via-white/10 to-stone-200/40 blur-2xl dark:from-amber-400/20 dark:to-stone-700/20"></div>
                <div class="glass relative rounded-3xl p-6">
                    <div class="grid gap-5 sm:grid-cols-[180px_1fr] sm:items-center">
                        <div class="relative">
                            <div class="absolute -inset-2 rounded-3xl bg-gradient-to-tr from-amber-300/35 via-white/10 to-stone-300/35 blur-xl dark:from-amber-400/20 dark:to-stone-500/20"></div>
                            <div class="relative overflow-hidden rounded-3xl border border-white/35 bg-white/10 shadow-sm dark:border-white/10 dark:bg-white/5">
                                <img
                                    class="profile-portrait h-56 w-full object-cover"
                                    src="{{ asset('images/profile.png') }}"
                                    alt="Abdelrahman Ali Abas"
                                    loading="lazy"
                                />
                            </div>
                        </div>

                        <div class="min-w-0">
                            <p class="text-xs text-stone-600 dark:text-stone-300">Profile</p>
                            <p class="mt-1 truncate text-lg font-semibold">Abdelrahman Ali Abas</p>
                            <p class="mt-1 text-sm text-stone-700 dark:text-stone-300">Full Stack Developer (PHP/Laravel)</p>

                            <div class="mt-4 flex flex-wrap gap-2">
                                <a class="link-button inline-flex items-center gap-2" href="https://github.com/Abdelrohmanaliabas" target="_blank" rel="noreferrer">
                                    <x-icon name="github" class="h-4 w-4" /> GitHub
                                </a>
                                <a class="link-button inline-flex items-center gap-2" href="https://linkedin.com/in/abdelrahmanabas23" target="_blank" rel="noreferrer">
                                    <x-icon name="linkedin" class="h-4 w-4" /> LinkedIn
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-between gap-3">
                        <div>
                            <p class="mt-1 text-lg font-semibold">Projects</p>
                        </div>
                        <div class="grid h-12 w-12 place-items-center rounded-2xl bg-white/30 text-2xl dark:bg-white/10 anim-float">✦</div>
                    </div>

                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <div class="glass-soft rounded-2xl p-4">
                            <p class="text-xs text-stone-600 dark:text-stone-300">Projects</p>
                            <p class="mt-1 text-2xl font-semibold">{{ $projects->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="mx-auto max-w-6xl px-4 py-14">
        <div class="glass rounded-3xl p-8 reveal" data-reveal style="--reveal-delay: 80ms">
            <h2 class="text-2xl font-semibold">About</h2>
            <p class="mt-3 max-w-prose text-stone-700 dark:text-stone-300">
                Motivated Full Stack Developer specializing in PHP (Laravel) with strong experience in building scalable, secure,
                and user-friendly web applications. Skilled in designing and implementing efficient database structures, integrating
                APIs, and developing responsive interfaces. A dedicated team player eager to contribute to innovative projects and grow
                within a dynamic development environment.
            </p>

            <div class="mt-6 flex flex-wrap gap-2">
                <span class="skill-pill"><x-icon name="php" class="h-4 w-4" /> PHP</span>
                <span class="skill-pill"><x-icon name="laravel" class="h-4 w-4" /> Laravel</span>
                <span class="skill-pill"><x-icon name="link" class="h-4 w-4" /> REST API</span>
                <span class="skill-pill"><x-icon name="mysql" class="h-4 w-4" /> MySQL</span>
                <span class="skill-pill"><x-icon name="database" class="h-4 w-4" /> SQL Server</span>
                <span class="skill-pill"><x-icon name="database" class="h-4 w-4" /> NoSQL</span>
                <span class="skill-pill"><x-icon name="angular" class="h-4 w-4" /> Angular</span>
                <span class="skill-pill"><x-icon name="typescript" class="h-4 w-4" /> TypeScript</span>
                <span class="skill-pill"><x-icon name="javascript" class="h-4 w-4" /> JavaScript</span>
                <span class="skill-pill"><x-icon name="html5" class="h-4 w-4" /> HTML5</span>
                <span class="skill-pill"><x-icon name="css" class="h-4 w-4" /> CSS</span>
                <span class="skill-pill"><x-icon name="bootstrap" class="h-4 w-4" /> Bootstrap</span>
                <span class="skill-pill"><x-icon name="tailwindcss" class="h-4 w-4" /> Tailwind CSS</span>
                <span class="skill-pill"><x-icon name="github" class="h-4 w-4" /> Git & GitHub</span>
                <span class="skill-pill"><x-icon name="code" class="h-4 w-4" /> OOP</span>
                <span class="skill-pill"><x-icon name="code" class="h-4 w-4" /> MVC</span>
                <span class="skill-pill"><x-icon name="code" class="h-4 w-4" /> Clean Code</span>
                <span class="skill-pill"><x-icon name="linux" class="h-4 w-4" /> Linux</span>
                <span class="skill-pill"><x-icon name="figma" class="h-4 w-4" /> Figma</span>
            </div>
        </div>
    </section>

    <section id="projects" class="mx-auto max-w-6xl px-4 pb-14">
        <div class="flex items-end justify-between gap-4 reveal" data-reveal style="--reveal-delay: 60ms">
            <div>
                <h2 class="text-2xl font-semibold">Projects</h2>
                <p class="mt-1 text-sm text-stone-700 dark:text-stone-300">Projects are managed from the dashboard.</p>
            </div>
            <a class="glass-button" href="{{ route('admin.projects.create') }}">Add Project</a>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($projects as $project)
                <article class="glass group overflow-hidden rounded-3xl reveal" data-reveal style="--reveal-delay: {{ $loop->index * 90 }}ms">
                    <div class="relative aspect-[16/10] overflow-hidden bg-stone-200/30 dark:bg-white/5">
                        @if ($project->cover_image_path)
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($project->cover_image_path) }}"
                                alt="{{ $project->name }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]"
                                loading="lazy"
                            />
                        @else
                            <div class="grid h-full w-full place-items-center text-sm text-stone-600 dark:text-stone-300">No Image</div>
                        @endif
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/45 via-black/0 to-black/0 opacity-70"></div>
                    </div>

                    <div class="p-5">
                        <h3 class="text-lg font-semibold">{{ $project->name }}</h3>
                        @if ($project->description)
                            <p class="mt-2 line-clamp-3 text-sm text-stone-700 dark:text-stone-300">{{ $project->description }}</p>
                        @endif

                        @if (is_array($project->skills) && count($project->skills))
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach (array_slice($project->skills, 0, 6) as $skill)
                                    @php
                                        $iconName = match (strtolower($skill)) {
                                            'php' => 'php',
                                            'laravel' => 'laravel',
                                            'mysql' => 'mysql',
                                            'sql server' => 'database',
                                            'nosql' => 'database',
                                            'angular' => 'angular',
                                            'typescript' => 'typescript',
                                            'javascript' => 'javascript',
                                            'html', 'html5' => 'html5',
                                            'css' => 'css',
                                            'bootstrap' => 'bootstrap',
                                            'tailwind', 'tailwind css', 'tailwindcss' => 'tailwindcss',
                                            'github', 'git' => 'github',
                                            default => 'code',
                                        };
                                    @endphp
                                    <span class="skill-pill"><x-icon :name="$iconName" class="h-4 w-4" /> {{ $skill }}</span>
                                @endforeach
                            </div>
                        @endif

                        <div class="mt-5 flex flex-wrap gap-3">
                            @if ($project->demo_url)
                                <a class="link-button inline-flex items-center gap-2" href="{{ $project->demo_url }}" target="_blank" rel="noreferrer">
                                    <x-icon name="link" class="h-4 w-4" /> Live
                                </a>
                            @endif
                            @if ($project->github_url)
                                <a class="link-button inline-flex items-center gap-2" href="{{ $project->github_url }}" target="_blank" rel="noreferrer">
                                    <x-icon name="github" class="h-4 w-4" /> Git Repo
                                </a>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="glass rounded-3xl p-8 sm:col-span-2 lg:col-span-3 reveal" data-reveal style="--reveal-delay: 120ms">
                    <p class="text-stone-700 dark:text-stone-300">No projects yet. Open the dashboard and add your first project.</p>
                </div>
            @endforelse
        </div>
    </section>

    <section id="contact" class="mx-auto max-w-6xl px-4 pb-14">
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="glass rounded-3xl p-8 reveal" data-reveal style="--reveal-delay: 80ms">
                <h2 class="text-2xl font-semibold">Contact</h2>
                <p class="mt-2 text-sm text-stone-700 dark:text-stone-300">
                    Send me a message and it will arrive in my inbox.
                </p>
                <div class="mt-6 space-y-3 text-sm text-stone-700 dark:text-stone-300">
                    <p><span class="font-semibold">Email:</span> {{ config('portfolio.contact_receiver') ?? 'abdelrahmanali2310@gmail.com' }}</p>

                    <p class="flex flex-wrap items-center gap-2">
                        <span class="font-semibold">Phone:</span>
                        <a class="inline-flex items-center gap-2  decoration-stone-400/60 underline-offset-4 hover:decoration-stone-600 dark:decoration-stone-500/60 dark:hover:decoration-stone-300" href="tel:+201067794270">
                            <x-icon name="phone" class="h-4 w-4" />+20 106 779 4270
                        </a>
                        <a class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-3 py-1 text-xs font-semibold text-stone-900 backdrop-blur-xl transition hover:bg-white/20 dark:border-white/10 dark:bg-white/5 dark:text-white dark:hover:bg-white/10" href="https://wa.me/201067794270" target="_blank" rel="noreferrer">
                            <x-icon name="whatsapp" class="h-4 w-4" />
                        </a>
                    </p>

                    <p class="flex items-center gap-2">
                       <span class="font-semibold">Location:</span><x-icon name="location" class="h-4 w-4" /><span>Sadat, Elmonfia, Egypt</span>                       
                    </p>
                </div>
            </div>

            <form method="post" action="{{ route('contact.send') }}" class="glass rounded-3xl p-8 reveal" data-reveal style="--reveal-delay: 140ms">
                @csrf

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="name">Name</label>
                        <input id="name" name="name" class="input" value="{{ old('name') }}" />
                        @error('name') <p class="error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label" for="email">Email</label>
                        <input id="email" name="email" type="email" class="input" value="{{ old('email') }}" />
                        @error('email') <p class="error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <label class="label" for="subject">Subject</label>
                    <input id="subject" name="subject" class="input" value="{{ old('subject') }}" />
                    @error('subject') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="mt-4">
                    <label class="label" for="message">Message</label>
                    <textarea id="message" name="message" rows="5" class="input resize-none">{{ old('message') }}</textarea>
                    @error('message') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="mt-6">
                    <button class="primary-button w-full" type="submit">Send</button>
                </div>
            </form>
        </div>
    </section>
</x-layouts.app>
