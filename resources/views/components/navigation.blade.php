<nav
    x-data="{ isScrolled: false, isMobileMenuOpen: false }"
    x-init="
        window.addEventListener('scroll', () => {
            isScrolled = window.scrollY > 50;
        });
    "
    :class="isScrolled ? 'bg-background/80 backdrop-blur-md border-b border-border' : 'bg-transparent'"
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
>
    <div class="container mx-auto max-w-7xl px-4 md:px-6">
        <div class="flex items-center justify-between h-16">
            {{-- Logo --}}
            <a href="/" class="font-mono text-xl font-bold focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background rounded">
                <span class="text-primary">&lt;</span>
                <span class="text-foreground">Dev</span>
                <span class="text-primary">/&gt;</span>
            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden md:flex items-center gap-8">
                <a
                    href="#about"
                    class="nav-link text-sm text-muted-foreground hover:text-primary transition-colors relative group focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background rounded"
                >
                    <span class="font-mono text-xs text-primary mr-1">01.</span>
                    About
                    <span class="absolute -bottom-1 left-0 w-0 h-px bg-primary transition-all group-hover:w-full"></span>
                </a>
                <a
                    href="#skills"
                    class="nav-link text-sm text-muted-foreground hover:text-primary transition-colors relative group focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background rounded"
                >
                    <span class="font-mono text-xs text-primary mr-1">02.</span>
                    Skills
                    <span class="absolute -bottom-1 left-0 w-0 h-px bg-primary transition-all group-hover:w-full"></span>
                </a>
                <a
                    href="#projects"
                    class="nav-link text-sm text-muted-foreground hover:text-primary transition-colors relative group focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background rounded"
                >
                    <span class="font-mono text-xs text-primary mr-1">03.</span>
                    Projects
                    <span class="absolute -bottom-1 left-0 w-0 h-px bg-primary transition-all group-hover:w-full"></span>
                </a>
                <a
                    href="#contact"
                    class="nav-link text-sm text-muted-foreground hover:text-primary transition-colors relative group focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background rounded"
                >
                    <span class="font-mono text-xs text-primary mr-1">04.</span>
                    Contact
                    <span class="absolute -bottom-1 left-0 w-0 h-px bg-primary transition-all group-hover:w-full"></span>
                </a>
            </div>

            {{-- Mobile Menu Button --}}
            <button
                @click="isMobileMenuOpen = !isMobileMenuOpen"
                class="md:hidden p-2 text-foreground hover:text-primary transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background rounded"
                aria-label="Toggle menu"
                aria-expanded="false"
                :aria-expanded="isMobileMenuOpen"
            >
                <svg x-show="!isMobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <svg x-show="isMobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div
            x-show="isMobileMenuOpen"
            x-transition
            class="md:hidden absolute top-16 left-0 right-0 bg-background/95 backdrop-blur-md border-b border-border"
        >
            <div class="flex flex-col items-center py-8 gap-6">
                <a
                    href="#about"
                    @click="isMobileMenuOpen = false"
                    class="text-lg text-foreground hover:text-primary transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background rounded"
                >
                    <span class="font-mono text-sm text-primary mr-2">01.</span>
                    About
                </a>
                <a
                    href="#skills"
                    @click="isMobileMenuOpen = false"
                    class="text-lg text-foreground hover:text-primary transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background rounded"
                >
                    <span class="font-mono text-sm text-primary mr-2">02.</span>
                    Skills
                </a>
                <a
                    href="#projects"
                    @click="isMobileMenuOpen = false"
                    class="text-lg text-foreground hover:text-primary transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background rounded"
                >
                    <span class="font-mono text-sm text-primary mr-2">03.</span>
                    Projects
                </a>
                <a
                    href="#contact"
                    @click="isMobileMenuOpen = false"
                    class="text-lg text-foreground hover:text-primary transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background rounded"
                >
                    <span class="font-mono text-sm text-primary mr-2">04.</span>
                    Contact
                </a>
            </div>
        </div>
    </div>
</nav>
