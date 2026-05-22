<?php
session_start();
include '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// --- ENCRYPTION SETTINGS (Admin panel wali same honi chahiye) ---
$encryption_key = "APKA_SECRET_KEY_YAHAN_LIKHO"; 
$ciphering = "AES-256-CBC";
$iv_length = openssl_cipher_iv_length($ciphering);
$encryption_iv = '1234567891011121'; 

$user_id = $_SESSION['user_id'];
$cat_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;
$cat_name = isset($_GET['name']) ? $_GET['name'] : 'Documents';

// --- 1. SEARCH LOGIC ---
$search_query = "";
if (isset($_POST['search_btn'])) {
    $term = mysqli_real_escape_string($conn, $_POST['search_term']);
    $search_query = " AND d.doc_name LIKE '%$term%' ";
}

// --- 2. UPLOAD & ENCRYPT LOGIC ---
if (isset($_POST['upload_doc'])) {
    $doc_name = mysqli_real_escape_string($conn, $_POST['doc_name']);
    $file_name = $_FILES['file']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $file_size = round($_FILES['file']['size'] / 1024, 2) . " KB";

    // Filename Obfuscation
    $new_file_name = "user_" . $user_id . "_" . md5(time().$file_name) . ".dat";
    $upload_path = "../uploads/" . $new_file_name;

    // File content read karke encrypt karna
    $file_data = file_get_contents($file_tmp);
    $encrypted_data = openssl_encrypt($file_data, $ciphering, $encryption_key, 0, $encryption_iv);

    // Encrypted data ko save karna
    if (file_put_contents($upload_path, $encrypted_data)) {
        $insert_query = "INSERT INTO documents (user_id, category_id, doc_name, file_path, file_type, file_size) 
                         VALUES ('$user_id', '$cat_id', '$doc_name', '$new_file_name', '$file_ext', '$file_size')";
        if (mysqli_query($conn, $insert_query)) {
            echo "<script>alert('Document Secured & Uploaded!'); window.location.href='user_category_details.php?id=$cat_id&name=$cat_name';</script>";
        }
    }
}

// --- 3. DATA FETCH QUERY ---
$query = "SELECT d.*, c.category_name FROM documents d 
          JOIN categories c ON d.category_id = c.id 
          WHERE d.user_id = '$user_id' AND d.category_id = '$cat_id' $search_query 
          ORDER BY d.id DESC";
$result = mysqli_query($conn, $query);

include 'include/sidebar.php';
?>

<div class="flex-1 h-screen overflow-y-auto bg-gray-50 dark:bg-gray-900">
    <div class="p-4 md:p-8 pb-24">
        <div class="mb-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div>
                <nav class="flex mb-2 text-[10px] font-bold uppercase tracking-widest text-gray-400">
                    <a href="index.php" class="hover:text-primary">Locker</a> / <span><?php echo $cat_name; ?></span>
                </nav>
                <h1 class="text-2xl md:text-3xl font-black text-gray-800 dark:text-white"><?php echo $cat_name; ?> Vault</h1>
            </div>

            <div class="flex flex-col md:flex-row gap-4">
                <form action="" method="POST" class="relative w-full md:w-auto">
                    <input type="text" name="search_term" placeholder="Search files..."
                        class="pl-10 pr-4 py-3 border border-gray-200 rounded-2xl outline-none w-full md:w-64 bg-white dark:bg-gray-800 dark:border-gray-700 shadow-sm focus:ring-2 focus:ring-[#3e2723]">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-300"></i>
                    <button type="submit" name="search_btn" class="hidden">Search</button>
                </form>

                <button onclick="document.getElementById('uploadForm').classList.toggle('hidden')"
                    class="bg-[#3e2723] text-white px-6 py-3 rounded-2xl font-bold text-sm shadow-lg hover:bg-black transition-all">
                    <i class="fas fa-plus mr-2"></i> Add New
                </button>
            </div>
        </div>

        <div id="uploadForm" class="hidden mb-10 bg-white dark:bg-gray-800 p-4 md:p-6 rounded-3xl border-2 border-dashed border-gray-200 dark:border-gray-700 animate-fade-in">
            <h3 class="font-bold mb-4 text-gray-700 dark:text-gray-200">Upload to <?php echo $cat_name; ?></h3>
            <form action="" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <input type="text" name="doc_name" placeholder="File Title" required
                    class="p-3 border rounded-xl outline-none dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                <input type="file" name="file" required class="p-2 border rounded-xl bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                <button type="submit" name="upload_doc" class="bg-green-600 text-white font-bold py-3 rounded-xl hover:bg-green-700 transition-colors">
                    Confirm Upload
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
            <?php
            if (mysqli_num_rows($result) > 0):
                while ($row = mysqli_fetch_assoc($result)):
            ?>
                    <div class="bg-white dark:bg-gray-800 rounded-3xl p-4 border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-xl transition-all group relative">
                        <div class="aspect-square mb-4 rounded-2xl bg-gray-50 dark:bg-gray-900 flex items-center justify-center relative overflow-hidden">
                            <?php if (in_array($row['file_type'], ['jpg', 'jpeg', 'png'])): ?>
                                <img src="../view.php?id=<?php echo $row['id']; ?>&action=view" class="w-full h-full object-cover group-hover:scale-110 transition-all duration-500">
                            <?php else: ?>
                                <i class="fas fa-file-pdf text-5xl md:text-6xl text-red-500"></i>
                            <?php endif; ?>

                            <div class="absolute inset-0 bg-[#3e2723]/60 opacity-0 group-hover:opacity-100 md:group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3">
                                <a href="../view.php?id=<?php echo $row['id']; ?>&action=view" target="_blank" class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-[#3e2723]"><i class="fas fa-eye"></i></a>
                                <a href="../view.php?id=<?php echo $row['id']; ?>&action=download" class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-gray-700"><i class="fas fa-download"></i></a>
                            </div>
                        </div>
                        <div class="text-center">
                            <h4 class="font-bold text-gray-800 dark:text-gray-200 text-sm truncate"><?php echo $row['doc_name']; ?></h4>
                            <p class="text-[10px] font-bold text-gray-400 mt-1"><?php echo $row['file_size']; ?> | <?php echo strtoupper($row['file_type']); ?></p>
                        </div>
                    </div>
                <?php
                endwhile;
            else:
                ?>
                <div class="col-span-full py-20 text-center">
                    <div class="w-20 h-20 bg-white dark:bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4 shadow-inner border dark:border-gray-700">
                        <i class="fas fa-folder-open text-3xl text-gray-200"></i>
                    </div>
                    <h3 class="text-gray-400 font-bold italic">No documents found here.</h3>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    /* CSS for fixing scroll behavior */
    html,
    body {
        height: 100%;
        overflow: hidden;
        /* Main body scroll band kiya */
    }

    .animate-fade-in {
        animation: fadeIn 0.3s ease-in;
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

    /* Mobile view specific touch targets */
    @media (max-width: 768px) {
        .group:active .opacity-0 {
            opacity: 1;
        }

        /* Mobile par click karne par overlay dikhega */
    }
</style>

<?php include 'include/footer.php'; ?>