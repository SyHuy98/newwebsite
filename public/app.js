// Global state
let allServices = [];
let allCustomers = [];
let selectedCustomerId = null;

// Utility Functions
async function fetchJSON(url, options = {}) {
  try {
    const response = await fetch(url, options);
    return await response.json();
  } catch (error) {
    console.error('Fetch error:', error);
    showToast('Lỗi kết nối API', 'error');
    return null;
  }
}

function showToast(message, type = 'success') {
  const container = document.getElementById('toastContainer');
  const toast = document.createElement('div');

  const bgColor = type === 'success' ? 'bg-green-500' :
                  type === 'error' ? 'bg-red-500' :
                  type === 'warning' ? 'bg-yellow-500' : 'bg-blue-500';

  const icon = type === 'success' ? '✓' :
               type === 'error' ? '✕' :
               type === 'warning' ? '⚠' : 'ℹ';

  toast.className = `toast ${bgColor} text-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-3 min-w-[300px]`;
  toast.innerHTML = `
    <span class="text-2xl">${icon}</span>
    <span class="flex-1">${message}</span>
  `;

  container.appendChild(toast);

  setTimeout(() => {
    toast.style.animation = 'slideOut 0.3s ease-in forwards';
    setTimeout(() => toast.remove(), 300);
  }, 3000);
}

function openModal(modalId) {
  const modal = document.getElementById(modalId);
  modal.classList.remove('hidden');
  modal.classList.add('flex');
}

function closeModal(modalId) {
  const modal = document.getElementById(modalId);
  modal.classList.add('hidden');
  modal.classList.remove('flex');
}

// Load Services
async function loadServices() {
  const data = await fetchJSON('../api/services.php');
  if (data) {
    allServices = data;
    const select = document.getElementById('serviceSelect');
    select.innerHTML = '<option value="">-- Chọn dịch vụ --</option>';
    data.forEach(service => {
      const option = document.createElement('option');
      option.value = service.id;
      option.textContent = `${service.name_vi} (${service.duration_min}p - ${formatPrice(service.price_default)})`;
      option.dataset.duration = service.duration_min;
      option.dataset.roomType = service.room_type || '';
      select.appendChild(option);
    });
  }
}

// Customer Search
let searchTimeout;
document.getElementById('customerSearch')?.addEventListener('input', function(e) {
  clearTimeout(searchTimeout);
  const query = e.target.value.trim();

  if (query.length < 2) {
    document.getElementById('customerResults').classList.add('hidden');
    return;
  }

  searchTimeout = setTimeout(async () => {
    const data = await fetchJSON(`../api/customers.php?q=${encodeURIComponent(query)}`);
    if (data && data.length > 0) {
      displayCustomerResults(data);
    } else {
      document.getElementById('customerResults').innerHTML = `
        <div class="p-4 text-sm text-gray-500">
          Không tìm thấy khách hàng.
          <button onclick="openModal('customerModal')" class="text-purple-600 font-semibold hover:underline">
            Tạo mới?
          </button>
        </div>
      `;
      document.getElementById('customerResults').classList.remove('hidden');
    }
  }, 300);
});

function displayCustomerResults(customers) {
  const container = document.getElementById('customerResults');
  container.innerHTML = customers.map(c => `
    <div class="p-3 hover:bg-purple-50 cursor-pointer border-b border-gray-100 transition"
         onclick='selectCustomer(${JSON.stringify(c)})'>
      <div class="font-semibold text-gray-800">${c.full_name}</div>
      <div class="text-sm text-gray-600">${c.phone}</div>
    </div>
  `).join('');
  container.classList.remove('hidden');
}

async function selectCustomer(customer) {
  selectedCustomerId = customer.id;
  document.getElementById('customerId').value = customer.id;
  document.getElementById('customerSearch').value = '';
  document.getElementById('customerResults').classList.add('hidden');
  document.getElementById('selectedCustomer').innerHTML = `
    <span class="inline-flex items-center px-3 py-1 rounded-full bg-purple-100 text-purple-800 font-semibold">
      <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
      </svg>
      ${customer.full_name} - ${customer.phone}
    </span>
  `;

  // Load packages for this customer
  await loadCustomerPackages(customer.id);
}

