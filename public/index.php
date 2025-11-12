<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>NT Beauty Spa - Hệ Thống Đặt Lịch</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
    .gradient-bg {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .card-hover {
      transition: all 0.3s ease;
    }
    .card-hover:hover {
      transform: translateY(-2px);
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    .toast {
      animation: slideIn 0.3s ease-out;
    }
    @keyframes slideIn {
      from { transform: translateX(100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
    .modal-backdrop {
      animation: fadeIn 0.2s ease;
    }
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    .status-badge {
      @apply px-3 py-1 rounded-full text-xs font-semibold;
    }
    .status-BOOKED { @apply bg-blue-100 text-blue-800; }
    .status-CONFIRMED { @apply bg-green-100 text-green-800; }
    .status-IN_SERVICE { @apply bg-yellow-100 text-yellow-800; }
    .status-DONE { @apply bg-purple-100 text-purple-800; }
    .status-NO_SHOW { @apply bg-red-100 text-red-800; }
    .status-CANCELLED { @apply bg-gray-100 text-gray-800; }
  </style>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            spa: {
              50: '#fdf4ff',
              100: '#fae8ff',
              200: '#f5d0fe',
              300: '#f0abfc',
              400: '#e879f9',
              500: '#d946ef',
              600: '#c026d3',
              700: '#a21caf',
              800: '#86198f',
              900: '#701a75',
            }
          }
        }
      }
    }
  </script>
</head>
<body class="bg-gradient-to-br from-purple-50 via-pink-50 to-blue-50 min-h-screen">

  <!-- Header -->
  <header class="gradient-bg text-white shadow-lg">
    <div class="container mx-auto px-4 py-6">
      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
          <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
          </svg>
          <div>
            <h1 class="text-2xl font-bold">NT Beauty Spa</h1>
            <p class="text-sm text-purple-100">Hệ thống quản lý đặt lịch</p>
          </div>
        </div>
        <div class="text-right">
          <p class="text-sm text-purple-100">Xin chào,</p>
          <p class="font-semibold">Lễ tân</p>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main class="container mx-auto px-4 py-8">

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
      <div class="bg-white rounded-xl shadow-md p-6 card-hover">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-600 font-medium">Lịch hôm nay</p>
            <p class="text-3xl font-bold text-purple-600" id="todayCount">0</p>
          </div>
          <div class="bg-purple-100 p-3 rounded-full">
            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow-md p-6 card-hover">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-600 font-medium">Đang phục vụ</p>
            <p class="text-3xl font-bold text-green-600" id="inServiceCount">0</p>
          </div>
          <div class="bg-green-100 p-3 rounded-full">
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow-md p-6 card-hover">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-600 font-medium">Hoàn thành</p>
            <p class="text-3xl font-bold text-blue-600" id="doneCount">0</p>
          </div>
          <div class="bg-blue-100 p-3 rounded-full">
            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow-md p-6 card-hover cursor-pointer" onclick="openModal('customerModal')">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-600 font-medium">Thêm khách mới</p>
            <p class="text-xl font-bold text-pink-600">Tạo ngay</p>
          </div>
          <div class="bg-pink-100 p-3 rounded-full">
            <svg class="w-8 h-8 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

      <!-- Left Column - Appointment Form -->
      <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-lg p-6 card-hover">
          <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
            <svg class="w-6 h-6 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Đặt lịch mới
          </h2>

          <form id="appointmentForm" class="space-y-4">
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Tìm khách hàng</label>
              <div class="relative">
                <input
                  type="text"
                  id="customerSearch"
                  placeholder="Nhập tên hoặc SĐT..."
                  class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition"
                />
                <div id="customerResults" class="absolute z-10 w-full bg-white border-2 border-gray-200 rounded-lg mt-1 max-h-60 overflow-y-auto hidden shadow-lg"></div>
              </div>
              <input type="hidden" id="customerId" name="customer_id" required />
              <p id="selectedCustomer" class="mt-2 text-sm text-gray-600"></p>
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Dịch vụ</label>
              <select
                id="serviceSelect"
                name="service_id"
                required
                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition"
              >
                <option value="">-- Chọn dịch vụ --</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Gói (tùy chọn)</label>
              <select
                id="packageSelect"
                name="package_id"
                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition"
              >
                <option value="">-- Không sử dụng gói --</option>
              </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Ngày</label>
                <input
                  type="date"
                  id="appointmentDate"
                  name="date"
                  value="<?=date('Y-m-d')?>"
                  required
                  class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition"
                />
              </div>
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Giờ</label>
                <input
                  type="time"
                  id="appointmentTime"
                  name="start_time"
                  value="09:00"
                  required
                  class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition"
                />
              </div>
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Phòng/Giường</label>
              <select
                id="roomSelect"
                name="room_id"
                required
                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition"
              >
                <option value="">-- Chọn phòng --</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Kỹ thuật viên</label>
              <select
                id="technicianSelect"
                name="technician_id"
                required
                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition"
              >
                <option value="">-- Chọn KTV --</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Ghi chú</label>
              <textarea
                name="notes"
                rows="2"
                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition"
                placeholder="Ghi chú thêm..."
              ></textarea>
            </div>

            <button
              type="submit"
              class="w-full gradient-bg text-white font-semibold py-4 rounded-lg hover:opacity-90 transition shadow-lg transform hover:scale-105"
            >
              <span class="flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tạo lịch hẹn
              </span>
            </button>
          </form>
        </div>
      </div>

      <!-- Right Column - Appointments List -->
      <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-lg p-6">
          <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800 flex items-center">
              <svg class="w-6 h-6 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
              </svg>
              Lịch hẹn hôm nay
            </h2>
            <div class="flex items-center space-x-2">
              <input
                type="date"
                id="filterDate"
                value="<?=date('Y-m-d')?>"
                class="px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none"
              />
              <button
                onclick="loadAppointments()"
                class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition font-semibold"
              >
                Tải
              </button>
            </div>
          </div>

          <div id="appointmentsList" class="space-y-4">
            <!-- Appointments will be loaded here -->
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- Customer Modal -->
  <div id="customerModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 modal-backdrop">
    <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full mx-4 transform transition-all">
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Thêm khách hàng mới</h3>
        <button onclick="closeModal('customerModal')" class="text-gray-400 hover:text-gray-600">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>

      <form id="customerForm" class="space-y-4">
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Họ và tên *</label>
          <input
            type="text"
            name="full_name"
            required
            class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition"
            placeholder="Nguyễn Thị A"
          />
        </div>

        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Số điện thoại *</label>
          <input
            type="tel"
            name="phone"
            required
            class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition"
            placeholder="0901234567"
          />
        </div>

        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Giới tính</label>
          <select
            name="gender"
            class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition"
          >
            <option value="F">Nữ</option>
            <option value="M">Nam</option>
            <option value="O">Khác</option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Ghi chú</label>
          <textarea
            name="note"
            rows="3"
            class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-purple-500 focus:outline-none transition"
            placeholder="Ghi chú về khách hàng..."
          ></textarea>
        </div>

        <button
          type="submit"
          class="w-full gradient-bg text-white font-semibold py-3 rounded-lg hover:opacity-90 transition"
        >
          Tạo khách hàng
        </button>
      </form>
    </div>
  </div>

  <!-- Toast Container -->
  <div id="toastContainer" class="fixed top-4 right-4 z-50 space-y-2"></div>

  <script src="app.js"></script>
</body>
</html>
