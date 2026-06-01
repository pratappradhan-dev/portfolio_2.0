<?php 
include_once 'includes/db.php';
include_once 'includes/auth.php';
include_once 'includes/header.php';

// Fetch Skills partitioned by type
try {
    $stmt = $pdo->query("SELECT * FROM skills ORDER BY percentage DESC");
    $all_skills = $stmt->fetchAll();
} catch (Exception $e) {
    $all_skills = [];
}

// Fetch Projects
try {
    $stmt = $pdo->query("SELECT * FROM projects ORDER BY id DESC");
    $projects = $stmt->fetchAll();
} catch (Exception $e) {
    $projects = [];
}

// Fetch Testimonials
try {
    $stmt = $pdo->query("SELECT * FROM testimonials ORDER BY id DESC");
    $testimonials = $stmt->fetchAll();
} catch (Exception $e) {
    $testimonials = [];
}
?>

<div id="toast" class="fixed top-20 right-6 z-50 transform translate-x-96 transition-transform duration-300 bg-emerald-500 text-white px-6 py-3 rounded-xl shadow-2xl flex items-center gap-3 hidden">
    <i class="fas fa-check-circle"></i> <span id="toast-msg">Success</span>
</div>

<section id="home" class="min-h-[85vh] flex items-center justify-center relative overflow-hidden bg-gradient-to-br from-slate-50 via-white to-blue-50 dark:from-darkBg dark:via-darkBg dark:to-slate-900 px-4">
    <div class="max-w-5xl mx-auto flex flex-col md:flex-row items-center justify-between gap-12 w-full z-10">
        <div class="flex-1 space-y-6 text-center md:text-left">
            <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight">
                Hi, I'm <span class="bg-gradient-to-r from-blue-500 to-indigo-600 bg-clip-text text-transparent">Pratap</span>
            </h1>
            <div class="text-xl sm:text-2xl font-medium text-slate-600 dark:text-slate-400 h-8">
                <span id="typing-text" class="border-r-2 border-blue-500 pr-1 animate-pulse"></span>
            </div>
            <p class="text-slate-500 dark:text-slate-400 max-w-md mx-auto md:mx-0">
                Building highly scalable web architectures, clean custom frontends, and secure, optimized databases.
            </p>
            <div class="flex items-center justify-center md:justify-start gap-4">
                <a href="#contact" class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-lg hover:shadow-blue-500/20 transition-all">Get in Touch</a>
                <a href="#" download class="px-6 py-3 rounded-xl border border-slate-300 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 font-medium transition-all flex items-center gap-2">
                    <i class="fas fa-download"></i> Resume
                </a>
            </div>
            <div class="flex justify-center md:justify-start gap-6 text-2xl text-slate-400 dark:text-slate-500">
                <a href="#" class="hover:text-blue-500 transition-colors"><i class="fab fa-github"></i></a>
                <a href="#" class="hover:text-blue-500 transition-colors"><i class="fab fa-linkedin"></i></a>
                <a href="#" class="hover:text-blue-500 transition-colors"><i class="fab fa-twitter"></i></a>
            </div>
        </div>
        <div class="flex-1 flex justify-center relative">
            <div class="w-64 h-64 sm:w-80 sm:h-80 rounded-full bg-gradient-to-tr from-blue-500 to-indigo-600 p-1.5 shadow-2xl relative group animate-float">
                <div class="w-full h-full rounded-full bg-white dark:bg-darkBg overflow-hidden">
                    <img src="assets/images/profile.jpeg" alt="Profile" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500" >
                </div>
            </div>
        </div>
    </div>
</section>

