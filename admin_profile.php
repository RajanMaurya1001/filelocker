<?php

session_start();
include 'config.php';
// 1. Auth Check (Sirf Head hi dekh sake)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Head') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_msg = "";

// 2. Profile Update Logic
if (isset($_POST['update_admin'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $plain_password = $_POST['password']; // User ne jo naya password likha

    if (!empty($plain_password)) {
        // Password ko HASH karo (Asli password database mein kabhi nahi jayega)
        $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);
        
        // Query mein $hashed_password use karein
        $sql = "UPDATE users SET full_name = '$full_name', password = '$hashed_password' WHERE id = '$user_id'";
    } else {
        // Agar admin password nahi badalna chahta, sirf naam update karo
        $sql = "UPDATE users SET full_name = '$full_name' WHERE id = '$user_id'";
    }
    if (mysqli_query($conn, $sql)) {
        $_SESSION['user_name'] = $full_name;
        $success_msg = "Admin profile updated successfully!";
    }
}

// 3. Stats Fetching (Extra for Admin)
$member_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'Member'"))['total'];
$doc_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM documents"))['total'];

// 4. Fetch Admin Data
$admin_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'"));

include 'layouts/header.php';
?>

<main class="flex-1 h-screen overflow-y-auto bg-gray-50 custom-scroll">
    <div class="p-4 md:p-8 pb-32">

        <div class="max-w-4xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-8">
                <div class="text-center md:text-left">
                    <h1 class="text-3xl font-black text-gray-800">Admin Control Center</h1>
                    <p class="text-sm text-gray-500 font-medium">Manage your administrator account & family overview</p>
                </div>
                <div class="flex gap-3">
                    <div class="bg-white p-3 px-6 rounded-2xl shadow-sm border border-gray-100 text-center">
                        <div class="text-xs font-black text-gray-400 uppercase tracking-widest">Members</div>
                        <div class="text-xl font-black text-[#3e2723]"><?php echo $member_count; ?></div>
                    </div>
                    <div class="bg-white p-3 px-6 rounded-2xl shadow-sm border border-gray-100 text-center">
                        <div class="text-xs font-black text-gray-400 uppercase tracking-widest">Files</div>
                        <div class="text-xl font-black text-blue-600"><?php echo $doc_count; ?></div>
                    </div>
                </div>
            </div>

            <?php if ($success_msg): ?>
                <div class="mb-6 p-4 bg-green-500 text-white rounded-2xl shadow-lg animate-fade-in flex items-center gap-3">
                    <i class="fas fa-check-circle"></i> <?php echo $success_msg; ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <div class="lg:col-span-1">
                    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
                        <div class="h-32 bg-gradient-to-br from-[#3e2723] to-[#5d4037]"></div>
                        <div class="px-6 pb-8 text-center -mt-16">
                            <div class="w-32 h-32 bg-white rounded-full mx-auto p-2 shadow-xl">
                                <div class="w-full h-full bg-gray-100 rounded-full flex items-center justify-center text-4xl font-black text-[#3e2723]">
                                    <?php echo strtoupper(substr($admin_data['full_name'], 0, 1)); ?>
                                </div>
                            </div>
                            <h2 class="text-xl font-black text-gray-800 mt-4"><?php echo $admin_data['full_name']; ?></h2>
                            <p class="text-xs font-bold text-amber-600 uppercase tracking-widest mt-1">Family Head</p>

                            <div class="mt-6 pt-6 border-t border-gray-50 flex flex-col gap-2">
                                <div class="flex justify-between text-xs px-2">
                                    <span class="text-gray-400">Account ID:</span>
                                    <span class="font-bold text-gray-700">#AD-0<?php echo $admin_data['id']; ?></span>
                                </div>
                                <div class="flex justify-between text-xs px-2">
                                    <span class="text-gray-400">Status:</span>
                                    <span class="text-green-500 font-bold uppercase">Super Active</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 p-6 md:p-10">
                        <h3 class="text-lg font-black text-gray-800 mb-8 flex items-center gap-2">
                            <i class="fas fa-cog text-gray-300"></i> Account Settings
                        </h3>

                        <form action="" method="POST" class="space-y-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Full Admin Name</label>
                                    <input type="text" name="full_name" value="<?php echo $admin_data['full_name']; ?>" required
                                        class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-[#3e2723] outline-none font-bold text-gray-700">
                                </div>

                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Admin Email (Login)</label>
                                    <input type="email" value="<?php echo $admin_data['email']; ?>" disabled
                                        class="w-full px-6 py-4 bg-gray-100 border-none rounded-2xl text-gray-400 cursor-not-allowed">
                                    <p class="text-[9px] text-gray-400 mt-2 ml-1">* Security Reason: Admin email cannot be changed from here.</p>
                                </div>

                               <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Master Password</label>
                                   <div class="relative">
                                     <input type="password" name="password" value="" placeholder="Leave blank to keep current password"
                                                   class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-[#3e2723] outline-none font-bold text-gray-700">
                                        <i class="fas fa-shield-alt absolute right-5 top-1/2 -translate-y-1/2 text-gray-200"></i>
                                  </div>
                              </div>
                            </div>

                            <div class="pt-6">
                                <button type="submit" name="update_admin"
                                    class="w-full py-4 bg-[#3e2723] text-white rounded-2xl font-black shadow-xl hover:shadow-2xl transition-all active:scale-95 flex items-center justify-center gap-3">
                                    <i class="fas fa-check-circle"></i> Update Master Profile
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>
</main>

<style>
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