async function loadCustomerPackages(customerId) {
  const data = await fetchJSON(`../api/packages.php?customer_id=${customerId}`);
  const select = document.getElementById('packageSelect');
  select.innerHTML = '<option value="">-- Không sử dụng gói --</option>';

  if (data && data.length > 0) {
    data.forEach(pkg => {
      if (pkg.status === 'ACTIVE') {
        const option = document.createElement('option');
        option.value = pkg.id;
        let label = pkg.name_vi;
        if (pkg.type === 'SESSIONS') {
          label += ` (Còn ${pkg.remaining_sessions}/${pkg.total_sessions} buổi)`;
        } else if (pkg.type === 'ONE_YEAR') {
          label += ` (1 năm - đến ${pkg.end_date})`;
        }
        option.textContent = label;
        select.appendChild(option);
      }
    });
  }
}

// Load Appointments
async function loadAppointments() {
  const date = document.getElementById('filterDate').value;
  const data = await fetchJSON(`../api/appointments.php?date=${date}`);

  if (data) {
    updateStats(data);
    displayAppointments(data);
  }
}

function updateStats(appointments) {
  const total = appointments.length;
  const inService = appointments.filter(a => a.status === 'IN_SERVICE').length;
  const done = appointments.filter(a => a.status === 'DONE').length;

  document.getElementById('todayCount').textContent = total;
  document.getElementById('inServiceCount').textContent = inService;
  document.getElementById('doneCount').textContent = done;
}

function displayAppointments(appointments) {
  const container = document.getElementById('appointmentsList');

  if (appointments.length === 0) {
    container.innerHTML = `
      <div class="text-center py-12">
        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
        </svg>
        <p class="text-gray-500 text-lg">Chưa có lịch hẹn nào</p>
      </div>
    `;
    return;
  }

  container.innerHTML = appointments.map(appt => `
    <div class="border-2 border-gray-200 rounded-xl p-4 hover:border-purple-300 transition card-hover">
      <div class="flex items-start justify-between">
        <div class="flex-1">
          <div class="flex items-center space-x-3 mb-2">
            <span class="text-lg font-bold text-purple-600">${appt.start_time.substring(0,5)} - ${appt.end_time.substring(0,5)}</span>
            <span class="status-badge status-${appt.status}">${getStatusLabel(appt.status)}</span>
          </div>

          <div class="space-y-1">
            <div class="flex items-center text-gray-700">
              <svg class="w-4 h-4 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
              </svg>
              <strong>${appt.customer_name}</strong>
              <span class="ml-2 text-sm text-gray-500">${appt.customer_phone}</span>
            </div>

            <div class="flex items-center text-gray-600 text-sm">
              <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
              </svg>
              ${appt.service_name}
            </div>

            <div class="flex items-center text-gray-600 text-sm">
              <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
              </svg>
              ${appt.room_name} • KTV: ${appt.technician_name}
            </div>

            ${appt.notes ? `<div class="text-sm text-gray-500 italic mt-2">📝 ${appt.notes}</div>` : ''}
          </div>
        </div>

        <div class="ml-4 flex flex-col space-y-2">
          ${getActionButtons(appt)}
        </div>
      </div>
    </div>
  `).join('');
}

function getStatusLabel(status) {
  const labels = {
    'BOOKED': 'Đã đặt',
    'CONFIRMED': 'Xác nhận',
    'IN_SERVICE': 'Đang phục vụ',
    'DONE': 'Hoàn thành',
    'NO_SHOW': 'Không đến',
    'CANCELLED': 'Đã hủy'
  };
  return labels[status] || status;
}

function getActionButtons(appt) {
  const buttons = [];

  if (appt.status === 'BOOKED') {
    buttons.push(`
      <button onclick="updateStatus(${appt.id}, 'CONFIRMED')"
              class="px-3 py-1 bg-green-500 text-white text-sm rounded-lg hover:bg-green-600 transition">
        Xác nhận
      </button>
    `);
  }

  if (appt.status === 'CONFIRMED') {
    buttons.push(`
      <button onclick="updateStatus(${appt.id}, 'IN_SERVICE')"
              class="px-3 py-1 bg-yellow-500 text-white text-sm rounded-lg hover:bg-yellow-600 transition">
        Bắt đầu
      </button>
    `);
  }

  if (appt.status === 'IN_SERVICE') {
    buttons.push(`
      <button onclick="updateStatus(${appt.id}, 'DONE')"
              class="px-3 py-1 bg-purple-500 text-white text-sm rounded-lg hover:bg-purple-600 transition">
        Hoàn thành
      </button>
    `);
  }

  if (['BOOKED', 'CONFIRMED'].includes(appt.status)) {
    buttons.push(`
      <button onclick="updateStatus(${appt.id}, 'CANCELLED')"
              class="px-3 py-1 bg-gray-400 text-white text-sm rounded-lg hover:bg-gray-500 transition">
        Hủy
      </button>
    `);
    buttons.push(`
      <button onclick="updateStatus(${appt.id}, 'NO_SHOW')"
              class="px-3 py-1 bg-red-400 text-white text-sm rounded-lg hover:bg-red-500 transition">
        Không đến
      </button>
    `);
  }

  return buttons.join('');
}

