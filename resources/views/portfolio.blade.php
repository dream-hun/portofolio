<x-layouts.app title="Laravel & PHP Developer | Livewire Specialist">

    {{-- Hero --}}
    <section id="hero" class="relative min-h-screen flex items-center justify-center overflow-hidden border-b border-white/5">
        {{-- Background gradient --}}
        <div class="absolute inset-0 bg-gradient-to-b from-background via-background to-background" style="background: radial-gradient(ellipse 80% 50% at 50% 0%, hsl(175 80% 50% / 0.15) 0%, transparent 50%), radial-gradient(ellipse 60% 40% at 50% 100%, hsl(175 80% 50% / 0.1) 0%, transparent 50%), hsl(var(--background));"></div>

        {{-- Background grid pattern --}}
        <div class="absolute inset-0 bg-[linear-gradient(hsl(var(--muted))/0.03_1px,transparent_1px),linear-gradient(90deg,hsl(var(--muted))/0.03_1px,transparent_1px)] bg-[size:50px_50px]"></div>

        {{-- Gradient orbs --}}
        <div class="absolute top-1/4 left-1/4 h-96 w-96 rounded-full bg-primary/20 blur-3xl animate-pulse"></div>
        <div class="absolute bottom-1/4 right-1/4 h-96 w-96 rounded-full bg-primary/15 blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 h-[500px] w-[500px] rounded-full bg-primary/10 blur-3xl"></div>

        <div class="container relative z-10 px-4 md:px-6">
            <div class="relative flex flex-col items-center text-center space-y-8">
                {{-- Available badge --}}
                <div class="animate-slide-up">
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-secondary border border-border text-sm text-muted-foreground">
                        Available for new projects
                    </span>
                </div>
                {{-- Main heading --}}
                <div class="space-y-4 animate-slide-up">
                    <h1 class="text-4xl font-bold tracking-tight text-foreground md:text-6xl lg:text-7xl">
                        <span>Hi, I'm </span>
                        <span class="text-gradient font-mono">&lt;Developer /&gt;</span>
                    </h1>
                    <p class="mx-auto max-w-2xl text-xl text-muted-foreground md:text-2xl">
                        Laravel &amp; PHP specialist crafting elegant web applications with
                        <span class="font-semibold text-primary"> Livewire</span>
                    </p>
                </div>

                {{-- Code snippet --}}
                <div class="w-full max-w-lg rounded-lg border border-border bg-card/80 p-4 text-left font-mono text-sm text-foreground backdrop-blur-sm animate-slide-up">
                    <div class="mb-3 flex items-center gap-2">
                        <div class="h-3 w-3 rounded-full bg-destructive/70"></div>
                        <div class="h-3 w-3 rounded-full bg-yellow-500/70"></div>
                        <div class="h-3 w-3 rounded-full bg-green-500/70"></div>
                    </div>
                    <code class="text-muted-foreground">
                        <span class="text-primary">$developer</span> = Developer::<span class="text-primary">create</span>([
                        <br />
                        <span class="ml-4">'stack' =&gt; ['Laravel', 'Livewire', 'PHP'],</span>
                        <br />
                        <span class="ml-4">'passion' =&gt; 'Building clean code',</span>
                        <br />
                        ]);
                    </code>
                </div>

                {{-- CTA Buttons --}}
                <div class="flex flex-col gap-4 animate-slide-up sm:flex-row">
                    <a
                        href="#projects"
                        class="inline-flex items-center justify-center rounded-full bg-primary px-6 py-3 text-sm font-semibold text-primary-foreground shadow-lg shadow-primary/30 hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background transition-all"
                    >
                        View My Work
                    </a>
                    <a
                        href="#contact"
                        class="inline-flex items-center justify-center rounded-full border border-primary bg-transparent px-6 py-3 text-sm font-semibold text-primary hover:bg-primary/10 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background transition-all"
                    >
                        Get In Touch
                    </a>
                </div>

                {{-- Social links --}}
                <div class="flex items-center gap-4 animate-slide-up">
                    <a
                        href="https://github.com"
                        target="_blank"
                        rel="noreferrer"
                        class="rounded-full border border-border bg-secondary p-3 text-muted-foreground transition-all duration-300 hover:border-primary hover:text-primary hover:scale-110 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background"
                        aria-label="GitHub"
                    >
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                fill-rule="evenodd"
                                d="M12 2C6.477 2 2 6.486 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.009-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.157-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.071 1.531 1.033 1.531 1.033.892 1.53 2.341 1.088 2.91.832.091-.647.35-1.088.636-1.338-2.221-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0 1 12 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.748-1.026 2.748-1.026.546 1.378.203 2.397.1 2.65.64.7 1.028 1.595 1.028 2.688 0 3.848-2.337 4.695-4.566 4.943.359.31.678.921.678 1.856 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.481A10.019 10.019 0 0 0 22 12.017C22 6.486 17.523 2 12 2Z"
                                clip-rule="evenodd"
                            />
                        </svg>
                    </a>
                    <a
                        href="https://linkedin.com"
                        target="_blank"
                        rel="noreferrer"
                        class="rounded-full border border-border bg-secondary p-3 text-muted-foreground transition-all duration-300 hover:border-primary hover:text-primary hover:scale-110 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background"
                        aria-label="LinkedIn"
                    >
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M6.94 5.5a1.94 1.94 0 1 1-3.88 0 1.94 1.94 0 0 1 3.88 0ZM3.5 8.25h3.02V20.5H3.5V8.25Zm6.01 0h2.9v1.67h.04c.4-.76 1.38-1.56 2.84-1.56 3.04 0 3.6 2 3.6 4.6v7.54h-3.02v-6.7c0-1.6-.03-3.65-2.23-3.65-2.23 0-2.57 1.74-2.57 3.53v6.82h-3.02V8.25Z"
                            />
                        </svg>
                    </a>
                    <a
                        href="mailto:hello@example.com"
                        class="rounded-full border border-border bg-secondary p-3 text-muted-foreground transition-all duration-300 hover:border-primary hover:text-primary hover:scale-110 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background"
                        aria-label="Email"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16v12H4z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m4 7 8 5 8-5" />
                        </svg>
                    </a>
                </div>

                {{-- Scroll indicator --}}
                <a
                    href="#about"
                    class="flex flex-col items-center gap-2 text-muted-foreground hover:text-primary transition-colors animate-slide-up focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background rounded"
                    aria-label="Scroll to about section"
                >
                    <span class="text-xs font-mono">scroll</span>
                    <svg class="w-5 h-5 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- About --}}
    <section id="about" class="py-24 relative">
        <div class="container mx-auto max-w-7xl px-4 md:px-6">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                {{-- Left side - Text content --}}
                <div class="space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-secondary border border-border">
                        <span class="font-mono text-xs text-primary">01.</span>
                        <span class="text-sm text-muted-foreground">About Me</span>
                    </div>

                    <h2 class="text-3xl md:text-4xl font-bold">
                        Passionate about building <span class="text-gradient">modern web applications</span>
                    </h2>

                    <div class="space-y-4 text-muted-foreground">
                        <p>
                            I'm a dedicated Laravel developer with a deep love for PHP and the
                            elegant solutions it enables. My journey in web development has led
                            me to specialize in creating robust, scalable applications using
                            the Laravel ecosystem.
                        </p>
                        <p>
                            With extensive experience in <span class="text-foreground font-medium">Livewire</span>, I
                            build reactive, dynamic interfaces without leaving the comfort of
                            PHP. I believe in writing code that's not just functional, but
                            beautiful and maintainable.
                        </p>
                        <p>
                            When I'm not coding, you'll find me exploring new packages,
                            contributing to open source, or diving deep into Laravel's
                            internals to understand how the magic works.
                        </p>
                    </div>

                    {{-- Experience stats --}}
                    <div class="grid grid-cols-3 gap-4 pt-4">
                        <div class="text-center p-4 bg-card rounded-lg border border-border">
                            <div class="text-2xl md:text-3xl font-bold text-primary font-mono">5+</div>
                            <div class="text-xs text-muted-foreground mt-1">Years Experience</div>
                        </div>
                        <div class="text-center p-4 bg-card rounded-lg border border-border">
                            <div class="text-2xl md:text-3xl font-bold text-primary font-mono">50+</div>
                            <div class="text-xs text-muted-foreground mt-1">Projects Done</div>
                        </div>
                        <div class="text-center p-4 bg-card rounded-lg border border-border">
                            <div class="text-2xl md:text-3xl font-bold text-primary font-mono">30+</div>
                            <div class="text-xs text-muted-foreground mt-1">Happy Clients</div>
                        </div>
                    </div>
                </div>

                {{-- Right side - Highlights grid --}}
                <div class="grid sm:grid-cols-2 gap-4">
                    @php
                        $highlights = [
                            [
                                'icon' => 'code2',
                                'title' => 'Clean Code',
                                'description' => 'Writing maintainable, scalable, and well-documented code',
                            ],
                            [
                                'icon' => 'layers',
                                'title' => 'Full Stack',
                                'description' => 'End-to-end development from database to user interface',
                            ],
                            [
                                'icon' => 'database',
                                'title' => 'Database Design',
                                'description' => 'Optimized schemas and efficient query patterns',
                            ],
                            [
                                'icon' => 'zap',
                                'title' => 'Performance',
                                'description' => 'Fast-loading applications with optimized backends',
                            ],
                        ];
                    @endphp

                    @foreach ($highlights as $index => $item)
                        <div
                            class="group p-6 bg-card/50 rounded-xl border border-border hover:border-primary/50 transition-all duration-300 hover:shadow-[0_0_20px_hsl(175_80%_50%/0.1)]"
                            style="animation-delay: {{ $index * 0.1 }}s"
                        >
                            <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center mb-4 group-hover:bg-primary/20 transition-colors">
                                @if ($item['icon'] === 'code2')
                                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                                    </svg>
                                @elseif ($item['icon'] === 'layers')
                                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                @elseif ($item['icon'] === 'database')
                                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path>
                                    </svg>
                                @elseif ($item['icon'] === 'zap')
                                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                @endif
                            </div>
                            <h3 class="font-semibold text-foreground mb-2">{{ $item['title'] }}</h3>
                            <p class="text-sm text-muted-foreground">{{ $item['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Skills --}}
    <section id="skills" class="py-24 bg-card/30 relative">
        <div class="container mx-auto max-w-7xl px-4 md:px-6">
            <div class="text-center mb-16">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-secondary border border-border mb-4">
                    <span class="font-mono text-xs text-primary">02.</span>
                    <span class="text-sm text-muted-foreground">Skills & Expertise</span>
                </div>
                <h2 class="text-3xl md:text-4xl font-bold">
                    My <span class="text-gradient">Tech Stack</span>
                </h2>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @php
                    $skillCategories = [
                        [
                            'title' => 'Backend',
                            'skills' => [
                                ['name' => 'Laravel', 'level' => 95],
                                ['name' => 'PHP', 'level' => 95],
                                ['name' => 'Livewire', 'level' => 90],
                                ['name' => 'MySQL', 'level' => 85],
                                ['name' => 'PostgreSQL', 'level' => 80],
                                ['name' => 'Redis', 'level' => 75],
                            ],
                        ],
                        [
                            'title' => 'Frontend',
                            'skills' => [
                                ['name' => 'Alpine.js', 'level' => 85],
                                ['name' => 'Tailwind CSS', 'level' => 90],
                                ['name' => 'JavaScript', 'level' => 80],
                                ['name' => 'Vue.js', 'level' => 70],
                                ['name' => 'HTML/CSS', 'level' => 90],
                            ],
                        ],
                        [
                            'title' => 'Tools & DevOps',
                            'skills' => [
                                ['name' => 'Git', 'level' => 90],
                                ['name' => 'Docker', 'level' => 75],
                                ['name' => 'Linux', 'level' => 80],
                                ['name' => 'CI/CD', 'level' => 70],
                                ['name' => 'AWS/DigitalOcean', 'level' => 70],
                            ],
                        ],
                    ];
                @endphp

                @foreach ($skillCategories as $categoryIndex => $category)
                    <div class="bg-card/50 backdrop-blur-sm rounded-xl border border-border p-6 hover:border-primary/30 transition-all duration-300">
                        <h3 class="font-mono text-lg font-semibold text-primary mb-6 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-primary"></span>
                            {{ $category['title'] }}
                        </h3>
                        <div class="space-y-4">
                            @foreach ($category['skills'] as $skillIndex => $skill)
                                <div class="space-y-2">
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-foreground">{{ $skill['name'] }}</span>
                                        <span class="font-mono text-xs text-muted-foreground">
                                            {{ $skill['level'] }}%
                                        </span>
                                    </div>
                                    <div class="h-1.5 bg-secondary rounded-full overflow-hidden">
                                        <div
                                            class="h-full bg-gradient-to-r from-primary to-primary/60 rounded-full transition-all duration-1000 ease-out"
                                            style="width: {{ $skill['level'] }}%; animation-delay: {{ $categoryIndex * 0.2 + $skillIndex * 0.1 }}s;"
                                        ></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Laravel specific features --}}
            <div class="mt-16 grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach (['Eloquent ORM', 'Blade Templates', 'Laravel Forge', 'Laravel Nova', 'Livewire Components', 'Inertia.js', 'Laravel Sanctum', 'Laravel Horizon'] as $feature)
                    <div class="px-4 py-3 bg-secondary/50 rounded-lg border border-border text-center font-mono text-sm hover:border-primary/50 hover:text-primary transition-all duration-300 cursor-default">
                        {{ $feature }}
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Projects --}}
    <section id="projects" class="py-24 relative">
        <div class="container mx-auto max-w-7xl px-4 md:px-6">
            <div class="text-center mb-16">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-secondary border border-border mb-4">
                    <span class="font-mono text-xs text-primary">03.</span>
                    <span class="text-sm text-muted-foreground">Portfolio</span>
                </div>
                <h2 class="text-3xl md:text-4xl font-bold">
                    Featured <span class="text-gradient">Projects</span>
                </h2>
            </div>

            @php
                $featuredProjects = [
                    [
                        'title' => 'E-Commerce Platform',
                        'description' => 'A full-featured e-commerce solution built with Laravel and Livewire. Includes real-time inventory management, payment processing, and admin dashboard.',
                        'tech' => ['Laravel', 'Livewire', 'MySQL', 'Stripe', 'Tailwind CSS'],
                        'github' => '#',
                        'live' => '#',
                    ],
                    [
                        'title' => 'Project Management Tool',
                        'description' => 'Collaborative project management application with real-time updates, task tracking, and team communication features powered by Livewire.',
                        'tech' => ['Laravel', 'Livewire', 'PostgreSQL', 'Redis', 'Alpine.js'],
                        'github' => '#',
                        'live' => '#',
                    ],
                    [
                        'title' => 'SaaS Analytics Dashboard',
                        'description' => 'Comprehensive analytics dashboard for SaaS businesses. Features real-time data visualization, custom reports, and automated insights.',
                        'tech' => ['Laravel', 'Livewire', 'Chart.js', 'MySQL', 'Queue Jobs'],
                        'github' => '#',
                        'live' => '#',
                    ],
                ];

                $otherProjects = [
                    [
                        'title' => 'Blog CMS',
                        'description' => 'Content management system with SEO tools and markdown support.',
                        'tech' => ['Laravel', 'Livewire', 'SQLite'],
                    ],
                    [
                        'title' => 'Invoice Generator',
                        'description' => 'Automated invoicing system with PDF generation and email delivery.',
                        'tech' => ['Laravel', 'DomPDF', 'MySQL'],
                    ],
                    [
                        'title' => 'API Starter Kit',
                        'description' => 'RESTful API boilerplate with authentication and rate limiting.',
                        'tech' => ['Laravel', 'Sanctum', 'Redis'],
                    ],
                    [
                        'title' => 'Real-time Chat',
                        'description' => 'WebSocket-powered chat application with typing indicators.',
                        'tech' => ['Laravel', 'Livewire', 'Pusher'],
                    ],
                    [
                        'title' => 'Booking System',
                        'description' => 'Appointment scheduling system with calendar integration.',
                        'tech' => ['Laravel', 'Livewire', 'FullCalendar'],
                    ],
                    [
                        'title' => 'Multi-tenant App',
                        'description' => 'SaaS boilerplate with subdomain-based multi-tenancy.',
                        'tech' => ['Laravel', 'Tenancy', 'PostgreSQL'],
                    ],
                ];
            @endphp

            {{-- Featured Projects --}}
            <div class="space-y-12 mb-20">
                @foreach ($featuredProjects as $index => $project)
                    <div class="grid lg:grid-cols-2 gap-8 items-center {{ $index % 2 === 1 ? 'lg:flex-row-reverse' : '' }}">
                        <div class="space-y-4 {{ $index % 2 === 1 ? 'lg:order-2' : '' }}">
                            <p class="font-mono text-sm text-primary">Featured Project</p>
                            <h3 class="text-2xl font-bold">{{ $project['title'] }}</h3>
                            <div class="bg-card p-6 rounded-lg border border-border">
                                <p class="text-muted-foreground">{{ $project['description'] }}</p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($project['tech'] as $tech)
                                    <span class="px-3 py-1 bg-secondary/50 rounded-full text-xs font-mono text-muted-foreground">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </div>
                            <div class="flex gap-4">
                                <a
                                    href="{{ $project['github'] }}"
                                    class="p-2 hover:text-primary transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background rounded"
                                    aria-label="GitHub"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                    </svg>
                                </a>
                                <a
                                    href="{{ $project['live'] }}"
                                    class="p-2 hover:text-primary transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background rounded"
                                    aria-label="Live Demo"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        <div class="relative group {{ $index % 2 === 1 ? 'lg:order-1' : '' }}">
                            <div class="aspect-video bg-gradient-to-br from-primary/20 to-primary/5 rounded-lg border border-border overflow-hidden">
                                <div class="absolute inset-0 bg-card/50 flex items-center justify-center">
                                    <div class="text-center">
                                        <svg class="w-12 h-12 text-primary/50 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                                        </svg>
                                        <span class="text-sm text-muted-foreground font-mono">
                                            Project Preview
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="absolute inset-0 bg-primary/10 opacity-0 group-hover:opacity-100 transition-opacity rounded-lg"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Other Projects --}}
            <div>
                <h3 class="text-xl font-bold text-center mb-8">
                    Other Noteworthy Projects
                </h3>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($otherProjects as $project)
                        <div class="group p-6 bg-card/50 rounded-lg border border-border hover:border-primary/50 hover:-translate-y-1 transition-all duration-300">
                            <div class="flex items-center justify-between mb-4">
                                <svg class="w-10 h-10 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                                </svg>
                                <div class="flex gap-2">
                                    <a
                                        href="#"
                                        class="text-muted-foreground hover:text-primary transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background rounded"
                                        aria-label="GitHub - {{ $project['title'] }}"
                                    >
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                        </svg>
                                    </a>
                                    <a
                                        href="#"
                                        class="text-muted-foreground hover:text-primary transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background rounded"
                                        aria-label="Live Demo - {{ $project['title'] }}"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            <h4 class="font-semibold mb-2 group-hover:text-primary transition-colors">
                                {{ $project['title'] }}
                            </h4>
                            <p class="text-sm text-muted-foreground mb-4">
                                {{ $project['description'] }}
                            </p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($project['tech'] as $tech)
                                    <span class="px-2 py-1 text-xs font-mono text-muted-foreground bg-secondary/50 rounded">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="text-center mt-12">
                <a
                    href="https://github.com"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center px-6 py-3 text-sm font-medium text-primary border border-primary rounded hover:bg-primary/10 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background transition-all"
                >
                    View More on GitHub
                </a>
            </div>
        </div>
    </section>

    {{-- Contact --}}
    <section id="contact" class="py-24 relative">
        <div class="container mx-auto max-w-7xl px-4 md:px-6">
            <div class="text-center mb-16">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-secondary border border-border mb-4">
                    <span class="font-mono text-xs text-primary">04.</span>
                    <span class="text-sm text-muted-foreground">Get In Touch</span>
                </div>
                <h2 class="text-3xl md:text-4xl font-bold">
                    Let's <span class="text-gradient">Work Together</span>
                </h2>
                <p class="mx-auto max-w-2xl text-muted-foreground mt-4">
                    Have a project in mind? I'm currently available for freelance work and open to discussing new
                    opportunities.
                </p>
            </div>

            <div class="grid gap-8 lg:grid-cols-[minmax(0,2fr)_minmax(0,3fr)] lg:items-start">
                <div class="space-y-6">
                    <div class="space-y-4 rounded-xl border border-border bg-card/50 p-6">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary/10 text-primary">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-muted-foreground mb-1">Email</p>
                                <a href="mailto:hello@example.com" class="text-sm font-medium text-foreground hover:text-primary transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background rounded">
                                    hello@example.com
                                </a>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary/10 text-primary">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-muted-foreground mb-1">Location</p>
                                <p class="text-sm font-medium text-foreground">
                                    Remote / Worldwide
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4 rounded-xl border border-border bg-card/50 p-6">
                        <p class="text-xs text-muted-foreground font-medium">Connect with me</p>
                        <div class="flex gap-4">
                            <a
                                href="https://github.com"
                                target="_blank"
                                rel="noreferrer"
                                class="text-muted-foreground hover:text-primary transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background rounded"
                                aria-label="GitHub"
                            >
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                </svg>
                            </a>
                            <a
                                href="https://linkedin.com"
                                target="_blank"
                                rel="noreferrer"
                                class="text-muted-foreground hover:text-primary transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background rounded"
                                aria-label="LinkedIn"
                            >
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M6.94 5.5a1.94 1.94 0 1 1-3.88 0 1.94 1.94 0 0 1 3.88 0ZM3.5 8.25h3.02V20.5H3.5V8.25Zm6.01 0h2.9v1.67h.04c.4-.76 1.38-1.56 2.84-1.56 3.04 0 3.6 2 3.6 4.6v7.54h-3.02v-6.7c0-1.6-.03-3.65-2.23-3.65-2.23 0-2.57 1.74-2.57 3.53v6.82h-3.02V8.25Z"/>
                                </svg>
                            </a>
                            <a
                                href="https://twitter.com"
                                target="_blank"
                                rel="noreferrer"
                                class="text-muted-foreground hover:text-primary transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background rounded"
                                aria-label="Twitter"
                            >
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                </svg>
                            </a>
                        </div>

                        <div class="mt-4 rounded-lg border border-primary/30 bg-secondary/50 px-4 py-3 font-mono text-xs text-foreground">
                            <div class="flex items-center gap-2 text-primary mb-2">
                                <span class="text-primary/70">$</span>
                                <span>cat availability.txt</span>
                            </div>
                            <ul class="space-y-1 text-xs text-muted-foreground">
                                <li>✓ Available for freelance projects</li>
                                <li>✓ Open to full-time opportunities</li>
                                <li>✓ Remote-friendly</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-border bg-card/50 p-6">
                    @livewire('contact-form')
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
