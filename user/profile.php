<?php

session_start();
include '../config.php';
// Auth Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_msg = "";
$error_msg = "";

// UPDATE LOGIC
// UPDATE LOGIC
if (isset($_POST['update_profile'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $plain_pass = $_POST['password']; // User ne jo input mein dala

    if (!empty($plain_pass)) {
        // Agar naya password likha hai, toh use HASH karo
        $hashed_pass = password_hash($plain_pass, PASSWORD_DEFAULT);
        $update_sql = "UPDATE users SET full_name = '$full_name', password = '$hashed_pass' WHERE id = '$user_id'";
    } else {
        // Agar password khali chhoda hai, toh sirf naam update karo (taaki password na badle)
        $update_sql = "UPDATE users SET full_name = '$full_name' WHERE id = '$user_id'";
    }

    if (mysqli_query($conn, $update_sql)) {
        $_SESSION['user_name'] = $full_name;
        $success_msg = "Profile updated successfully!";
        // Data refresh karein taaki UI update ho jaye
        $user_query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
        $user_data = mysqli_fetch_assoc($user_query);
    } else {
        $error_msg = "Error updating profile.";
    }
}

// Fetch Current User Data
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_query);

include 'include/sidebar.php';
?>

<main class="flex-1 h-screen overflow-y-auto bg-gray-50 custom-scroll">
    <div class="p-4 md:p-8 pb-32 flex justify-center">

        <div class="w-full max-w-2xl">
            <div class="mb-8 text-center md:text-left">
                <h1 class="text-3xl font-black text-gray-800">My Profile</h1>
                <p class="text-sm text-gray-500">Manage your personal information and security</p>
            </div>

            <?php if ($success_msg): ?>
                <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-2xl border border-green-200 animate-fade-in flex items-center gap-3">
                    <i class="fas fa-check-circle"></i> <?php echo $success_msg; ?>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden transition-all">
                <div class="bg-[#3e2723] p-10 flex flex-col items-center">
                    <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center text-white text-4xl font-black border-4 border-white/30 mb-4 shadow-2xl">
                        <?php echo strtoupper(substr($user_data['full_name'], 0, 1)); ?>
                    </div>
                    <h2 class="text-xl font-bold text-white"><?php echo $user_data['full_name']; ?></h2>
                    <span class="px-4 py-1 bg-white/10 text-white/70 rounded-full text-[10px] font-black uppercase mt-2 tracking-widest border border-white/10">
                        <?php echo $user_data['role']; ?>
                    </span>
                </div>

                <form action="" method="POST" class="p-6 md:p-10 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Full Name</label>
                            <div class="relative">
                                <i class="fas fa-user absolute left-5 top-1/2 -translate-y-1/2 text-gray-300"></i>
                                <input type="text" name="full_name" value="<?php echo $user_data['full_name']; ?>" required
                                    class="w-full pl-12 pr-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-[#3e2723] outline-none transition-all font-bold text-gray-700">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Email (Login ID)</label>
                            <div class="relative">
                                <i class="fas fa-envelope absolute left-5 top-1/2 -translate-y-1/2 text-gray-200"></i>
                                <input type="email" value="<?php echo $user_data['email']; ?>" disabled
                                    class="w-full pl-12 pr-5 py-4 bg-gray-100 border-none rounded-2xl text-gray-400 cursor-not-allowed font-medium">
                            </div>
                            <p class="text-[9px] text-gray-400 mt-2 ml-1">* Email change karne ke liye Family Head se contact karein.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Relationship</label>
                            <input type="text" value="<?php echo $user_data['relation']; ?>" disabled
                                class="w-full px-5 py-4 bg-gray-100 border-none rounded-2xl text-gray-400 cursor-not-allowed font-medium">
                        </div>

                       <div>
                          <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Account Password</label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-5 top-1/2 -translate-y-1/2 text-gray-300"></i>
                           <input type="password" name="password" value="" placeholder="Leave blank to keep current"
                             class="w-full pl-12 pr-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-[#3e2723] outline-none transition-all font-bold text-gray-700">
                       </div>
                             <p class="text-[9px] text-gray-400 mt-2 ml-1">* Naya password dalne par hi badlega, warna purana hi rahega.</p>
                      </div>
                    </div>

                    <div class="pt-6 border-t border-gray-50">
                        <button type="submit" name="update_profile"
                            class="w-full md:w-auto px-10 py-4 bg-[#3e2723] text-white rounded-2xl font-black shadow-xl hover:shadow-2xl transition-all active:scale-95 flex items-center justify-center gap-3">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-8 p-6 bg-red-50 rounded-[2rem] border border-red-100 flex flex-col md:flex-row items-center justify-between gap-4">
                <div>
                    <h4 class="text-sm font-bold text-red-800">Need help with your account?</h4>
                    <p class="text-xs text-red-600">If you want to delete your account, please ask the Family Head.</p>
                </div>
                <i class="fas fa-shield-alt text-red-200 text-3xl"></i>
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

<?php include 'include/footer.php'; ?>