<section id="about" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center space-y-4 mb-16">
        <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">About Me</h2>
        <div class="w-12 h-1 bg-blue-600 mx-auto rounded"></div>
    </div>
    <div class="grid md:grid-cols-2 gap-12 items-start">
        <div class="space-y-6">
            <h3 class="text-2xl font-bold">My Journey as a Full-Stack Engineer</h3>
            <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                I spend my days architecting performant code frameworks. I specialize in writing extensible, safe server layers alongside accessible, glassmorphic client-facing apps.
            </p>
            <div class="grid grid-cols-3 gap-4 text-center">
                <div class="p-4 rounded-xl bg-white dark:bg-darkCard shadow-md border border-slate-100 dark:border-slate-800">
                    <span class="block text-3xl font-bold text-blue-500 counter" data-target="5">0</span>
                    <span class="text-xs uppercase font-semibold text-slate-400">Years Exp</span>
                </div>
                <div class="p-4 rounded-xl bg-white dark:bg-darkCard shadow-md border border-slate-100 dark:border-slate-800">
                    <span class="block text-3xl font-bold text-indigo-500 counter" data-target="30">0</span>
                    <span class="text-xs uppercase font-semibold text-slate-400">Projects Done</span>
                </div>
                <div class="p-4 rounded-xl bg-white dark:bg-darkCard shadow-md border border-slate-100 dark:border-slate-800">
                    <span class="block text-3xl font-bold text-emerald-500 counter" data-target="15">0</span>
                    <span class="text-xs uppercase font-semibold text-slate-400">Happy Clients</span>
                </div>
            </div>
        </div>
        <div class="space-y-6 border-l-2 border-slate-200 dark:border-slate-800 pl-6 ml-2">
            <div class="relative">
                <div class="absolute -left-[31px] top-1.5 bg-blue-600 w-4 h-4 rounded-full border-4 border-white dark:border-darkBg"></div>
                <h4 class="font-bold text-lg">Senior Full-Stack Lead - Tech Solutions</h4>
                <span class="text-sm text-slate-400">2024 - Present</span>
                <p class="text-slate-500 dark:text-slate-400 mt-1 text-sm">Managing core infrastructure, designing multi-tenant configurations and optimizing data pipelines.</p>
            </div>
            <div class="relative">
                <div class="absolute -left-[31px] top-1.5 bg-indigo-600 w-4 h-4 rounded-full border-4 border-white dark:border-darkBg"></div>
                <h4 class="font-bold text-lg">Web Developer Intern - AppLab</h4>
                <span class="text-sm text-slate-400">2022 - 2024</span>
                <p class="text-slate-500 dark:text-slate-400 mt-1 text-sm">Maintained frontend modular design languages and handled backend asset micro-routines.</p>
            </div>
        </div>
    </div>
</section>

