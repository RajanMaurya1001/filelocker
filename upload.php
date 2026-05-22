<?php
// ... (Aapka purana PHP logic bilkul same rahega upar wala)
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Head') {
    header("Location: login.php");
    exit();
}

// --- ENCRYPTION SETTINGS ---
$encryption_key = "APKA_SECRET_KEY_YAHAN_LIKHO"; // Ise badal dena aur yaad rakhna
$ciphering = "AES-256-CBC";
$iv_length = openssl_cipher_iv_length($ciphering);
$encryption_iv = '1234567891011121'; // Ye 16 characters ka hona chahiye

// DELETE LOGIC
if (isset($_GET['delete_doc_id'])) {
    $doc_id = $_GET['delete_doc_id'];
    $file_res = mysqli_query($conn, "SELECT file_path FROM documents WHERE id = '$doc_id'");
    $file_data = mysqli_fetch_assoc($file_res);
    if ($file_data) {
        @unlink("uploads/" . $file_data['file_path']);
        mysqli_query($conn, "DELETE FROM documents WHERE id = '$doc_id'");
        echo "<script>alert('Document Deleted!'); window.location='upload.php';</script>";
    }
}

// UPLOAD & ENCRYPT LOGIC
if (isset($_POST['upload_btn'])) {
    $user_id = $_POST['user_id'];
    $category_id = $_POST['category_id'];
    $doc_name = mysqli_real_escape_string($conn, $_POST['doc_name']);
    
    $file_name = $_FILES['my_file']['name'];
    $file_tmp = $_FILES['my_file']['tmp_name'];
    $file_size = round($_FILES['my_file']['size'] / 1024, 2) . " KB";
    $extension = pathinfo($file_name, PATHINFO_EXTENSION);

    // 1. Filename Obfuscation (Hash name)
    $new_file_name = md5(time() . $file_name) . ".dat"; 

    // 2. Encryption Process
    $file_data = file_get_contents($file_tmp);
    $encrypted_data = openssl_encrypt($file_data, $ciphering, $encryption_key, 0, $encryption_iv);

    // 3. Save Encrypted Content
    if (file_put_contents("uploads/" . $new_file_name, $encrypted_data)) {
        $sql = "INSERT INTO documents (user_id, category_id, doc_name, file_path, file_type, file_size) 
                VALUES ('$user_id', '$category_id', '$doc_name', '$new_file_name', '$extension', '$file_size')";
        mysqli_query($conn, $sql);
        echo "<script>alert('Uploaded and Encrypted!'); window.location='upload.php';</script>";
    } else {
        echo "<script>alert('Upload Failed!');</script>";
    }
}

$members = mysqli_query($conn, "SELECT id, full_name FROM users WHERE role = 'Member'");
$categories = mysqli_query($conn, "SELECT * FROM categories");
$docs = mysqli_query($conn, "SELECT d.*, u.full_name, c.category_name FROM documents d JOIN users u ON d.user_id = u.id JOIN categories c ON d.category_id = c.id ORDER BY d.id DESC");

include 'layouts/header.php';
?>

