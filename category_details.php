<?php
include 'config.php';

// 1. Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Head') {
    header("Location: login.php");
    exit();
}

// 2. Category Info lena URL se
$cat_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;
$cat_name = isset($_GET['name']) ? $_GET['name'] : 'Documents';

// 3. Search Filter
$search = "";
if (isset($_POST['search_term'])) {
    $term = mysqli_real_escape_string($conn, $_POST['search_term']);
    $search = " AND (d.doc_name LIKE '%$term%' OR u.full_name LIKE '%$term%') ";
}

// 4. Documents Fetch
$query = "SELECT d.*, u.full_name 
          FROM documents d 
          JOIN users u ON d.user_id = u.id 
          WHERE d.category_id = '$cat_id' $search
          ORDER BY d.id DESC";
$result = mysqli_query($conn, $query);

include 'layouts/header.php';
?>

<main class="flex-1 h-screen overflow-y-auto bg-gray-50 transition-all duration-300 custom-scroll">
    <div class="p-4 md:p-8 pb-32">
        <div class="mb-8">
            <nav class="flex mb-2 text-[10px] font-black uppercase tracking-widest text-gray-400">
                <a href="dashboard.php" class="hover:text-[#3e2723]">Dashboard</a>
                <span class="mx-2">/</span>
                <span class="text-[#3e2723]"><?php echo $cat_name; ?></span>
            </nav>

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <h1 class="text-3xl font-black text-gray-800"><?php echo $cat_name; ?> Locker</h1>
                    <p class="text-sm text-gray-500 font-medium">Viewing all files in this category</p>
                </div>

                <form action="" method="POST" class="relative w-full md:w-80">
                    <input type="text" name="search_term" value="<?php echo isset($_POST['search_term']) ? $_POST['search_term'] : ''; ?>"
                        placeholder="Search file or member..."
                        class="w-full pl-12 pr-4 py-3.5 bg-white border-none rounded-2xl shadow-sm focus:ring-2 focus:ring-[#3e2723] outline-none transition-all">
                    <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="bg-white rounded-[2rem] p-4 border border-gray-100 shadow-sm hover:shadow-xl transition-all relative group overflow-hidden animate-fade-in">

                    <div class="aspect-[4/3] mb-4 rounded-[1.5rem] bg-gray-50 flex items-center justify-center relative overflow-hidden border border-gray-50">
                        <?php if (in_array(strtolower($row['file_type']), ['jpg', 'jpeg', 'png'])): ?>
                            <img src="view.php?id=<?php echo $row['id']; ?>&action=view" class="w-full h-full object-cover opacity-90 group-hover:scale-110 transition-transform duration-700">
                        <?php else: ?>
                            <div class="text-center">
                                <i class="fas fa-file-pdf text-6xl text-red-400"></i>
                                <p class="text-[10px] font-black text-gray-400 mt-2 uppercase tracking-tighter">PDF Document</p>
                            </div>
                        <?php endif; ?>

                        <div class="absolute inset-0 bg-[#3e2723]/60 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center gap-3 backdrop-blur-[2px]">
                            <a href="view.php?id=<?php echo $row['id']; ?>&action=view" target="_blank" class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-[#3e2723] hover:scale-110 transition-all shadow-xl">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="view.php?id=<?php echo $row['id']; ?>&action=download" class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-gray-700 hover:scale-110 transition-all shadow-xl">
                                <i class="fas fa-download"></i>
                            </a>
                        </div>
                    </div>

                    <div class="px-2 pb-2">
                        <h4 class="font-bold text-gray-800 truncate text-sm"><?php echo $row['doc_name']; ?></h4>
                        <div class="flex items-center justify-between mt-2">
                            <span class="text-[9px] font-black bg-gray-100 text-gray-500 px-2 py-1 rounded-md uppercase tracking-tighter">
                                <?php echo $row['full_name']; ?>
                            </span>
                            <span class="text-[10px] text-gray-300 font-medium">
                                <?php echo date('d M', strtotime($row['upload_date'])); ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <?php if (mysqli_num_rows($result) == 0): ?>
            <div class="py-24 text-center animate-fade-in">
                <div class="bg-white inline-block p-12 rounded-[3rem] shadow-inner mb-6">
                    <i class="fas fa-folder-open text-7xl text-gray-100"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-400">No documents found</h3>
                <p class="text-gray-400 text-sm mt-1">Try searching with a different name or upload new files.</p>
                <a href="upload.php" class="mt-6 inline-block bg-[#3e2723] text-white px-8 py-3 rounded-2xl font-bold shadow-lg">Upload Now</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<style>
    /* Global scroll fix */
    html,
    body {
        height: 100%;
        overflow: hidden;
    }

    .custom-scroll::-webkit-scrollbar {
        width: 5px;
    }

    .custom-scroll::-webkit-scrollbar-thumb {
        background: #e5e7eb;
        border-radius: 10px;
    }

    .animate-fade-in {
        animation: fadeIn 0.4s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<?php include 'layouts/footer.php'; ?>