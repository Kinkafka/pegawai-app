<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: index.php');
    exit;
}

require_once 'config.php';

 $error = '';
 $success = '';

// Get employee ID from URL
 $id = isset($_GET['id']) ? $_GET['id'] : '';

if (empty($id)) {
    header('Location: pegawai.php');
    exit;
}

// Fetch employee data
 $stmt = $pdo->prepare("SELECT * FROM pegawai WHERE id = ?");
 $stmt->execute([$id]);
 $pegawai = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pegawai) {
    header('Location: pegawai.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate required fields
    $required_fields = ['nip', 'nama', 'tanggal_lahir', 'jenis_kelamin', 'departemen', 'jabatan', 'email', 'telepon', 'alamat', 'status', 'tanggal_masuk'];
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            $error = "Semua field harus diisi!";
            break;
        }
    }

    if (empty($error)) {
        try {
            $data = [
                ':nip' => $_POST['nip'],
                ':nama' => $_POST['nama'],
                ':tanggal_lahir' => $_POST['tanggal_lahir'],
                ':jenis_kelamin' => $_POST['jenis_kelamin'],
                ':departemen' => $_POST['departemen'],
                ':jabatan' => $_POST['jabatan'],
                ':email' => $_POST['email'],
                ':telepon' => $_POST['telepon'],
                ':alamat' => $_POST['alamat'],
                ':status' => $_POST['status'],
                ':tanggal_masuk' => $_POST['tanggal_masuk'],
                ':id' => $id
            ];
            
            $sql = "UPDATE pegawai SET 
                    nip = :nip, 
                    nama = :nama, 
                    tanggal_lahir = :tanggal_lahir, 
                    jenis_kelamin = :jenis_kelamin, 
                    departemen = :departemen, 
                    jabatan = :jabatan, 
                    email = :email, 
                    telepon = :telepon, 
                    alamat = :alamat, 
                    status = :status, 
                    tanggal_masuk = :tanggal_masuk 
                    WHERE id = :id";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute($data);
            
            $success = "Data pegawai berhasil diperbarui!";
            header('Location: pegawai.php');
            exit;
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pegawai - Sistem Manajemen Pegawai</title>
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
                    <h1 class="text-2xl font-bold text-gray-800">Edit Pegawai</h1>
                    <p class="text-gray-600">Ubah data pegawai yang dipilih</p>
                </div>
                <a href="pegawai.php" class="text-gray-600 hover:text-gray-800">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </header>

        <!-- Form -->
        <div class="p-6">
            <?php if (!empty($error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                    <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-lg shadow p-6">
                <form method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">NIP *</label>
                            <input type="text" name="nip" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                   value="<?php echo htmlspecialchars($pegawai['nip']); ?>">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                            <input type="text" name="nama" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                   value="<?php echo htmlspecialchars($pegawai['nama']); ?>">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Lahir *</label>
                            <input type="date" name="tanggal_lahir" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                   value="<?php echo htmlspecialchars($pegawai['tanggal_lahir']); ?>">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kelamin *</label>
                            <select name="jenis_kelamin" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <option value="">Pilih jenis kelamin</option>
                                <option value="Laki-laki" <?php echo $pegawai['jenis_kelamin'] == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                                <option value="Perempuan" <?php echo $pegawai['jenis_kelamin'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Departemen *</label>
                            <select name="departemen" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <option value="">Pilih departemen</option>
                                <option value="IT" <?php echo $pegawai['departemen'] == 'IT' ? 'selected' : ''; ?>>IT</option>
                                <option value="HRD" <?php echo $pegawai['departemen'] == 'HRD' ? 'selected' : ''; ?>>HRD</option>
                                <option value="Finance" <?php echo $pegawai['departemen'] == 'Finance' ? 'selected' : ''; ?>>Finance</option>
                                <option value="Marketing" <?php echo $pegawai['departemen'] == 'Marketing' ? 'selected' : ''; ?>>Marketing</option>
                                <option value="Operasional" <?php echo $pegawai['departemen'] == 'Operasional' ? 'selected' : ''; ?>>Operasional</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jabatan *</label>
                            <input type="text" name="jabatan" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                   value="<?php echo htmlspecialchars($pegawai['jabatan']); ?>">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                            <input type="email" name="email" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                   value="<?php echo htmlspecialchars($pegawai['email']); ?>">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">No. Telepon *</label>
                            <input type="tel" name="telepon" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                   value="<?php echo htmlspecialchars($pegawai['telepon']); ?>">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alamat *</label>
                            <textarea name="alamat" required rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"><?php echo htmlspecialchars($pegawai['alamat']); ?></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                            <select name="status" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <option value="">Pilih status</option>
                                <option value="Aktif" <?php echo $pegawai['status'] == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="Cuti" <?php echo $pegawai['status'] == 'Cuti' ? 'selected' : ''; ?>>Cuti</option>
                                <option value="Non-Aktif" <?php echo $pegawai['status'] == 'Non-Aktif' ? 'selected' : ''; ?>>Non-Aktif</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Masuk *</label>
                            <input type="date" name="tanggal_masuk" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                   value="<?php echo htmlspecialchars($pegawai['tanggal_masuk']); ?>">
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 pt-6 border-t">
                        <a href="pegawai.php" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-200">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition duration-200">
                            <i class="fas fa-save mr-2"></i>Update Data
                        </button>
                    </div>
                </form>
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