<main class="flex-1 h-screen overflow-y-auto bg-gray-50 transition-all duration-300">
    <div class="p-4 md:p-6 pb-24">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">All Documents</h1>
                <p class="text-sm text-gray-500">Manage all family uploaded files</p>
            </div>
            <button onclick="toggleUploadModal()" class="w-full md:w-auto bg-[#3e2723] text-white px-5 py-3 rounded-xl shadow-lg flex items-center justify-center gap-2 hover:bg-opacity-90">
                <i class="fas fa-upload"></i> Upload Document
            </button>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left min-w-[600px]">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold">
                        <tr>
                            <th class="px-6 py-4">Title</th>
                            <th class="px-6 py-4">Member</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Size/Type</th>
                            <th class="px-6 py-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php while ($row = mysqli_fetch_assoc($docs)): ?>
                            <tr class="hover:bg-gray-50 transition-all">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-800 truncate w-32 md:w-auto"><?php echo $row['doc_name']; ?></div>
                                    <div class="text-[10px] text-gray-400"><?php echo $row['upload_date']; ?></div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo $row['full_name']; ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 bg-blue-50 text-blue-600 rounded text-[10px] font-bold uppercase">
                                        <?php echo $row['category_name']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500">
                                    <?php echo $row['file_size']; ?> | <span class="uppercase"><?php echo $row['file_type']; ?></span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-4">
                                        <a href="view.php?id=<?php echo $row['id']; ?>&action=view" target="_blank" class="text-blue-500 hover:text-blue-700 p-2">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="javascript:void(0)" onclick="confirmDelete(<?php echo $row['id']; ?>)" class="text-red-400 hover:text-red-600 p-2">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        <?php if (mysqli_num_rows($docs) == 0) echo "<tr><td colspan='5' class='p-10 text-center text-gray-400'>No documents found.</td></tr>"; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<div id="uploadModal" class="fixed inset-0 bg-black/60 z-[100] hidden items-center justify-center p-4 backdrop-blur-sm overflow-y-auto">
    <div class="bg-white w-full max-w-xl rounded-3xl shadow-2xl overflow-hidden animate-fade-in my-auto">
        <div class="p-6 border-b flex justify-between items-center bg-gray-50/50">
            <h3 class="text-xl font-bold text-[#3e2723]">Upload New Document</h3>
            <button onclick="toggleUploadModal()" class="text-gray-400 hover:text-gray-800"><i class="fas fa-times"></i></button>
        </div>

        <form action="upload.php" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">For Member</label>
                    <select name="user_id" required class="w-full px-4 py-2.5 border rounded-xl focus:ring-2 focus:ring-primary outline-none">
                        <option value="">Select Member</option>
                        <?php
                        mysqli_data_seek($members, 0);
                        while ($u = mysqli_fetch_assoc($members)) {
                            echo "<option value='{$u['id']}'>{$u['full_name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1 uppercase">Doc Title</label>
                    <input type="text" name="doc_name" required placeholder="e.g. Aadhar Card" class="w-full px-4 py-2.5 border rounded-xl focus:ring-2 focus:ring-primary outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 mb-2 uppercase text-center">Select Category</label>
                <div class="grid grid-cols-3 gap-2">
                    <?php
                    mysqli_data_seek($categories, 0);
                    while ($c = mysqli_fetch_assoc($categories)) { ?>
                        <label class="cursor-pointer">
                            <input type="radio" name="category_id" value="<?php echo $c['id']; ?>" class="hidden peer" required>
                            <div class="p-2 border rounded-xl text-center peer-checked:bg-[#3e2723] peer-checked:text-white hover:bg-gray-50 transition-all">
                                <i class="fas <?php echo $c['icon']; ?> text-sm block mb-1"></i>
                                <span class="text-[9px] font-bold uppercase"><?php echo $c['category_name']; ?></span>
                            </div>
                        </label>
                    <?php } ?>
                </div>
            </div>

            <div class="relative">
                <input type="file" name="my_file" id="file_input" required class="hidden" onchange="updateFileName()">
                <label for="file_input" class="flex flex-col items-center justify-center border-2 border-dashed border-gray-200 rounded-2xl p-6 cursor-pointer hover:border-primary bg-gray-50/50 transition-all">
                    <i class="fas fa-cloud-upload-alt text-2xl text-[#3e2723] mb-2" id="up_icon"></i>
                    <p class="text-sm text-gray-500 font-medium" id="file_text">Select PDF or Image</p>
                </label>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="button" onclick="toggleUploadModal()" class="flex-1 py-3 border rounded-xl text-gray-600 font-bold">Cancel</button>
                <button type="submit" name="upload_btn" class="flex-1 py-3 bg-[#3e2723] text-white rounded-xl font-bold shadow-lg">Start Upload</button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Fixed scroll behavior */
    html,
    body {
        height: 100%;
        overflow: hidden;
    }

    .overflow-y-auto::-webkit-scrollbar {
        width: 4px;
    }

    .overflow-y-auto::-webkit-scrollbar-thumb {
        background: #e5e7eb;
        border-radius: 10px;
    }
</style>

<script>
    function toggleUploadModal() {
        const m = document.getElementById('uploadModal');
        m.classList.toggle('hidden');
        m.classList.toggle('flex');
    }

    function updateFileName() {
        const input = document.getElementById('file_input');
        const text = document.getElementById('file_text');
        if (input.files.length > 0) {
            text.innerText = input.files[0].name;
            text.style.color = "#3e2723";
        }
    }

    function confirmDelete(id) {
        if (confirm('Are you sure you want to delete this document? File will be removed from server too.')) {
            window.location.href = "upload.php?delete_doc_id=" + id;
        }
    }
</script>

<?php include 'layouts/footer.php'; ?>