<?php
session_start();
include '../config.php';

// Auth Check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// 1. Query for Category Stats
$cat_stats_query = "SELECT c.id, c.category_name, c.icon, COUNT(d.id) as total_docs 
                    FROM categories c 
                    LEFT JOIN documents d ON c.id = d.category_id AND d.user_id = '$user_id'
                    GROUP BY c.id";
$cat_stats_result = mysqli_query($conn, $cat_stats_query);

// 2. Query for Recent Files
$recent_query = "SELECT d.*, c.category_name 
                 FROM documents d 
                 JOIN categories c ON d.category_id = c.id 
                 WHERE d.user_id = '$user_id' 
                 ORDER BY d.id DESC LIMIT 4";
$recent_docs = mysqli_query($conn, $recent_query);

include 'include/sidebar.php';
?>

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<main class="flex-1 h-screen overflow-y-auto bg-gray-50 dark:bg-gray-900/50 transition-all duration-300 custom-scroll">
    <div class="p-4 md:p-8 pb-24">

        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-black text-gray-800 dark:text-white leading-tight">Namaste, <?php echo $user_name; ?>! 🙏</h1>
                <p class="text-sm text-gray-500 font-medium italic">Aapke sabhi documents surakshit hain.</p>
            </div>
            <div class="inline-block w-fit">
                <span class="px-4 py-2 bg-green-100 text-green-700 rounded-full text-[10px] font-bold uppercase tracking-widest shadow-sm border border-green-200">
                    <i class="fas fa-check-circle mr-1"></i> Verified Account
                </span>
            </div>
        </div>

        <div class="mb-10">
            <h3 class="text-sm font-black text-gray-400 dark:text-gray-500 mb-6 uppercase tracking-[0.2em] flex items-center gap-2">
                <i class="fas fa-th-large text-[#3e2723]"></i> Browse My Locker
            </h3>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 md:gap-4">
                <?php while ($cat = mysqli_fetch_assoc($cat_stats_result)): ?>
                    <a href="user_category_details.php?id=<?php echo $cat['id']; ?>&name=<?php echo urlencode($cat['category_name']); ?>"
                        class="bg-white dark:bg-gray-800 p-4 md:p-5 rounded-[2rem] shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-xl hover:-translate-y-1 transition-all group text-center block">

                        <div class="w-12 h-12 md:w-14 md:h-14 mx-auto mb-3 rounded-2xl bg-gray-50 dark:bg-gray-700 flex items-center justify-center group-hover:bg-[#3e2723] transition-colors shadow-inner">
                            <i class="fas <?php echo $cat['icon']; ?> text-xl md:text-2xl text-[#3e2723] group-hover:text-white"></i>
                        </div>

                        <h4 class="font-bold text-[11px] md:text-xs text-gray-800 dark:text-gray-200 truncate"><?php echo $cat['category_name']; ?></h4>

                        <p class="text-[9px] text-gray-400 mt-1 font-bold uppercase">
                            <?php echo $cat['total_docs']; ?> Items
                        </p>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="mb-8">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-sm font-black text-gray-400 dark:text-gray-500 uppercase tracking-[0.2em]">Recently Added</h3>
                <a href="#" class="text-[10px] font-bold text-[#3e2723] dark:text-amber-500 uppercase hover:underline tracking-tighter">View All Files</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">
                <?php while ($row = mysqli_fetch_assoc($recent_docs)): ?>
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 border border-gray-50 dark:border-gray-700 flex items-center justify-between shadow-sm hover:border-amber-200 transition-all">
                        <div class="flex items-center gap-3 md:gap-4 truncate">
                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-amber-50 dark:bg-amber-900/20 flex items-center justify-center text-amber-600 shrink-0">
                                <i class="fas <?php echo ($row['file_type'] == 'pdf') ? 'fa-file-pdf' : 'fa-file-image'; ?> text-lg md:text-xl"></i>
                            </div>
                            <div class="truncate">
                                <h4 class="font-bold text-gray-800 dark:text-gray-200 text-xs md:text-sm truncate"><?php echo $row['doc_name']; ?></h4>
                                <p class="text-[9px] text-gray-400 font-bold uppercase truncate">
                                    <?php echo $row['category_name']; ?> • <?php echo ($row['file_size'] ?? 'KB'); ?>
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-2 shrink-0">
                            <a href="../view.php?id=<?php echo $row['id']; ?>&action=view" target="_blank" class="w-8 h-8 md:w-9 md:h-9 flex items-center justify-center bg-blue-50 dark:bg-blue-900/30 text-blue-600 rounded-full hover:bg-blue-600 hover:text-white transition-all">
                                <i class="fas fa-eye text-xs"></i>
                            </a>
                            <a href="../view.php?id=<?php echo $row['id']; ?>&action=download" class="w-8 h-8 md:w-9 md:h-9 flex items-center justify-center bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-full hover:bg-gray-200 dark:hover:bg-gray-600 transition-all">
                                <i class="fas fa-download text-xs"></i>
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <?php if (mysqli_num_rows($recent_docs) == 0): ?>
                <div class="text-center py-12 bg-white dark:bg-gray-800 rounded-[2rem] border-2 border-dashed border-gray-100 dark:border-gray-700">
                    <i class="fas fa-folder-open text-3xl text-gray-200 mb-2 block"></i>
                    <p class="text-gray-400 text-sm font-medium">Koi documents nahi hain.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Check local storage taaki har refresh pe tour na aaye
        const today = new Date().toDateString();
        if (localStorage.getItem('welcome_done') === today) return;

        // A. Multi-Color Patake (Confetti)
        confetti({
            particleCount: 150,
            spread: 70,
            origin: {
                y: 0.6
            },
            colors: ['#ff0000', '#ffd700', '#228b22', '#0000ff', '#ff69b4', '#3e2723']
        });

        // B. Steps Data for Onboarding
        const steps = [{
                title: 'Namaste! 🙏 😍',
                html: '<p class="text-gray-500 font-medium">Family Locker mein aapka swagat hai. <br>Yahan aapka data 100% surakshit hai.</p>',
                btn: 'Next →'
            },
            {
                title: 'Full Security 🔒',
                html: '<p class="text-gray-500 font-medium">Aapki har file fully encrypted hai. <br>Sirf aap hi iske malik hain!</p>',
                btn: 'Next →'
            },
            {
                title: 'All Done! 🚀',
                html: '<p class="text-gray-500 font-medium">Aapka dashboard ready hai. <br>Ab asani se documents manage karein!</p>',
                btn: 'Finish & Explore'
            }
        ];

        let currentStep = 0;

        function showSlide(step) {
            Swal.fire({
                title: steps[step].title,
                html: `
                <div class="mt-4">${steps[step].html}</div>
                <div class="flex justify-center gap-2 mt-8">
                    ${steps.map((_, i) => `<div class="w-2 h-2 rounded-full ${i === step ? 'bg-[#3e2723]' : 'bg-gray-200'}"></div>`).join('')}
                </div>
            `,
                confirmButtonText: steps[step].btn,
                showCancelButton: step === steps.length - 1, // Skip sirf last slide par
                cancelButtonText: 'Skip Tour',
                confirmButtonColor: '#3e2723',
                reverseButtons: true,
                allowOutsideClick: false,
                customClass: {
                    popup: 'rounded-[3rem] p-10 border-none shadow-2xl',
                    confirmButton: 'rounded-2xl px-10 py-4 font-black transition-all hover:scale-105 shadow-lg shadow-amber-900/20'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    if (currentStep < steps.length - 1) {
                        currentStep++;
                        showSlide(currentStep);
                    } else {
                        localStorage.setItem('welcome_done', today);
                    }
                } else {
                    // Agar user ne skip kiya ya finish kiya
                    localStorage.setItem('welcome_done', today);
                }
            });
        }

        // Start Tour after small delay
        setTimeout(() => {
            showSlide(0);
        }, 800);
    });
</script>

<style>
    /* Styling for Scrollbar & Layout */
    html,
    body {
        height: 100%;
        overflow: hidden;
    }

    .custom-scroll::-webkit-scrollbar {
        width: 6px;
    }

    .custom-scroll::-webkit-scrollbar-thumb {
        background: #e5e7eb;
        border-radius: 10px;
    }

    /* SweetAlert Blur Background */
    .swal2-backdrop-show {
        background: rgba(62, 39, 35, 0.4) !important;
        backdrop-filter: blur(10px);
    }

    .swal2-title {
        font-weight: 900 !important;
        color: #3e2723;
    }
</style>

<?php include 'include/footer.php'; ?>