async function updateStatus(appointmentId, status) {
  const response = await fetch('../api/appointments.php', {
    method: 'PATCH',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `id=${appointmentId}&status=${status}`
  });

  const result = await response.json();

  if (result.ok) {
    showToast(`Đã cập nhật trạng thái: ${getStatusLabel(status)}`, 'success');
    loadAppointments();
  } else {
    showToast(result.error || 'Có lỗi xảy ra', 'error');
  }
}

// Check availability when service/date/time changes
async function checkAvailability() {
  const serviceId = document.getElementById('serviceSelect').value;
  const date = document.getElementById('appointmentDate').value;
  const time = document.getElementById('appointmentTime').value;

  if (!serviceId || !date || !time) return;

  const data = await fetchJSON(`../api/availability.php?service_id=${serviceId}&date=${date}&start_time=${time}`);

  if (data) {
    updateAvailableRooms(data.free_rooms);
    updateAvailableTechnicians(data.free_technicians);
  }
}

function updateAvailableRooms(rooms) {
  const select = document.getElementById('roomSelect');
  select.innerHTML = '<option value="">-- Chọn phòng --</option>';

  rooms.forEach(room => {
    const option = document.createElement('option');
    option.value = room.id;
    option.textContent = `${room.name} (${room.room_type || 'N/A'})`;
    select.appendChild(option);
  });
}

function updateAvailableTechnicians(technicians) {
  const select = document.getElementById('technicianSelect');
  select.innerHTML = '<option value="">-- Chọn KTV --</option>';

  technicians.forEach(tech => {
    const option = document.createElement('option');
    option.value = tech.id;
    option.textContent = `${tech.full_name} (Level ${tech.level || 1})`;
    select.appendChild(option);
  });
}

// Form submissions
document.getElementById('customerForm')?.addEventListener('submit', async function(e) {
  e.preventDefault();
  const formData = new FormData(this);

  const result = await fetchJSON('../api/customers.php', {
    method: 'POST',
    body: formData
  });

  if (result && result.ok) {
    showToast('Đã tạo khách hàng thành công!', 'success');
    closeModal('customerModal');
    this.reset();

    // Auto-select the new customer
    const newCustomer = {
      id: result.id,
      full_name: formData.get('full_name'),
      phone: formData.get('phone')
    };
    selectCustomer(newCustomer);
  } else {
    showToast(result?.error || 'Có lỗi xảy ra', 'error');
  }
});

document.getElementById('appointmentForm')?.addEventListener('submit', async function(e) {
  e.preventDefault();
  const formData = new FormData(this);

  if (!selectedCustomerId) {
    showToast('Vui lòng chọn khách hàng', 'warning');
    return;
  }

  const result = await fetchJSON('../api/appointments.php', {
    method: 'POST',
    body: formData
  });

  if (result && result.ok) {
    let message = 'Đã tạo lịch hẹn thành công!';

    if (result.warn_gap) {
      message += ` ⚠️ Chú ý: Khoảng cách từ lần trước là ${result.gap_days} ngày (khuyến nghị ${result.min_gap_days} ngày)`;
      showToast(message, 'warning');
    } else {
      showToast(message, 'success');
    }

    this.reset();
    document.getElementById('selectedCustomer').innerHTML = '';
    selectedCustomerId = null;
    loadAppointments();
  } else {
    showToast(result?.error || 'Có lỗi xảy ra', 'error');
  }
});

// Event listeners for availability check
document.getElementById('serviceSelect')?.addEventListener('change', checkAvailability);
document.getElementById('appointmentDate')?.addEventListener('change', checkAvailability);
document.getElementById('appointmentTime')?.addEventListener('change', checkAvailability);

// Utility: Format price
function formatPrice(price) {
  return new Intl.NumberFormat('vi-VN', {
    style: 'currency',
    currency: 'VND'
  }).format(price);
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
  loadServices();
  loadAppointments();

  // Auto-refresh appointments every 30 seconds
  setInterval(loadAppointments, 30000);
});

// Add animation for slide out
const style = document.createElement('style');
style.textContent = `
  @keyframes slideOut {
    to {
      transform: translateX(100%);
      opacity: 0;
    }
  }
`;
document.head.appendChild(style);
