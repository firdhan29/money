@extends('layouts.app')
@include('components.bottom-nav')

@section('content')
<div class="px-4 py-6 bg-gradient-to-b from-indigo-50 via-white to-white min-h-screen">

    <div class="relative flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Halo, {{ Auth::user()->name }} 👋</h1>
            <p class="text-sm text-gray-500" id="quoteText">"Kelola keuanganmu, jangan biarkan uang mengelolamu."</p>
        </div>
        <div class="relative">
            <button id="avatarButton" class="focus:outline-none">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random&color=fff" alt="Avatar" class="w-12 h-12 rounded-full shadow">
            </button>
            <div id="avatarMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                <a href="{{ route('profile.edit') }}" 
                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                Profile
             </a>
             
             <a href="{{ route('categories.index') }}" 
                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('categories.*') ? 'bg-gray-100 font-semibold' : '' }}">
                Kategori
             </a>
             
             <form method="POST" action="{{ route('logout') }}">
                 @csrf
                 <button type="submit" 
                         class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                     Logout
                 </button>
             </form>
             
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-r from-blue-500 to-indigo-500 text-white p-6 rounded-2xl shadow-lg mb-6 relative">
        <h2 class="text-sm opacity-80">Total Saldo</h2>
        <p id="balanceAmount" class="text-4xl font-bold mt-2 tracking-wide">••••••••</p>

        <button onclick="toggleBalance()" class="absolute top-4 right-4 text-white opacity-70 hover:opacity-100">
            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.478 0-8.268-2.943-9.542-7z"/>
            </svg>
        </button>
    </div>

 <div class="grid grid-cols-2 gap-4 mb-6">
    <!-- Pemasukan -->
    <a href="{{ route('income.index') }}"
       class="block bg-white p-2 rounded-2xl shadow-md flex items-center gap-3 hover:shadow-lg transition cursor-pointer">
      <div class="bg-green-100 p-2 rounded-full">
      </div>
      <div>
        <p class="text-gray-500 text-xs">Pemasukan</p>
        <p class="text-green-600 text-sm font-bold" id="incomeAmount">••••••••</p>
      </div>
    </a>
  
    <!-- Pengeluaran -->
    <a href="{{ route('expense.index') }}"
       class="block bg-white p-2 rounded-2xl shadow-md flex items-center gap-3 hover:shadow-lg transition cursor-pointer">
      <div class="bg-red-100 p-2 rounded-full">
      </div>
      <div>
        <p class="text-gray-500 text-xs">Pengeluaran</p>
        <p class="text-red-500 text-sm font-bold" id="expenseAmount">••••••••</p>
      </div>
    </a>
  </div>
    
    <!-- Chart Ringkasan -->
    <div class="bg-white p-4 rounded-2xl shadow-md mb-6">
        <canvas id="summaryChart" height="120"></canvas>
    </div>

    <!-- Transaksi Terakhir -->
    <h4 class="text-lg font-semibold text-gray-700 mb-3">Transaksi Terakhir</h4>

    <!-- Form Filter (Tersembunyi) -->
    <form method="GET" action="{{ route('dashboard') }}" class="filter-container bg-white p-4 rounded-xl shadow space-y-3 mt-4" id="filterForm" style="display: none;">
        <div class="space-y-2">
            <label class="text-sm text-gray-600">Dari</label>
            <input type="date" name="from_date" value="{{ request('from_date') }}" class="w-full px-3 py-2 border rounded-lg text-sm">
            <br><br>
            <label class="text-sm text-gray-600">Sampai</label>
            <input type="date" name="to_date" value="{{ request('to_date') }}" class="w-full px-3 py-2 border rounded-lg text-sm">
            <br><br>
            <label class="text-sm text-gray-600">Keyword</label>
            <input type="text" name="keyword" value="{{ request('keyword') }}" class="w-full px-3 py-2 border rounded-lg text-sm" placeholder="Cari: Gaji, Makan, dll">
            <br><br>
            <label class="text-sm text-gray-600">Kategori</label>
            <select name="category_id" class="w-full px-3 py-2 border rounded-lg text-sm">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700 transition">
            Terapkan Filter
        </button>
        <button type="reset" onclick="window.location.href='{{ route('dashboard') }}';" class="w-full bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold mt-3 hover:bg-gray-400 transition">
            Reset Filter
        </button>
    </form>

