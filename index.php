<?php
include 'config.php';

// 1. Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Head') {
    header("Location: login.php");
    exit();
}

// --- 1. TOTAL USERS NIKALNE KA SIMPLE TARIKA ---
$user_query = "SELECT COUNT(*) as total FROM users";
$user_result = mysqli_query($conn, $user_query);
$user_data = mysqli_fetch_assoc($user_result);
$total_users = $user_data['total'];

// --- 2. TOTAL DOCUMENTS NIKALNE KA SIMPLE TARIKA ---
$doc_query = "SELECT COUNT(*) as total FROM documents";
$doc_result = mysqli_query($conn, $doc_query);
$doc_data = mysqli_fetch_assoc($doc_result);
$total_docs = $doc_data['total'];

// --- 3. CATEGORY STATS (DigiLocker Style Cards ke liye) ---
$cat_stats_query = "SELECT c.id, c.category_name, c.icon, COUNT(d.id) as total_docs 
                    FROM categories c 
                    LEFT JOIN documents d ON c.id = d.category_id 
                    GROUP BY c.id";
$cat_stats_result = mysqli_query($conn, $cat_stats_query);

// --- 4. RECENT DOCUMENTS (Join ke saath) ---
$list_query = "SELECT documents.*, users.full_name 
               FROM documents 
               INNER JOIN users ON documents.user_id = users.id 
               ORDER BY documents.upload_date DESC 
               LIMIT 6";
$recent_docs = mysqli_query($conn, $list_query);

include 'layouts/header.php';
?>

<main class="flex-1 p-6 overflow-y-auto bg-gray-50 dark:bg-gray-900/50">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between">
                <div class="p-4 rounded-xl bg-amber-50 dark:bg-amber-900/20 text-amber-600">
                    <i class="fas fa-file-alt text-2xl"></i>
                </div>
                <span class="text-xs font-bold text-amber-600 bg-amber-100 px-2 py-1 rounded">DOCS</span>
            </div>
            <div class="mt-4">
                <h2 class="text-gray-500 text-sm font-medium">Total Documents</h2>
                <p class="text-3xl font-bold mt-1 text-gray-800 dark:text-white"><?php echo $total_docs; ?></p>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between">
                <div class="p-4 rounded-xl bg-blue-50 dark:bg-blue-900/20 text-blue-600">
                    <i class="fas fa-users text-2xl"></i>
                </div>
                <span class="text-xs font-bold text-blue-600 bg-blue-100 px-2 py-1 rounded">FAMILY</span>
            </div>
            <div class="mt-4">
                <h2 class="text-gray-500 text-sm font-medium">Total Members</h2>
                <p class="text-3xl font-bold mt-1 text-gray-800 dark:text-white"><?php echo $total_users; ?></p>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between">
                <div class="p-4 rounded-xl bg-green-50 dark:bg-green-900/20 text-green-600">
                    <i class="fas fa-shield-alt text-2xl"></i>
                </div>
                <span class="text-xs font-bold text-green-600 bg-green-100 px-2 py-1 rounded">SECURE</span>
            </div>
            <div class="mt-4">
                <h2 class="text-gray-500 text-sm font-medium">Locker Status</h2>
                <p class="text-3xl font-bold mt-1 text-gray-800 dark:text-white">Active</p>
            </div>
        </div>
    </div>

    <div class="mb-10">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-800 dark:text-white flex items-center gap-2">
                <i class="fas fa-th-large text-[#3e2723]"></i> Browse Categories
            </h3>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            <?php while ($cat = mysqli_fetch_assoc($cat_stats_result)): ?>
                <a href="category_details.php?id=<?php echo $cat['id']; ?>&name=<?php echo urlencode($cat['category_name']); ?>"
                    class="bg-white dark:bg-gray-800 p-5 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md hover:-translate-y-1 transition-all group cursor-pointer text-center block">

                    <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-gray-50 dark:bg-gray-700 flex items-center justify-center group-hover:bg-[#3e2723] transition-colors">
                        <i class="fas <?php echo $cat['icon']; ?> text-2xl text-[#3e2723] group-hover:text-white"></i>
                    </div>

                    <h4 class="font-bold text-sm text-gray-800 dark:text-gray-200"><?php echo $cat['category_name']; ?></h4>

                    <p class="text-[10px] text-gray-400 mt-1 font-bold uppercase">
                        <?php echo $cat['total_docs']; ?> Files
                    </p>
                </a>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="mb-8">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-800 dark:text-white">Recently Uploaded</h3>
            <a href="upload.php" class="text-sm font-bold text-[#3e2723] hover:underline">Manage All</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php while ($row = mysqli_fetch_assoc($recent_docs)): ?>
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-5 border border-gray-100 dark:border-gray-700 flex items-center justify-between shadow-sm relative group hover:border-amber-200 transition-all">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-900/20 flex items-center justify-center text-amber-600">
                            <i class="fas <?php echo ($row['file_type'] == 'pdf') ? 'fa-file-pdf' : 'fa-file-image'; ?> text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 dark:text-gray-100 text-sm truncate w-32 md:w-40">
                                <?php echo $row['doc_name']; ?>
                            </h4>
                            <p class="text-[10px] text-gray-400 font-bold uppercase">
                                <?php echo $row['full_name']; ?> • <?php echo $row['file_size']; ?>
                            </p>
                        </div>
                    </div>

                    <div class="relative dropdown">
                        <button class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-full transition-colors focus:outline-none">
                            <i class="fas fa-ellipsis-v text-gray-400"></i>
                        </button>

                        <div class="absolute right-0 top-10 w-36 bg-white dark:bg-gray-800 shadow-xl border border-gray-100 dark:border-gray-700 rounded-2xl py-2 z-50 hidden group-hover:block animate-fade-in">
                            <a href="view.php?id=<?php echo $row['id']; ?>&action=view" target="_blank" target="_blank" class="flex items-center px-4 py-2 text-xs text-blue-600 font-bold hover:bg-gray-50">
                                <i class="fas fa-eye mr-2"></i> View File
                            </a>
                            <a href="view.php?id=<?php echo $row['id']; ?>&action=download" class="flex items-center px-4 py-2 text-xs text-gray-700 dark:text-gray-300 font-bold hover:bg-gray-50">
                                <i class="fas fa-download mr-2"></i> Download
                            </a>
                            <div class="border-t my-1"></div>
                            <p class="px-4 py-1 text-[9px] text-gray-400 italic">Added: <?php echo date('d M Y', strtotime($row['upload_date'])); ?></p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <?php if (mysqli_num_rows($recent_docs) == 0): ?>
            <div class="text-center py-20 bg-white rounded-3xl border border-dashed">
                <i class="fas fa-folder-open text-4xl text-gray-200 mb-3"></i>
                <p class="text-gray-400">No documents found in your locker.</p>
            </div>
        <?php endif; ?>
    </div>

</main>

<style>
    .animate-fade-in {
        animation: fadeIn 0.2s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<?php
include 'layouts/footer.php';
?>