<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: index.php');
    exit;
}

require_once 'config.php';

// Count total employees
 $stmt = $pdo->query("SELECT COUNT(*) as total FROM pegawai");
 $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Count active employees
 $stmt = $pdo->query("SELECT COUNT(*) as active FROM pegawai WHERE status = 'Aktif'");
 $active = $stmt->fetch(PDO::FETCH_ASSOC)['active'];

// Count on leave employees
 $stmt = $pdo->query("SELECT COUNT(*) as cuti FROM pegawai WHERE status = 'Cuti'");
 $cuti = $stmt->fetch(PDO::FETCH_ASSOC)['cuti'];

// Count inactive employees
 $stmt = $pdo->query("SELECT COUNT(*) as nonaktif FROM pegawai WHERE status = 'Non-Aktif'");
 $nonaktif = $stmt->fetch(PDO::FETCH_ASSOC)['nonaktif'];

// Get recent activities (last 5 employees added)
 $stmt = $pdo->query("SELECT nama, jabatan, created_at FROM pegawai ORDER BY created_at DESC LIMIT 5");
 $recentActivities = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Manajemen Pegawai</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            transition: all 0.3s ease;
        }
        .sidebar.collapsed {
            width: 4rem;
        }
        .content {
            transition: all 0.3s ease;
        }
        .stat-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Sidebar -->
    <div id="sidebar" class="sidebar fixed left-0 top-0 h-full w-64 bg-purple-800 text-white z-50">
        <div class="p-6">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold">Sistem Pegawai</h2>
                <button id="toggleSidebar" class="text-white hover:bg-purple-700 p-2 rounded">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            
            <nav>
                <a href="dashboard.php" class="flex items-center space-x-3 p-3 bg-purple-700 rounded-lg mb-2">
                    <i class="fas fa-home"></i>
                    <span class="sidebar-text">Dashboard</span>
                </a>
                <a href="pegawai.php" class="flex items-center space-x-3 p-3 hover:bg-purple-700 rounded-lg mb-2">
                    <i class="fas fa-users"></i>
                    <span class="sidebar-text">Data Pegawai</span>
                </a>
                <a href="tambah_pegawai.php" class="flex items-center space-x-3 p-3 hover:bg-purple-700 rounded-lg mb-2">
                    <i class="fas fa-user-plus"></i>
                    <span class="sidebar-text">Tambah Pegawai</span>
                </a>
                <a href="index.php" onclick="logout()" class="flex items-center space-x-3 p-3 hover:bg-purple-700 rounded-lg mt-8">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="sidebar-text">Logout</span>
                </a>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content ml-64">
        <!-- Header -->
        <header class="bg-white shadow-sm p-4">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
                    <p class="text-gray-600">Selamat datang kembali, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600">Admin</span>
                    <img src="https://picsum.photos/seed/admin/40/40.jpg" alt="Profile" class="w-10 h-10 rounded-full">
                </div>
            </div>
        </header>

        <!-- Stats Cards -->
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="stat-card bg-white rounded-lg shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm">Total Pegawai</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo $total; ?></p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i class="fas fa-users text-blue-600 text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-lg shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm">Aktif</p>
                            <p class="text-3xl font-bold text-green-600 mt-2"><?php echo $active; ?></p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full">
                            <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-lg shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm">Cuti</p>
                            <p class="text-3xl font-bold text-yellow-600 mt-2"><?php echo $cuti; ?></p>
                        </div>
                        <div class="bg-yellow-100 p-3 rounded-full">
                            <i class="fas fa-calendar-alt text-yellow-600 text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card bg-white rounded-lg shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm">Non-Aktif</p>
                            <p class="text-3xl font-bold text-red-600 mt-2"><?php echo $nonaktif; ?></p>
                        </div>
                        <div class="bg-red-100 p-3 rounded-full">
                            <i class="fas fa-user-times text-red-600 text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Aktivitas Terbaru</h3>
                <div class="space-y-4">
                    <?php foreach ($recentActivities as $activity): ?>
                        <div class="flex items-center space-x-4 p-3 hover:bg-gray-50 rounded-lg">
                            <div class="bg-blue-100 p-2 rounded-full">
                                <i class="fas fa-user-plus text-blue-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold"><?php echo htmlspecialchars($activity['nama']); ?></p>
                                <p class="text-sm text-gray-600"><?php echo htmlspecialchars($activity['jabatan']); ?> - <?php echo date('d M Y H:i', strtotime($activity['created_at'])); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle sidebar
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const content = document.querySelector('.content');
            const sidebarTexts = document.querySelectorAll('.sidebar-text');
            
            sidebar.classList.toggle('collapsed');
            
            if (sidebar.classList.contains('collapsed')) {
                content.classList.remove('ml-64');
                content.classList.add('ml-16');
                sidebarTexts.forEach(text => text.style.display = 'none');
            } else {
                content.classList.remove('ml-16');
                content.classList.add('ml-64');
                sidebarTexts.forEach(text => text.style.display = 'block');
            }
        });

        // Logout function
        function logout() {
            if (confirm('Apakah Anda yakin ingin logout?')) {
                window.location.href = 'index.php';
            }
        }
    </script>
</body>
</html>