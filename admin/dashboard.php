<?php
include_once '../includes/db.php';
include_once '../includes/auth.php';
protect_page(); // Authentication Guard Check

// Fetch counts for analytical display metrics
$project_count     = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
$skills_count       = $pdo->query("SELECT COUNT(*) FROM skills")->fetchColumn();
$testimonial_count = $pdo->query("SELECT COUNT(*) FROM testimonials")->fetchColumn();
$messages_count    = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();

// Read messages
$messages = $pdo->query("SELECT * FROM contacts ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Workspace Control Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex flex-col">
    <header class="bg-slate-950 border-b border-slate-800 px-8 py-4 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <span class="text-xl font-bold bg-gradient-to-r from-blue-400 to-indigo-500 bg-clip-text text-transparent">Admin Dashboard</span>
            <a href="../index.php" target="_blank" class="text-xs bg-slate-800 px-2.5 py-1 rounded border border-slate-700 text-slate-300 hover:bg-slate-700"><i class="fas fa-external-link-alt"></i> View Site</a>
        </div>
        <div class="flex items-center gap-6">
            <span class="text-sm font-medium text-slate-400"><i class="fas fa-user-shield"></i> <?= $_SESSION['username'] ?></span>
            <a href="logout.php" class="text-sm bg-rose-600/20 hover:bg-rose-600 text-rose-300 px-3 py-1.5 rounded-lg border border-rose-500/30 transition">Disconnect session</a>
        </div>
    </header>

    <main class="flex-grow p-6 md:p-8 max-w-7xl mx-auto w-full grid md:grid-cols-4 gap-6 items-start">
        
        <div class="md:col-span-1 bg-slate-950 p-4 rounded-2xl border border-slate-800 space-y-2">
            <h3 class="text-xs font-bold text-slate-500 uppercase px-3 mb-2 tracking-wider">Collections CRUD Operations</h3>
            <a href="add-project.php" class="block w-full text-left px-3 py-2 rounded-xl text-sm hover:bg-slate-800 text-slate-300 hover:text-white transition"><i class="fas fa-plus text-blue-400 mr-2"></i> Add Project</a>
            <a href="dashboard.php" class="block w-full text-left px-3 py-2 rounded-xl text-sm bg-blue-600 text-white font-medium"><i class="fas fa-envelope text-indigo-400 mr-2"></i> Messages Center</a>
        </div>

        <div class="md:col-span-3 space-y-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="p-5 rounded-2xl bg-slate-950 border border-slate-800">
                    <span class="block text-slate-400 text-xs font-bold uppercase">Total Projects</span>
                    <span class="text-3xl font-extrabold text-blue-400 mt-1 block"><?= $project_count ?></span>
                </div>
                <div class="p-5 rounded-2xl bg-slate-950 border border-slate-800">
                    <span class="block text-slate-400 text-xs font-bold uppercase">Active Skills</span>
                    <span class="text-3xl font-extrabold text-indigo-400 mt-1 block"><?= $skills_count ?></span>
                </div>
                <div class="p-5 rounded-2xl bg-slate-950 border border-slate-800">
                    <span class="block text-slate-400 text-xs font-bold uppercase">Testimonials</span>
                    <span class="text-3xl font-extrabold text-purple-400 mt-1 block"><?= $testimonial_count ?></span>
                </div>
                <div class="p-5 rounded-2xl bg-slate-950 border border-slate-800">
                    <span class="block text-slate-400 text-xs font-bold uppercase">Messages Log</span>
                    <span class="text-3xl font-extrabold text-emerald-400 mt-1 block"><?= $messages_count ?></span>
                </div>
            </div>

            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6">
                <h2 class="text-lg font-bold mb-4 flex items-center gap-2"><i class="fas fa-inbox text-blue-500"></i> Communication Inbound Logs</h2>
                <?php if(empty($messages)): ?>
                    <p class="text-slate-500 text-sm italic">No data transmissions captured in log file queues.</p>
                <?php else: ?>
                    <div class="space-y-4 max-h-[500px] overflow-y-auto pr-2">
                        <?php foreach($messages as $msg): ?>
                            <div class="p-4 rounded-xl bg-slate-900 border border-slate-800 space-y-2">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h4 class="font-bold text-sm text-slate-200"><?= sanitize($msg['subject']) ?></h4>
                                        <span class="text-xs text-slate-400">From: <?= sanitize($msg['name']) ?> (<?= sanitize($msg['email']) ?>)</span>
                                    </div>
                                    <span class="text-[10px] font-mono text-slate-500"><?= $msg['created_at'] ?></span>
                                </div>
                                <p class="text-xs text-slate-400 leading-relaxed bg-slate-950/40 p-3 rounded border border-slate-800/60"><?= nl2br(sanitize($msg['message'])) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>