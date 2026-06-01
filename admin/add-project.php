<?php
include_once '../includes/db.php';
include_once '../includes/auth.php';
protect_page();

$notification = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $tech_stack  = sanitize($_POST['tech_stack'] ?? '');
    $github_link = sanitize($_POST['github_link'] ?? '');
    $live_link   = sanitize($_POST['live_link'] ?? '');
    $category    = sanitize($_POST['category'] ?? 'Frontend');

    // Handle Secure File Upload Processing
    $image_name = $_FILES['image']['name'] ?? '';
    $image_tmp  = $_FILES['image']['tmp_name'] ?? '';
    $upload_dir = "../uploads/";

    if(!empty($title) && !empty($description) && !empty($image_name)) {
        $file_ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
        $allowed_exts = ['jpg', 'jpeg', 'png', 'webp', 'svg'];

        if(in_array($file_ext, $allowed_exts)) {
            // Generate unique name to prevent collisions and execution overrides
            $secure_filename = uniqid('PROJ_') . '.' . $file_ext;
            $target_path = $upload_dir . $secure_filename;

            if(move_uploaded_file($image_tmp, $target_path)) {
                try {
                    $stmt = $pdo->prepare("INSERT INTO projects (title, description, image, tech_stack, github_link, live_link, category) VALUES (:title, :description, :image, :tech, :git, :live, :cat)");
                    $stmt->execute([
                        ':title' => $title,
                        ':description' => $description,
                        ':image' => $secure_filename,
                        ':tech' => $tech_stack,
                        ':git' => $github_link,
                        ':live' => $live_link,
                        ':cat' => $category
                    ]);
                    $notification = "<p class='text-emerald-400'>Project record synchronized safely.</p>";
                } catch (\PDOException $e) {
                    $notification = "<p class='text-rose-400'>Database registration error.</p>";
                }
            } else {
                $notification = "<p class='text-rose-400'>Local file system storage fault.</p>";
            }
        } else {
            $notification = "<p class='text-rose-400'>Invalid extension vector configuration.</p>";
        }
    } else {
        $notification = "<p class='text-rose-400'>Required metadata fields cannot be null.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Create Project Entry</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen p-8">
    <div class="max-w-2xl mx-auto bg-slate-950 border border-slate-800 p-8 rounded-2xl shadow-xl">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-xl font-bold">Add Dynamic Project Record</h1>
            <a href="dashboard.php" class="text-sm text-slate-400 hover:text-white"><i class="fas fa-arrow-left"></i> Workspace Hub</a>
        </div>
        
        <?= $notification ?>

        <form action="add-project.php" method="POST" enctype="multipart/form-data" class="space-y-4 mt-4">
            <div>
                <label class="block text-xs uppercase tracking-wider font-bold text-slate-400 mb-1">Project Name/Title</label>
                <input type="text" name="title" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2 focus:outline-none focus:border-blue-500 text-sm">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider font-bold text-slate-400 mb-1">Description</label>
                <textarea name="description" rows="4" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2 focus:outline-none focus:border-blue-500 text-sm"></textarea>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider font-bold text-slate-400 mb-1">Category Domain</label>
                    <select name="category" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2 focus:outline-none focus:border-blue-500 text-sm text-slate-300">
                        <option value="Frontend">Frontend Development</option>
                        <option value="Backend">Backend Frameworks</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider font-bold text-slate-400 mb-1">Image Presentation File</label>
                    <input type="file" name="image" required class="w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700">
                </div>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider font-bold text-slate-400 mb-1">Tech Stack Tags (Comma separated)</label>
                <input type="text" name="tech_stack" placeholder="PHP, MySQL, Tailwind" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2 focus:outline-none focus:border-blue-500 text-sm">
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider font-bold text-slate-400 mb-1">GitHub Endpoint Link</label>
                    <input type="url" name="github_link" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2 focus:outline-none focus:border-blue-500 text-sm">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider font-bold text-slate-400 mb-1">Live Deployment URI</label>
                    <input type="url" name="live_link" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2 focus:outline-none focus:border-blue-500 text-sm">
                </div>
            </div>
            <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 rounded-xl text-sm font-bold transition shadow-lg mt-2">Publish Metadata Layer</button>
        </form>
    </div>
</body>
</html>