<section id="skills" class="py-20 bg-slate-100/50 dark:bg-slate-900/50 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center space-y-4 mb-16">
            <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">Skills & Domains</h2>
            <div class="w-12 h-1 bg-blue-600 mx-auto rounded"></div>
        </div>
        <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-8">
            <?php 
            $categories = ['Frontend', 'Backend', 'Database'];
            foreach($categories as $cat): 
            ?>
            <div class="p-6 rounded-2xl bg-white dark:bg-darkCard shadow-xl border border-slate-100 dark:border-slate-800 backdrop-blur-md">
                <h3 class="text-xl font-bold mb-6 text-slate-700 dark:text-slate-300 border-b pb-2 border-slate-100 dark:border-slate-800"><?= $cat ?> Development</h3>
                <div class="space-y-5">
                    <?php foreach($all_skills as $skill): if($skill['category'] === $cat): ?>
                    <div>
                        <div class="flex justify-between text-sm mb-1 font-medium">
                            <span><?= sanitize($skill['name']) ?></span>
                            <span class="text-slate-400 "><?= $skill['percentage'] ?>%</span>
                        </div>
                        <div class="bg-gray-200 h-2.5 rounded-full w-full">
                            <div class="bg-green-500 h-full rounded-full transition-all duration-1000 transform -translate-x-full progressive-bar" data-width="<?= $skill['percentage'] ?>%"></div>
                        </div>
                    </div>
                    <?php endif; endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="projects" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center space-y-4 mb-12">
        <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">Featured Projects</h2>
        <div class="w-12 h-1 bg-blue-600 mx-auto rounded"></div>
    </div>
    
    <div class="flex flex-col sm:flex-row justify-between items-center mb-10 gap-4 w-full">
        <input type="text" id="project-search" placeholder="Search components or tools..." class="w-full sm:max-w-xs px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-darkCard focus:outline-none focus:ring-2 focus:ring-blue-500">
        <div class="flex gap-2 overflow-x-auto w-full sm:w-auto pb-2 sm:pb-0">
            <button class="filter-btn px-4 py-1.5 rounded-lg text-sm font-medium bg-blue-600 text-white" data-filter="all">All</button>
            <button class="filter-btn px-4 py-1.5 rounded-lg text-sm font-medium bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-blue-600 hover:text-white transition" data-filter="Frontend">Frontend</button>
            <button class="filter-btn px-4 py-1.5 rounded-lg text-sm font-medium bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-blue-600 hover:text-white transition" data-filter="Backend">Backend</button>
        </div>
    </div>

    <div id="projects-grid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach($projects as $proj): ?>
        <div class="project-card group rounded-2xl bg-white dark:bg-darkCard overflow-hidden shadow-lg border border-slate-100 dark:border-slate-800 hover:-translate-y-2 transition-all duration-300 flex flex-col h-full" data-category="<?= $proj['category'] ?>" data-title="<?= strtolower($proj['title']) ?>" data-tech="<?= strtolower($proj['tech_stack']) ?>">
            <div class="h-48 w-full overflow-hidden bg-slate-200 dark:bg-slate-800 relative">
                <img src="uploads/<?= $proj['image'] ?>" alt="<?= sanitize($proj['title']) ?>" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500" onerror="this.src='https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600&auto=format&fit=crop&q=60'">
                <span class="absolute top-3 right-3 bg-slate-900/80 text-white text-xs font-bold px-2.5 py-1 rounded-full backdrop-blur-sm"><?= $proj['category'] ?></span>
            </div>
            <div class="p-6 flex flex-col flex-grow space-y-3">
                <h3 class="text-xl font-bold group-hover:text-blue-500 transition-colors"><?= sanitize($proj['title']) ?></h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm line-clamp-3 flex-grow"><?= sanitize($proj['description']) ?></p>
                <div class="text-xs font-mono font-semibold text-blue-500 dark:text-indigo-400 tracking-wider">
                    <?= sanitize($proj['tech_stack']) ?>
                </div>
                <div class="flex items-center gap-4 pt-3 border-t border-slate-100 dark:border-slate-800 text-sm">
                    <?php if(!empty($proj['github_link'])): ?>
                        <a href="<?= $proj['github_link'] ?>" target="_blank" class="hover:text-blue-500 flex items-center gap-1.5"><i class="fab fa-github"></i> Source</a>
                    <?php endif; ?>
                    <?php if(!empty($proj['live_link'])): ?>
                        <a href="<?= $proj['live_link'] ?>" target="_blank" class="hover:text-blue-500 flex items-center gap-1.5 ml-auto"><i class="fas fa-external-link-alt"></i> Live Demo</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section id="services" class="py-20 bg-slate-100/50 dark:bg-slate-900/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center space-y-4 mb-16">
            <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">What I Offer</h2>
            <div class="w-12 h-1 bg-blue-600 mx-auto rounded"></div>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="p-6 rounded-2xl bg-white dark:bg-darkCard shadow-md border border-slate-100 dark:border-slate-800 hover:border-blue-500 dark:hover:border-blue-500 transition-all duration-300">
                <div class="text-blue-500 text-3xl mb-4"><i class="fas fa-laptop-code"></i></div>
                <h3 class="text-lg font-bold mb-2">Web Development</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm">Responsive structural builds designed for flawless standard rendering layout across viewports.</p>
            </div>
            <div class="p-6 rounded-2xl bg-white dark:bg-darkCard shadow-md border border-slate-100 dark:border-slate-800 hover:border-indigo-500 dark:hover:border-indigo-500 transition-all duration-300">
                <div class="text-indigo-500 text-3xl mb-4"><i class="fas fa-server"></i></div>
                <h3 class="text-lg font-bold mb-2">Backend Pipelines</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm">Object-oriented application APIs, sessions architecture, and encrypted transmission vectors.</p>
            </div>
            <div class="p-6 rounded-2xl bg-white dark:bg-darkCard shadow-md border border-slate-100 dark:border-slate-800 hover:border-purple-500 dark:hover:border-purple-500 transition-all duration-300">
                <div class="text-purple-500 text-3xl mb-4"><i class="fas fa-bezier-curve"></i></div>
                <h3 class="text-lg font-bold mb-2">UI Design</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm">Clean execution frameworks leveraging custom Tailwind glassmorphism design styles.</p>
            </div>
            <div class="p-6 rounded-2xl bg-white dark:bg-darkCard shadow-md border border-slate-100 dark:border-slate-800 hover:border-emerald-500 dark:hover:border-emerald-500 transition-all duration-300">
                <div class="text-emerald-500 text-3xl mb-4"><i class="fas fa-network-wired"></i></div>
                <h3 class="text-lg font-bold mb-2">API Integration</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm">Synchronous or asynchronous data connections engineered for rapid data mapping routines.</p>
            </div>
        </div>
    </div>