<!-- List Transaksi -->
<div class="space-y-3 mt-6">
    @foreach ($recentTransactions as $trx)
        <div class="bg-white p-4 rounded-xl shadow-sm flex justify-between items-center hover:shadow-md transition">
            <div class="flex items-center gap-3">
                <div class="p-2 rounded-full {{ $trx->type === 'income' ? 'bg-green-100' : 'bg-red-100' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 {{ $trx->type === 'income' ? 'text-green-600' : 'text-red-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path d="{{ $trx->type === 'income' ? 'M23.85,.15c-.2-.2-.51-.2-.71,0L1.42,21.88c-.26-.4-.42-.87-.42-1.38V10.5c0-.28-.22-.5-.5-.5s-.5,.22-.5,.5v10c0,1.93,1.57,3.5,3.5,3.5H13.5c.28,0,.5-.22,.5-.5s-.22-.5-.5-.5H3.5c-.51,0-.98-.15-1.38-.42L23.85,.85c.2-.2,.2-.51,0-.71Z' : 
                        'M20.5,0H10.5c-.276,0-.5,.224-.5,.5s.224,.5,.5,.5h10c.509,0,.982,.153,1.378,.415L.146,23.146c-.195,.195-.195,.512,0,.707,.098,.098,.226,.146,.354,.146s.256-.049,.354-.146L22.585,2.122c.262,.395,.415,.869,.415,1.378V13.5c0,.276,.224,.5,.5,.5s.5-.224,.5-.5V3.5c0-1.93-1.57-3.5-3.5-3.5Z' }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <div>
                    <p class="font-medium text-gray-800 text-sm">{{ $trx->title }}</p>
                    <p class="text-xs text-gray-500">{{ $trx->created_at->format('d M Y') }}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">{{ $trx->description }}</p>
                <p class="{{ $trx->type === 'income' ? 'text-green-600' : 'text-red-500' }} font-semibold text-sm">
                    {{ $trx->type === 'income' ? '+' : '-' }}Rp {{ number_format($trx->amount, 0, ',', '.') }}
                </p>
                <p class="text-xs text-gray-400">{{ $trx->created_at->format('d M Y') }}</p>
            </div>
        </div>
    @endforeach

    @if ($recentTransactions->isEmpty())
        <p class="text-center text-gray-400 mt-10">Belum ada transaksi 😅</p>
    @endif
    <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Air Nuansa Manisi Regency</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Chart.js CDN untuk Grafik -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>
    <!-- Inter Font for better readability -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f9; }
        .tab-button.active { border-bottom: 3px solid #10b981; color: #10b981; font-weight: 600; }
        .card { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.06); }
        .tab-button-admin.active { border-bottom: 3px solid #ef4444; color: #ef4444; font-weight: 600; }
    </style>
</head>




            <!-- Informasi Tambahan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Info Maintenance -->
                <div class="card bg-white p-6 rounded-xl">
                    <h3 class="text-xl font-semibold mb-4 text-gray-800">Informasi Maintenance</h3>
                    <div id="maintenance-status" class="bg-blue-50 p-3 rounded-lg border-l-4 border-blue-400">
                        <p class="font-medium text-blue-700">Status Terbaru: <span class="font-normal text-blue-600">Pengecekan pompa rutin pada 1 Desember 2025.</span></p>
                        <p class="text-sm text-blue-500 mt-1">Jadwal berikutnya: 1 Januari 2026. Area: Blok A-C.</p>
                    </div>
                </div>

                <!-- QRIS Pembayaran -->
                <div class="card bg-white p-6 rounded-xl flex items-center">
                    <div class="flex-shrink-0 mr-4">
                        <img src="https://placehold.co/100x100/10b981/ffffff?text=QRIS" alt="QRIS Placeholder" class="rounded-lg border-2 border-gray-200">
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold mb-2 text-gray-800">Pembayaran Cepat (QRIS)</h3>
                        <p class="text-gray-600">Scan kode QRIS di samping untuk melakukan pembayaran bulanan atau iuran lainnya. Pastikan nominal sesuai.</p>
                        <p class="text-sm font-medium text-green-600 mt-2">Kode Merchant: MANISI.WATER.ID</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- CUSTOMER VIEW -->
        <div id="view-customer" class="hidden view-container space-y-6">
            <h2 class="text-3xl font-semibold text-gray-800">Menu Pelanggan: Cek Pembayaran</h2>
            
            <div class="card bg-white p-6 rounded-xl">
                <input type="text" id="customer-search" onkeyup="renderCustomerPayments()" placeholder="Cari berdasarkan Nama Pelanggan atau Blok/No. Rumah (contoh: Budi atau A1/15)" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
            </div>

            <div class="overflow-x-auto bg-white rounded-xl card p-4">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Blok/Rumah</th>
                            <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider" colspan="12">Status Pembayaran (Januari - Desember)</th>
                        </tr>
                    </thead>
                    <tbody id="customer-payments-table" class="bg-white divide-y divide-gray-200">
                        <!-- Data akan diisi oleh JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ADMIN LOGIN VIEW -->
        <div id="view-admin-login" class="hidden view-container flex flex-col items-center justify-center min-h-[60vh]">
            <div class="card bg-white p-8 rounded-xl w-full max-w-sm border-t-4 border-red-500">
                <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Masuk Panel Admin</h2>
                <form id="admin-login-form" onsubmit="adminLogin(event)">
                    <p class="text-sm text-gray-500 mb-4 text-center">Kata Sandi Demo: **admin**</p>
                    <div class="mb-4">
                        <label for="admin-password" class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi Admin</label>
                        <input type="password" id="admin-password" required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500" placeholder="Masukkan Kata Sandi">
                    </div>
                    <button type="submit" class="w-full bg-red-600 text-white font-semibold py-3 rounded-lg hover:bg-red-700 transition duration-150">
                        Masuk
                    </button>
                </form>
            </div>
            <button onclick="changeView('dashboard')" class="mt-4 text-sm text-gray-500 hover:text-gray-700">Kembali ke Dashboard</button>
        </div>

        <!-- ADMIN VIEW -->
        <div id="view-admin" class="hidden view-container space-y-6">
            <h2 class="text-3xl font-semibold text-gray-800">Panel Admin: Kelola Data Pelanggan (CRUD)</h2>
            
            <button onclick="openCustomerModal()" class="bg-blue-500 text-white font-semibold py-2 px-4 rounded-lg hover:bg-blue-600 transition duration-150">
                + Tambah Pelanggan Baru
            </button>

            <div class="overflow-x-auto bg-white rounded-xl card p-4">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Blok</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Rumah</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="admin-customer-list" class="bg-white divide-y divide-gray-200">
                        <!-- Data akan diisi oleh JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal for CRUD (Create/Update Customer) -->
    <div id="customer-modal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl p-8 w-full max-w-lg card">
            <h3 id="modal-title" class="text-2xl font-bold mb-4 text-gray-800">Tambah Pelanggan Baru</h3>
            <form id="customer-crud-form" onsubmit="saveCustomer(event)">
                <input type="hidden" id="customer-id-hidden">
                
                <div class="mb-4">
                    <label for="customer-name" class="block text-sm font-medium text-gray-700 mb-1">Nama Pelanggan</label>
                    <input type="text" id="customer-name" required class="w-full p-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="customer-block" class="block text-sm font-medium text-gray-700 mb-1">Blok</label>
                        <input type="text" id="customer-block" required class="w-full p-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label for="customer-house-number" class="block text-sm font-medium text-gray-700 mb-1">Nomor Rumah</label>
                        <input type="text" id="customer-house-number" required class="w-full p-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
                    </div>
                </div>

                <h4 class="text-lg font-semibold mt-6 mb-2">Status Pembayaran Bulanan</h4>
                <div id="payment-checkboxes" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-2 text-sm">
                    <!-- Checkboxes will be inserted here -->
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" onclick="closeCustomerModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-150">Batal</button>
                    <button type="submit" id="modal-save-button" class="px-4 py-2 bg-green-500 text-white font-semibold rounded-lg hover:bg-green-600 transition duration-150">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Firebase SDKs -->
    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
        import { 
            getAuth, signInAnonymously, signInWithCustomToken, onAuthStateChanged, setPersistence, browserSessionPersistence
        } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";
        import { 
            getFirestore, doc, collection, onSnapshot, setDoc, addDoc, updateDoc, deleteDoc, query, where, getDocs, setLogLevel
        } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js";

        // Variabel global untuk Firebase dan status aplikasi
        let app;
        let db;
        let auth;
        let userId = '';
        let customers = [];
        let finances = [];
        let financeChartInstance = null; // Instans Chart.js
        const MONTHS = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
        
        // Status login admin
        let isAdminLoggedIn = false; // Status baru untuk login admin lokal
        
        // Deklarasi variabel konfigurasi di scope teratas agar dapat diakses oleh semua fungsi Firestore.
        let appId;
        let firebaseConfig;
        let initialAuthToken;
        
        // Log level untuk debugging
        setLogLevel('Debug');

        const loadingOverlay = document.getElementById('loading-overlay');
        
        try {
            // Variabel global yang disediakan oleh lingkungan Canvas
            appId = typeof __app_id !== 'undefined' ? __app_id : 'default-app-id';
            firebaseConfig = JSON.parse(typeof __firebase_config !== 'undefined' ? __firebase_config : '{}');
            initialAuthToken = typeof __initial_auth_token !== 'undefined' ? __initial_auth_token : null;

            if (Object.keys(firebaseConfig).length === 0) {
                throw new Error("Firebase configuration tidak ditemukan.");
            }

            // 1. Inisialisasi Firebase
            app = initializeApp(firebaseConfig);
            db = getFirestore(app);
            auth = getAuth(app);
            
            // Set persistence sesi
            await setPersistence(auth, browserSessionPersistence);

            // 2. Autentikasi menggunakan token yang disediakan atau sign-in Anonim
            if (initialAuthToken) {
                await signInWithCustomToken(auth, initialAuthToken);
            } else {
                await signInAnonymously(auth);
            }
            
            // 3. Siapkan Listener Status Autentikasi
            onAuthStateChanged(auth, (user) => {
                if (user) {
                    userId = user.uid;
                    document.getElementById('user-id').textContent = userId;
                    
                    // Setelah terautentikasi, mulai mendengarkan data
                    setupDataListeners();
                    loadingOverlay.classList.add('hidden');
                } else {
                    console.error("Autentikasi gagal atau belum siap.");
                    loadingOverlay.classList.add('hidden');
                }
            });

        } catch (error) {
            console.error("Error saat inisialisasi Firebase:", error);
            document.getElementById('message-box').textContent = `Kesalahan Fatal: ${error.message}. Periksa konfigurasi Firebase.`;
            document.getElementById('message-box').classList.remove('hidden');
            document.getElementById('message-box').classList.add('bg-red-500');
            loadingOverlay.classList.add('hidden');
        }

        // --- Jalur Data Firestore ---
        const getCustomerCollectionRef = () => {
            if (!userId) throw new Error("User ID tidak tersedia.");
            // Jalur data private untuk pelanggan
            return collection(db, `artifacts/${appId}/users/${userId}/customers`);
        };
        
        const getFinanceCollectionRef = () => {
            if (!userId) throw new Error("User ID tidak tersedia.");
            // Jalur data private untuk keuangan
            return collection(db, `artifacts/${appId}/users/${userId}/finances`);
        };

        // --- Listener Data ---
        function setupDataListeners() {
            if (!db || !userId) return;

            // Listener untuk Pelanggan (Pembaruan real-time)
            onSnapshot(getCustomerCollectionRef(), (snapshot) => {
                customers = snapshot.docs.map(doc => ({ id: doc.id, ...doc.data() }));
                console.log("Customers updated:", customers.length);
                renderAdminCustomerList();
                renderCustomerPayments(); // Render ulang tampilan pelanggan
            }, (error) => {
                console.error("Error listening to customers:", error);
                showMessage(`Gagal memuat data pelanggan: ${error.message}`, 'error');
            });

            // Listener untuk Keuangan (Pembaruan real-time)
            onSnapshot(getFinanceCollectionRef(), (snapshot) => {
                finances = snapshot.docs.map(doc => ({ id: doc.id, ...doc.data() }));
                console.log("Finances updated:", finances.length);
                calculateAndDisplaySummary();
                renderFinanceChart(); // Render grafik setelah data diperbarui
            }, (error) => {
                console.error("Error listening to finances:", error);
                showMessage(`Gagal memuat data keuangan: ${error.message}`, 'error');
            });
        }

        // --- Logika UI ---
        
        // Fungsi untuk memperbarui tampilan navigasi Admin
        function updateAdminNav(currentView) {
            const adminPlaceholder = document.getElementById('admin-nav-placeholder');
            
            // Hapus kelas aktif dari semua tombol nav
            document.querySelectorAll('.tab-button, .tab-button-admin').forEach(btn => btn.classList.remove('active'));

            if (isAdminLoggedIn) {
                 adminPlaceholder.innerHTML = `
                    <button onclick="changeView('admin')" id="nav-admin" class="tab-button-admin p-2 hover:text-red-600 transition duration-150">Panel Admin</button>
                    <button onclick="adminLogout()" class="bg-red-500 text-white text-sm font-semibold py-1 px-3 rounded-lg hover:bg-red-600 transition duration-150">Keluar</button>
                `;
                 // Set aktif jika di admin view
                 if (currentView === 'admin') {
                     document.getElementById('nav-admin').classList.add('active');
                 }
            } else {
                adminPlaceholder.innerHTML = `
                    <button onclick="changeView('admin-login')" id="nav-admin-login" class="tab-button-admin p-2 hover:text-red-600 transition duration-150">Admin</button>
                `;
                // Set aktif jika di admin login view
                if (currentView === 'admin-login') {
                    document.getElementById('nav-admin-login').classList.add('active');
                }
            }
            
             // Set aktif untuk dashboard/customer
            const mainNav = document.getElementById(`nav-${currentView}`);
            if (mainNav && mainNav.classList.contains('tab-button')) {
                 mainNav.classList.add('active');
            }
        }
        
        window.changeView = function(viewId) {
            let actualViewId = viewId;
            
            // Jika mencoba akses 'admin' tanpa login, arahkan ke login
            if (viewId === 'admin' && !isAdminLoggedIn) {
                actualViewId = 'admin-login';
            }
            
            const views = ['dashboard', 'customer', 'admin', 'admin-login'];
            
            // Sembunyikan semua view
            views.forEach(v => {
                const viewElement = document.getElementById(`view-${v}`);
                if (viewElement) viewElement.classList.add('hidden');
            });
            
            // Tampilkan view yang dituju
            const targetViewElement = document.getElementById(`view-${actualViewId}`);
            if (targetViewElement) targetViewElement.classList.remove('hidden');

            // Perbarui navigasi
            updateAdminNav(actualViewId);
        }
        
        function showMessage(message, type = 'success') {
            const msgBox = document.getElementById('message-box');
            msgBox.textContent = message;
            msgBox.className = 'p-3 mb-4 rounded-lg text-white font-medium';
            msgBox.classList.remove('hidden', 'bg-green-500', 'bg-red-500', 'bg-yellow-500');
            if (type === 'success') msgBox.classList.add('bg-green-500');
            else if (type === 'error') msgBox.classList.add('bg-red-500');
            else msgBox.classList.add('bg-yellow-500');
            
            setTimeout(() => {
                msgBox.classList.add('hidden');
            }, 5000);
        }
        
        window.adminLogin = function(event) {
            event.preventDefault();
            const password = document.getElementById('admin-password').value;
            const SECRET_ADMIN_PASSWORD = 'admin'; // Kata Sandi Demo
            
            if (password === SECRET_ADMIN_PASSWORD) {
                isAdminLoggedIn = true;
                showMessage('Berhasil masuk ke Panel Admin!', 'success');
                // Langsung arahkan ke panel admin
                changeView('admin'); 
            } else {
                showMessage('Kata sandi salah. Silakan coba lagi.', 'error');
                document.getElementById('admin-password').value = ''; // Kosongkan input
            }
        }
        
        window.adminLogout = function() {
            isAdminLoggedIn = false;
            showMessage('Berhasil keluar dari Panel Admin.', 'success');
            changeView('dashboard');
        }


        // --- Fungsi Dashboard ---

        function formatRupiah(number) {
             return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(number);
        }
        
        let totalIncomeGlobal = 0;
        let totalExpenseGlobal = 0;

        function calculateAndDisplaySummary() {
            totalIncomeGlobal = finances
                .filter(f => f.type === 'income')
                .reduce((sum, f) => sum + f.amount, 0);
            totalExpenseGlobal = finances
                .filter(f => f.type === 'expense')
                .reduce((sum, f) => sum + f.amount, 0);
            const netBalance = totalIncomeGlobal - totalExpenseGlobal;

            document.getElementById('total-income').textContent = formatRupiah(totalIncomeGlobal);
            document.getElementById('total-expense').textContent = formatRupiah(totalExpenseGlobal);
            document.getElementById('net-balance').textContent = formatRupiah(netBalance);
        }

        // --- Fungsi Grafik Lingkaran BARU ---
        function renderFinanceChart() {
            const ctx = document.getElementById('finance-chart');
            if (!ctx) return;
            
            // Data untuk Pie Chart (Proporsi Total Pemasukan vs Total Pengeluaran)
            const chartData = [totalIncomeGlobal, totalExpenseGlobal];
            const labels = ['Total Pemasukan', 'Total Pengeluaran'];
            
            // Hapus instans grafik sebelumnya jika ada
            if (financeChartInstance) {
                financeChartInstance.destroy();
            }
            
            financeChartInstance = new Chart(ctx, {
                type: 'pie', // Mengganti dari 'bar' ke 'pie'
                data: {
                    labels: labels,
                    datasets: [
                        {
                            data: chartData,
                            backgroundColor: [
                                'rgba(16, 185, 129, 0.8)', // Green for Income
                                'rgba(239, 68, 68, 0.8)'   // Red for Expense
                            ],
                            borderColor: '#ffffff',
                            borderWidth: 2
                        },
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom', // Pindahkan legenda ke bawah
                            labels: {
                                font: {
                                    size: 14
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    const value = context.parsed;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = (value / total * 100).toFixed(1);

                                    // Format Rupiah penuh dan persentase untuk tooltip
                                    label += new Intl.NumberFormat('id-ID', {
                                        style: 'currency',
                                        currency: 'IDR',
                                        minimumFractionDigits: 0
                                    }).format(value) + ` (${percentage}%)`;
                                    return label;
                                }
                            }
                        }
                    }
                }
            });
        }


        window.addFinance = async function(event) {
            event.preventDefault();
            
            const type = document.getElementById('finance-type').value;
            const amount = parseInt(document.getElementById('finance-amount').value, 10);
            const description = document.getElementById('finance-description').value.trim();
            
            if (!amount || !description) {
                showMessage("Jumlah dan deskripsi harus diisi.", 'error');
                return;
            }

            try {
                await addDoc(getFinanceCollectionRef(), {
                    type,
                    amount,
                    description,
                    date: new Date().toISOString(),
                });
                showMessage(`Transaksi ${type === 'income' ? 'Pemasukan' : 'Pengeluaran'} berhasil disimpan!`, 'success');
                document.getElementById('finance-form').reset();
            } catch (e) {
                console.error("Error adding document: ", e);
                showMessage("Gagal menyimpan transaksi.", 'error');
            }
        }

        // --- Fungsi Tampilan Pelanggan ---

        window.renderCustomerPayments = function() {
            const searchInput = document.getElementById('customer-search').value.toLowerCase();
            const tableBody = document.getElementById('customer-payments-table');
            tableBody.innerHTML = '';

            const filteredCustomers = customers.filter(c => 
                c.name.toLowerCase().includes(searchInput) || 
                `${c.block}/${c.houseNumber}`.toLowerCase().includes(searchInput)
            );

            if (filteredCustomers.length === 0) {
                tableBody.innerHTML = `<tr><td colspan="14" class="px-3 py-4 text-center text-gray-500">Tidak ada data pelanggan yang cocok.</td></tr>`;
                return;
            }

            filteredCustomers.forEach(customer => {
                const row = tableBody.insertRow();
                row.className = 'hover:bg-gray-50';

                // Nama
                row.insertCell().textContent = customer.name;
                row.cells[0].className = 'px-3 py-4 whitespace-nowrap text-sm font-medium text-gray-900';
                
                // Blok/Rumah
                row.insertCell().textContent = `${customer.block}/${customer.houseNumber}`;
                row.cells[1].className = 'px-3 py-4 whitespace-nowrap text-sm text-gray-500';

                // Payments (Jan - Dec)
                MONTHS.forEach((month, index) => {
                    const cell = row.insertCell();
                    const status = customer.payments ? customer.payments[month] : false;
                    
                    const statusClass = status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                    const statusText = status ? 'Lunas' : 'Belum';

                    cell.innerHTML = `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${statusClass}">${statusText}</span>`;
                    cell.className = 'text-center';
                });
            });
        }


        // --- Fungsi Tampilan Admin (CRUD) ---

        window.renderAdminCustomerList = function() {
            const listBody = document.getElementById('admin-customer-list');
            listBody.innerHTML = '';

            if (customers.length === 0) {
                listBody.innerHTML = `<tr><td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada data pelanggan.</td></tr>`;
                return;
            }

            customers.forEach(customer => {
                const row = listBody.insertRow();
                row.className = 'hover:bg-gray-50';
                
                row.insertCell().textContent = customer.name;
                row.cells[0].className = 'px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900';
                
                row.insertCell().textContent = customer.block;
                row.cells[1].className = 'px-6 py-4 whitespace-nowrap text-sm text-gray-500';
                
                row.insertCell().textContent = customer.houseNumber;
                row.cells[2].className = 'px-6 py-4 whitespace-nowrap text-sm text-gray-500';

                const actionsCell = row.insertCell();
                actionsCell.className = 'px-6 py-4 whitespace-nowrap text-right text-sm font-medium';
                actionsCell.innerHTML = `
                    <button onclick="openCustomerModal('${customer.id}')" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                    <button onclick="deleteCustomer('${customer.id}', '${customer.name}')" class="text-red-600 hover:text-red-900">Hapus</button>
                `;
            });
        }
        
        window.openCustomerModal = function(customerId = null) {
            document.getElementById('customer-crud-form').reset();
            document.getElementById('customer-id-hidden').value = '';
            document.getElementById('modal-save-button').textContent = 'Simpan';
            document.getElementById('modal-title').textContent = 'Tambah Pelanggan Baru';
            
            const checkboxesContainer = document.getElementById('payment-checkboxes');
            checkboxesContainer.innerHTML = '';
            
            // Buat checkbox bulan
            MONTHS.forEach(month => {
                checkboxesContainer.innerHTML += `
                    <div class="flex items-center">
                        <input id="payment-${month}" type="checkbox" class="h-4 w-4 text-green-600 border-gray-300 rounded focus:ring-green-500" data-month="${month}">
                        <label for="payment-${month}" class="ml-2 text-gray-600">${month}</label>
                    </div>
                `;
            });


            if (customerId) {
                const customer = customers.find(c => c.id === customerId);
                if (customer) {
                    document.getElementById('modal-title').textContent = 'Edit Pelanggan';
                    document.getElementById('customer-id-hidden').value = customer.id;
                    document.getElementById('customer-name').value = customer.name;
                    document.getElementById('customer-block').value = customer.block;
                    document.getElementById('customer-house-number').value = customer.houseNumber;
                    
                    // Isi status pembayaran
                    if (customer.payments) {
                        MONTHS.forEach(month => {
                            if (customer.payments[month] === true) {
                                document.getElementById(`payment-${month}`).checked = true;
                            }
                        });
                    }
                }
            }

            document.getElementById('customer-modal').style.display = 'flex';
        }

        window.closeCustomerModal = function() {
            document.getElementById('customer-modal').style.display = 'none';
        }

        window.saveCustomer = async function(event) {
            event.preventDefault();
            const customerId = document.getElementById('customer-id-hidden').value;
            const name = document.getElementById('customer-name').value.trim();
            const block = document.getElementById('customer-block').value.trim();
            const houseNumber = document.getElementById('customer-house-number').value.trim();

            const newPayments = {};
            MONTHS.forEach(month => {
                newPayments[month] = document.getElementById(`payment-${month}`).checked;
            });

            const customerData = {
                name,
                block,
                houseNumber,
                payments: newPayments,
            };

            try {
                if (customerId) {
                    // UPDATE
                    await updateDoc(doc(getCustomerCollectionRef(), customerId), customerData);
                    showMessage(`Data pelanggan ${name} berhasil diperbarui!`, 'success');
                } else {
                    // CREATE
                    await addDoc(getCustomerCollectionRef(), customerData);
                    showMessage(`Pelanggan baru (${name}) berhasil ditambahkan!`, 'success');
                }
                closeCustomerModal();
            } catch (e) {
                console.error("Error saving customer:", e);
                showMessage(`Gagal menyimpan pelanggan: ${e.message}`, 'error');
            }
        }

        window.deleteCustomer = async function(customerId, customerName) {
            // Menggunakan substitusi untuk konfirmasi karena 'confirm()' dilarang
            console.log(`Menghapus pelanggan: ${customerName} (${customerId})...`);
            
            // Konfirmasi sederhana
            if (confirm(`Yakin ingin menghapus pelanggan ${customerName}? Tindakan ini tidak dapat dibatalkan.`)) {
                try {
                    await deleteDoc(doc(getCustomerCollectionRef(), customerId));
                    showMessage(`Pelanggan ${customerName} berhasil dihapus.`, 'success');
                } catch (e) {
                    console.error("Error deleting customer:", e);
                    showMessage(`Gagal menghapus pelanggan: ${e.message}`, 'error');
                }
            }
        }
        
        // Pengaturan tampilan awal
        window.onload = () => {
             // Pastikan auth selesai sebelum menampilkan dashboard
             if (!loadingOverlay.classList.contains('hidden')) {
                 // Tunda sampai auth selesai
             } else {
                 changeView('dashboard');
             }
        };

    </script>
