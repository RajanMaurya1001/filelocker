<?php
include 'config.php';

// 1. Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Head') {
    header("Location: login.php");
    exit();
}

// 2. INSERT LOGIC
if (isset($_POST['add_member'])) {
    $name     = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $relation = $_POST['relation'];
    $plain_password = $_POST['password'];
    $password = password_hash($plain_password, PASSWORD_DEFAULT);
    $role     = "Member";

    $sql = "INSERT INTO users (full_name, email, password, role, relation) 
            VALUES ('$name', '$email', '$password', '$role', '$relation')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Member successfully added!'); window.location='members.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}

// 3. FETCH LOGIC 
$fetch_sql = "SELECT * FROM users WHERE role = 'Member' ORDER BY id DESC";
$members_result = mysqli_query($conn, $fetch_sql);

include 'layouts/header.php';
?>

<main class="flex-1 h-screen overflow-y-auto bg-gray-50 transition-all duration-300 custom-scroll">
    <div class="p-4 md:p-8 pb-24">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-gray-800">Family Members</h1>
                <p class="text-sm text-gray-500 font-medium">Create and manage accounts for your family</p>
            </div>
            <button onclick="toggleModal()" class="w-full md:w-auto bg-[#3e2723] text-white px-6 py-3 rounded-2xl shadow-lg hover:shadow-xl transition-all flex items-center justify-center gap-2 active:scale-95">
                <i class="fas fa-plus"></i> <span>Create New Member</span>
            </button>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left min-w-[600px]">
                    <thead class="bg-gray-50 text-gray-400 text-[10px] uppercase font-black tracking-widest">
                        <tr>
                            <th class="px-6 py-5">S.No</th>
                            <th class="px-6 py-5">Full Name</th>
                            <th class="px-6 py-5">Email</th>
                            <th class="px-6 py-5">Relation</th>
                            <th class="px-6 py-5 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php
                        $count = 1;
                        while ($row = mysqli_fetch_assoc($members_result)):
                        ?>
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-400"><?php echo $count++; ?></td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-800"><?php echo $row['full_name']; ?></div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo $row['email']; ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 bg-amber-50 text-amber-700 rounded-lg text-[10px] font-black uppercase border border-amber-100">
                                        <?php echo $row['relation']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="javascript:void(0);"
                                            onclick="confirmDelete(<?php echo $row['id']; ?>)"
                                            class="w-9 h-9 flex items-center justify-center bg-red-50 text-red-500 rounded-xl hover:bg-red-500 hover:text-white transition-all">
                                            <i class="fas fa-trash-alt text-sm"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <?php if (mysqli_num_rows($members_result) == 0): ?>
                <div class="p-12 text-center">
                    <p class="text-gray-400 text-sm italic">No family members found. Start by adding one!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<div id="memberModal" class="fixed inset-0 bg-black/60 z-[100] hidden items-center justify-center p-4 backdrop-blur-sm overflow-y-auto">
    <div class="bg-white w-full max-w-md rounded-[2.5rem] shadow-2xl overflow-hidden animate-fade-in my-auto">
        <div class="p-6 md:p-8">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-black text-[#3e2723]">Family Account</h3>
                <button onclick="toggleModal()" class="text-gray-400 hover:text-gray-800"><i class="fas fa-times"></i></button>
            </div>

            <form action="members.php" method="POST" class="space-y-4">
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1 ml-1">Full Name</label>
                    <input type="text" name="full_name" required placeholder="Ex: Rahul Kumar"
                        class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-[#3e2723] outline-none transition-all">
                </div>

                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1 ml-1">Email Address</label>
                    <input type="email" name="email" required placeholder="rahul@mail.com"
                        class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-[#3e2723] outline-none transition-all">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1 ml-1">Relation</label>
                        <select name="relation" required class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-[#3e2723] outline-none appearance-none">
                            <option value="Son">Son</option>
                            <option value="Daughter">Daughter</option>
                            <option value="Wife">Wife</option>
                            <option value="Brother">Brother</option>
                            <option value="Sister">Sister</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1 ml-1">Password</label>
                        <input type="password" name="password" required placeholder="Set Password"
                            class="w-full px-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-[#3e2723] outline-none transition-all">
                    </div>
                </div>

                <div class="pt-6 flex flex-col md:flex-row gap-3">
                    <button type="submit" name="add_member" class="w-full py-4 bg-[#3e2723] text-white rounded-2xl font-bold shadow-lg hover:shadow-xl transition-all order-1 md:order-2">Create Member</button>
                    <button type="button" onclick="toggleModal()" class="w-full py-4 text-gray-400 font-bold order-2 md:order-1">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Fixed scrollbar for a clean look */
    .custom-scroll::-webkit-scrollbar {
        width: 4px;
    }

    .custom-scroll::-webkit-scrollbar-thumb {
        background: #e5e7eb;
        border-radius: 10px;
    }

    html,
    body {
        height: 100%;
        overflow: hidden;
    }

    /* Modal Animation */
    .animate-fade-in {
        animation: fadeIn 0.3s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: scale(0.95);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }
</style>

<script>
    function toggleModal() {
        const modal = document.getElementById('memberModal');
        modal.classList.toggle('hidden');
        modal.classList.toggle('flex');
    }

    function confirmDelete(id) {
        if (confirm("Are you sure? This will remove the member's access permanently.")) {
            window.location.href = "delete_member.php?id=" + id;
        }
    }
</script>

<?php include 'layouts/footer.php'; ?>