</section>

<?php if(!empty($testimonials)): ?>
<section class="py-20 max-w-4xl mx-auto px-4 overflow-hidden relative">
    <div class="text-center space-y-4 mb-12">
        <h2 class="text-3xl font-bold tracking-tight">Client Testimonials</h2>
        <div class="w-12 h-1 bg-blue-600 mx-auto rounded"></div>
    </div>
    <div class="relative h-64 sm:h-56">
        <?php foreach($testimonials as $index => $testi): ?>
        <div class="testimonial-slide absolute inset-0 transition-all duration-500 opacity-0 transform translate-x-20 pointer-events-none flex flex-col items-center text-center space-y-4" data-index="<?= $index ?>">
            <p class="text-lg italic text-slate-600 dark:text-slate-300 max-w-2xl">"<?= sanitize($testi['feedback']) ?>"</p>
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full overflow-hidden bg-slate-200">
                    <img src="uploads/<?= $testi['image'] ?>" alt="" onerror="this.src='https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100&auto=format&fit=crop&q=60'">
                </div>
                <div class="text-left">
                    <h4 class="font-bold text-sm"><?= sanitize($testi['name']) ?></h4>
                    <span class="text-xs text-slate-400"><?= sanitize($testi['role']) ?> - <?= sanitize($testi['company']) ?></span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="flex justify-center gap-4 mt-6">
        <button id="prev-testi" class="p-2.5 rounded-full border border-slate-300 dark:border-slate-700 hover:bg-blue-600 hover:text-white transition"><i class="fas fa-chevron-left"></i></button>
        <button id="next-testi" class="p-2.5 rounded-full border border-slate-300 dark:border-slate-700 hover:bg-blue-600 hover:text-white transition"><i class="fas fa-chevron-right"></i></button>
    </div>
</section>
<?php endif; ?>

<section id="contact" class="py-20 bg-slate-100/50 dark:bg-slate-900/50">
    <div class="max-w-3xl mx-auto px-4">
        <div class="text-center space-y-4 mb-12">
            <h2 class="text-3xl font-bold tracking-tight">Send A Message</h2>
            <p class="text-slate-400 text-sm">Have an issue or project concept? Let's connect.</p>
        </div>
        <form id="contact-form" action="contact.php" method="POST" class="space-y-6 p-8 rounded-2xl bg-white dark:bg-darkCard shadow-xl border border-slate-100 dark:border-slate-800">
            <div class="grid sm:grid-cols-2 gap-6">
                <div class="space-y-1">
                    <label class="text-xs font-semibold uppercase tracking-wider text-slate-400">Your Name</label>
                    <input type="text" name="name" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-semibold uppercase tracking-wider text-slate-400">Email Address</label>
                    <input type="email" name="email" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div class="space-y-1">
                <label class="text-xs font-semibold uppercase tracking-wider text-slate-400">Subject</label>
                <input type="text" name="subject" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="space-y-1">
                <label class="text-xs font-semibold uppercase tracking-wider text-slate-400">Message</label>
                <textarea name="message" rows="5" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold shadow-lg hover:shadow-blue-500/20 transition flex items-center justify-center gap-2">
                <span id="btn-text">Send Secure Message</span>
                <i id="btn-spinner" class="fas fa-spinner animate-spin hidden"></i>
            </button>
        </form>
    </div>
</section>

<?php include_once 'includes/footer.php'; ?>