</body>
</html>
</div>


</div>

<!-- Tombol Filter -->
<button id="toggleFilter" class="fixed bottom-20 right-6 bg-indigo-600 text-white p-4 rounded-full shadow-lg hover:bg-indigo-700 transition duration-300 transform hover:scale-110">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
    </svg>
</button>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Toggle Filter
    document.getElementById('toggleFilter').addEventListener('click', function() {
        const filterForm = document.getElementById('filterForm');
        filterForm.style.display = filterForm.style.display === 'none' ? 'block' : 'none';
    });

    // Avatar Menu Toggle
    const avatarButton = document.getElementById('avatarButton');
    const avatarMenu = document.getElementById('avatarMenu');
    avatarButton.addEventListener('click', function(e) {
        e.stopPropagation();
        avatarMenu.classList.toggle('hidden');
    });
    document.addEventListener('click', function(e) {
        if (!avatarMenu.contains(e.target) && !avatarButton.contains(e.target)) {
            avatarMenu.classList.add('hidden');
        }
    });

    // Random Motivasi
    const quotes = [
        "Semangat mengelola keuangan!"
    ];
    document.getElementById("quoteText").innerText = quotes[Math.floor(Math.random() * quotes.length)];

    // Chart.js
    const ctx = document.getElementById('summaryChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Pemasukan', 'Pengeluaran'],
            datasets: [{
                data: [{{ $totalIncome }}, {{ $totalExpense }}],
                backgroundColor: ['#10B981', '#EF4444'],
                borderWidth: 1
            }]
        },
        options: {
            cutout: '70%',
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    let balanceVisible = false;

    const balanceAmount = document.getElementById('balanceAmount');
    const incomeAmount = document.getElementById('incomeAmount');
    const expenseAmount = document.getElementById('expenseAmount');

    const realBalance = "Rp {{ number_format($balance, 0, ',', '.') }}";
    const realIncome = "Rp {{ number_format($totalIncome, 0, ',', '.') }}";
    const realExpense = "Rp {{ number_format($totalExpense, 0, ',', '.') }}";

    function toggleBalance() {
    balanceVisible = !balanceVisible;
    
    balanceAmount.innerText = balanceVisible ? realBalance : '••••••••';
    incomeAmount.innerText = balanceVisible ? realIncome : '••••••••';
    expenseAmount.innerText = balanceVisible ? realExpense : '••••••••';
        eyeIcon.innerHTML = balanceVisible
    ? `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.978 9.978 0 012.284-3.668M9.88 9.88a3 3 0 104.24 4.24M15 12a3 3 0 00-3-3M3 3l18 18"/>`
    : `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
       <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7
        -1.274 4.057-5.064 7-9.542 7-4.478 0-8.268-2.943-9.542-7z"/>`;
    }
</script>

@endsection
