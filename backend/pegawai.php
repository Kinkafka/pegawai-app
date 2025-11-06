<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: index.php');
    exit;
}

require_once 'config.php';

// Search and filter
 $search = isset($_GET['search']) ? $_GET['search'] : '';
 $status = isset($_GET['status']) ? $_GET['status'] : '';

 $sql = "SELECT * FROM pegawai WHERE 1=1";
 $params = [];

if (!empty($search)) {
    $sql .= " AND (nama LIKE :search OR nip LIKE :search OR departemen LIKE :search)";
    $params[':search'] = "%$search%";
}

if (!empty($status)) {
    $sql .= " AND status = :status";
    $params[':status'] = $status;
}

 $sql .= " ORDER BY nama";

 $stmt = $pdo->prepare($sql);
 $stmt->execute($params);
 $pegawai = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pegawai - Sistem Manajemen Pegawai</title>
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
        .table-row:hover {
            background-color: #f9fafb;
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
                <a href="dashboard.php" class="flex items-center space-x-3 p-3 hover:bg-purple-700 rounded-lg mb-2">
                    <i class="fas fa-home"></i>
                    <span class="sidebar-text">Dashboard</span>
                </a>
                <a href="pegawai.php" class="flex items-center space-x-3 p-3 bg-purple-700 rounded-lg mb-2">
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
                    <h1 class="text-2xl font-bold text-gray-800">Data Pegawai</h1>
                    <p class="text-gray-600">Kelola data pegawai perusahaan</p>
                </div>
                <a href="tambah_pegawai.php" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition duration-200">
                    <i class="fas fa-plus mr-2"></i>Tambah Pegawai
                </a>
            </div>
        </header>

        <!-- Search and Filter -->
        <div class="p-6">
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <form method="GET" class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <div class="relative">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                                   class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                   placeholder="Cari nama, NIP, atau departemen...">
                        </div>
                    </div>
                    <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">Semua Status</option>
                        <option value="Aktif" <?php echo $status == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                        <option value="Cuti" <?php echo $status == 'Cuti' ? 'selected' : ''; ?>>Cuti</option>
                        <option value="Non-Aktif" <?php echo $status == 'Non-Aktif' ? 'selected' : ''; ?>>Non-Aktif</option>
                    </select>
                    <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition duration-200">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </form>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIP</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Departemen</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jabatan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="pegawaiTableBody" class="bg-white divide-y divide-gray-200">
                            <?php foreach ($pegawai as $p): ?>
                                <tr class="table-row">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <img src="https://picsum.photos/seed/<?php echo $p['id']; ?>/40/40.jpg" alt="<?php echo $p['nama']; ?>" class="w-10 h-10 rounded-full">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($p['nama']); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($p['nip']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($p['departemen']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($p['jabatan']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                            <?php echo $p['status'] == 'Aktif' ? 'bg-green-100 text-green-800' : 
                                                   ($p['status'] == 'Cuti' ? 'bg-yellow-100 text-yellow-800' : 
                                                   'bg-red-100 text-red-800'); ?>">
                                            <?php echo htmlspecialchars($p['status']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="edit_pegawai.php?id=<?php echo $p['id']; ?>" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="delete_pegawai.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data pegawai ini?')" class="text-red-600 hover:text-red-900">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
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