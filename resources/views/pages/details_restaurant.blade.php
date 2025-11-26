@extends('layout')

@section('content')

{{-- Breadcrumb hiện đại --}}
<nav aria-label="breadcrumb" class="bg-light py-3">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('trang_chu') }}" class="text-decoration-none"><i class="fas fa-home me-1"></i>Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="{{ route('restaurant', [$restaurant->category->slug]) }}" class="text-decoration-none">{{ $restaurant->category->title }}</a></li>
            <li class="breadcrumb-item active">{{ $restaurant->title }}</li>
        </ol>
    </div>
</nav>

<div class="container section-padding">
    <div class="row g-4">
        <div class="col-lg-8"> 
            {{-- Header nhà hàng --}}
            <div class="mb-4">
                <h1 class="fw-bold mb-2" style="font-size: 2.5rem; color: var(--text-dark);">
                    <i class="fas fa-utensils text-primary me-2"></i>{{ $restaurant->title }}
                </h1>
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    @if($restaurant->status == 'mo_cua')
                        <span class="status-badge status-open">
                            <i class="fas fa-check-circle me-1"></i>Đang hoạt động
                        </span>
                    @else
                        <span class="status-badge status-closed">
                            <i class="fas fa-times-circle me-1"></i>Tạm ngưng
                        </span>
                    @endif
                    <span class="text-muted">
                        <i class="fas fa-clock me-1 text-primary"></i>{{ $restaurant->open_time }} - {{ $restaurant->close_time }}
                    </span>
                </div>
            </div>

            {{-- Gallery --}}
            @if($galleries->count() > 0)
            <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--border-radius);">
                <div class="card-body p-0">
                    <div class="owl-carousel owl-theme owl-gallery-restaurant">
                        @foreach ($galleries as $key => $gallery)
                            <div class="item">
                                <a href="{{ asset('uploads/galleries/' . $gallery->image) }}"
                                   data-lightbox="restaurant-gallery"
                                   data-title="{{ $gallery->title }}">
                                    <img class="img-fluid rounded"
                                       src="{{ asset('uploads/galleries/' . $gallery->image) }}"
                                       alt="{{ $gallery->title }}"
                                       style="height: 400px; object-fit: cover; width: 100%;">
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            {{-- Thông tin chi tiết --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--border-radius);">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">
                        <i class="fas fa-info-circle text-primary me-2"></i>Thông tin nhà hàng
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="restaurant-info">
                                <i class="fas fa-qrcode"></i>
                                <div>
                                    <strong>Mã nhà hàng:</strong><br>
                                    <span class="text-muted">{{ $restaurant->restaurant_code }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="restaurant-info">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <strong>Địa chỉ:</strong><br>
                                    <span class="text-muted">{{ $restaurant->address }}</span>
                                </div>
                            </div>
                        </div>
                        @if($restaurant->phone)
                        <div class="col-md-6">
                            <div class="restaurant-info">
                                <i class="fas fa-phone"></i>
                                <div>
                                    <strong>Số điện thoại:</strong><br>
                                    <span class="text-muted">
                                        <a href="tel:{{ $restaurant->phone }}" class="text-decoration-none">{{ $restaurant->phone }}</a>
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endif
                        <div class="col-md-6">
                            <div class="restaurant-info">
                                <i class="fas fa-clock"></i>
                                <div>
                                    <strong>Giờ hoạt động:</strong><br>
                                    <span class="text-muted">{{ $restaurant->open_time }} - {{ $restaurant->close_time }}</span>
                                </div>
                            </div>
                        </div>
                        @if($restaurant->opening_date)
                        <div class="col-md-6">
                            <div class="restaurant-info">
                                <i class="fas fa-calendar-alt"></i>
                                <div>
                                    <strong>Ngày mở cửa:</strong><br>
                                    <span class="text-muted">{{ $restaurant->opening_date }}</span>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Nút đặt bàn --}}
            <div class="mb-4">
                @auth
                    @if(auth()->check() && auth()->user()->role !== 'restaurant')
                        <button type="button" class="btn btn-primary btn-lg rounded-pill px-5" data-bs-toggle="modal" data-bs-target="#bookingModal">
                            <i class="fas fa-calendar-check me-2"></i>Đặt bàn ngay
                        </button>
                    @elseif(auth()->check() && auth()->user()->role === 'restaurant')
                        <div class="alert alert-warning border-0 shadow-sm" style="border-radius: var(--border-radius);">
                            <i class="fas fa-info-circle me-2"></i> Tài khoản nhà hàng không thể đặt bàn. Vui lòng sử dụng tài khoản khách hàng.
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg rounded-pill px-5">
                        <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập để đặt bàn
                    </a>
                @endauth
            </div>
@if (session('success'))
<div id="bookingSuccessAlert"
     class="bg-success text-white p-4 rounded shadow-lg text-center"
     style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
            z-index: 2000; min-width: 400px;">
    <h5 class="mb-2"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</h5>
</div>
<script>
    setTimeout(function() {
        const alert = document.getElementById('bookingSuccessAlert');
        if (alert) alert.style.display = 'none';
    }, 3000);
</script>
@endif

@if (session('error'))
<div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i><strong>Lỗi:</strong> {{ session('error') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

{{-- Modal đặt bàn --}}
@auth
    @if(auth()->check() && auth()->user()->role !== 'restaurant')
<div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: var(--border-radius);">
            <form method="POST" action="{{ route('reservations.store') }}" id="bookingForm">
                @csrf
                <div class="modal-header bg-primary text-white" style="border-radius: var(--border-radius) var(--border-radius) 0 0;">
                    <h5 class="modal-title fw-bold" id="bookingLabel">
                        <i class="fas fa-utensils me-2"></i> Đặt bàn tại {{ $restaurant->title }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-info border-0 mb-4" style="border-radius: var(--border-radius);">
                        <i class="fas fa-phone me-2"></i><strong>Liên hệ:</strong> 
                        @if($restaurant->phone)
                            <a href="tel:{{ $restaurant->phone }}" class="text-decoration-none fw-bold">{{ $restaurant->phone }}</a> (Để được hỗ trợ)
                        @else
                            <span class="text-muted">Chưa cập nhật số điện thoại</span>
                        @endif
                    </div>

                    <div class="row">
                    {{-- Thông tin người đặt --}}
                    <div class="col-md-6">
                        <input type="hidden" name="restaurant_id" value="{{ $restaurant->id }}">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Họ tên</label>
                            <input type="text" name="fullname" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Điện thoại</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Ghi chú</label>
                            <textarea name="note" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Ngày đặt</label>
                            <input type="date" name="reservation_date" class="form-control" required
                                  value="{{ date('Y-m-d') }}"
                                  min="{{ date('Y-m-d') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Giờ đặt</label>
                            <div class="d-flex flex-wrap gap-2 mb-2" id="timeSlots">
                                @php
                                   $open = isset($restaurant->open_time) ? substr($restaurant->open_time,0,5) : null;
                                   $close = isset($restaurant->close_time) ? substr($restaurant->close_time,0,5) : null;
                                @endphp
                                @foreach($slots as $slot)
                                   @php
                                       $avail = $slotAvailability[$slot]['available'] ?? 0;
                                       $disabled = false;
                                       if ($open && $close) {
                                           if ($slot < $open || $slot > $close) {
                                               $disabled = true;
                                           }
                                       }
                                       if ($avail <= 0) {
                                           $disabled = true;
                                       }
                                   @endphp
                                   <button type="button" class="btn time-slot-btn rounded-pill {{ $disabled ? 'btn-outline-secondary disabled' : 'btn-outline-primary' }}"
                                           data-time="{{ $slot }}" {{ $disabled ? 'disabled' : '' }}>
                                       {{ substr($slot,0,2) }}h
                                       <span class="badge bg-light text-dark ms-2">Còn {{ $avail }}</span>
                                   </button>
                                @endforeach
                                <button type="button" class="btn btn-outline-secondary rounded-pill" id="customTimeToggle">Khác</button>
                            </div>
                            <input type="hidden" name="reservation_time" id="reservation_time" required value="{{ date('H:i') }}">
                            <div class="mt-2" id="customTimeContainer" style="display:none;">
                                <input type="time" id="customTimeInput" class="form-control" placeholder="HH:MM">
                            </div>
                            <small class="form-text text-muted">Chọn một khung giờ có sẵn hoặc nhấn "Khác" để nhập giờ tùy chỉnh.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Số khách</label>
                            <input type="number" name="guest_count" class="form-control" required min="1">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Chọn bàn</label>
                            <div id="tablesContainer">
                                <select name="table_ids[]" id="tableSelect" class="form-select" multiple required size="5">
                                    @foreach ($tables as $table)
                                        @if ($table->status === 'available')
                                            <option value="{{ $table->id }}">
                                                {{ $table->title }} ({{ $table->seats }} chỗ)
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <small class="form-text text-muted">Giữ Ctrl (Windows) hoặc Command (Mac) để chọn nhiều bàn.</small>
                            <div id="tableLoading" class="text-muted small mt-2" style="display: none;">
                                <i class="fas fa-spinner fa-spin"></i> Đang tải danh sách bàn...
                            </div>
                            <div id="tableMessage" class="mt-2"></div>
                        </div>
                    </div>

                    {{-- Chọn món ăn --}}
                    <div class="col-md-6">
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-utensils text-primary me-2"></i>Chọn món ăn
                        </h5>
                        @foreach ($menus as $menu)
                            <div class="mb-3">
                                <label class="form-label">{{ $menu->name }} <span class="text-primary fw-bold">({{ number_format($menu->price) }}₫)</span></label>
                                <input type="number" name="menus[{{ $menu->id }}]" 
                                    class="form-control menu-input" 
                                    data-price="{{ $menu->price }}" 
                                    min="0" value="0">
                            </div>
                        @endforeach

                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                            <label class="mb-0 fw-bold">Tổng tiền:</label>
                            <div id="totalPrice" class="fw-bold text-primary" style="font-size: 1.2rem;">0₫</div>
                        </div>
                    </div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Đóng</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4" id="openConfirmDialog">
                        <i class="fas fa-check me-2"></i>Xác nhận đặt bàn
                    </button>
                </div>
            </form>
        </div>
    </div>
    </div>
    @endif
@endauth

{{-- Modal xác nhận cuối cùng --}}
@auth
    @if(auth()->check() && auth()->user()->role !== 'restaurant')
<div class="modal fade" id="confirmBookingModal" tabindex="-1" aria-labelledby="confirmBookingLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 p-4" style="border-radius: var(--border-radius); background: linear-gradient(135deg, #e3ffe7 0%, #d9e7ff 100%); box-shadow: var(--shadow-lg);">
            <div class="modal-header border-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body text-center pt-0 pb-4 px-3">
                <i class="fas fa-phone fa-3x text-primary mb-3"></i>
                <p class="fw-bold text-dark mb-4" style="font-size: 1.3rem;">
                    @if($restaurant->phone)
                        Số liên hệ <span class="text-danger fw-bold">{{ $restaurant->phone }}</span> sẽ gọi cho bạn trong vài phút nữa để xác nhận đơn hàng. 
                    @else
                        Nhà hàng sẽ liên hệ với bạn trong vài phút nữa để xác nhận đơn hàng.
                    @endif
                    Vui lòng nhấn "Đặt bàn" để xác nhận.
                </p>
                <div class="d-flex justify-content-center gap-3">
                    <button type="button" class="btn btn-primary rounded-pill px-5" id="submitRealBooking">
                        <i class="fas fa-check me-2"></i> Đặt bàn
                    </button>
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-5" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i> Hủy
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
    @endif
@endauth


<!-- Script xử lý xác nhận -->
@auth
    @if(auth()->check() && auth()->user()->role !== 'restaurant')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const openConfirmDialog = document.getElementById('openConfirmDialog');
        const submitRealBooking = document.getElementById('submitRealBooking');
        const bookingForm = document.getElementById('bookingForm');

        if (openConfirmDialog && submitRealBooking && bookingForm) {
            openConfirmDialog.addEventListener('click', function () {
                const modal = new bootstrap.Modal(document.getElementById('confirmBookingModal'));
                modal.show();
            });

            submitRealBooking.addEventListener('click', function () {
                const modal = bootstrap.Modal.getInstance(document.getElementById('confirmBookingModal'));
                if (modal) modal.hide();
                  // Ensure a reservation_time value exists
                  const timeInput = document.getElementById('reservation_time');
                  if (timeInput && !timeInput.value) {
                     alert('Vui lòng chọn giờ đặt bàn.');
                     return;
                  }
                  bookingForm.submit();
            });
        }
    });
</script>
    @endif
@endauth

      @auth
         @if(auth()->check() && auth()->user()->role !== 'restaurant')
      <script>
      document.addEventListener('DOMContentLoaded', function () {
         const restaurantId = '{{ $restaurant->id }}';

         function refreshButtonLists() {
            const all = Array.from(document.querySelectorAll('.time-slot-btn'));
            return {
               allButtons: all,
               enabledButtons: all.filter(b => !b.disabled)
            };
         }

         let { allButtons: allTimeSlotButtons, enabledButtons: timeSlotButtons } = refreshButtonLists();
         const reservationTime = document.getElementById('reservation_time');
         const customToggle = document.getElementById('customTimeToggle');
         const customContainer = document.getElementById('customTimeContainer');
         const customInput = document.getElementById('customTimeInput');

         function clearActive() {
            timeSlotButtons.forEach(b => b.classList.remove('active'));
         }

         // Default: try to pick nearest future slot, otherwise first slot
         (function pickDefaultSlot(){
            const now = new Date();
            const nowH = ('0'+now.getHours()).slice(-2);
            const nowM = ('0'+now.getMinutes()).slice(-2);
            const nowStr = nowH + ':' + nowM;
            let picked = false;
            for (const btn of timeSlotButtons) {
               const t = btn.dataset.time;
               if (!picked && t >= nowStr) {
                  btn.classList.add('active');
                  reservationTime.value = t;
                  picked = true;
                  break;
               }
            }
            if (!picked && timeSlotButtons.length>0) {
               const first = timeSlotButtons[0];
               first.classList.add('active');
               reservationTime.value = first.dataset.time;
            }
         })();

         // Use event delegation for time slot clicks so dynamic enable/disable is handled
         const timeSlotsContainer = document.getElementById('timeSlots');
         if (timeSlotsContainer) {
            timeSlotsContainer.addEventListener('click', function (e) {
               const btn = e.target.closest('.time-slot-btn');
               if (!btn || btn.disabled) return;
               clearActive();
               customContainer.style.display = 'none';
               reservationTime.value = btn.dataset.time;
               btn.classList.add('active');
               
               // Load tables when time slot is selected
               const date = dateInput ? dateInput.value : new Date().toISOString().slice(0,10);
               if (date && btn.dataset.time) {
                  loadAvailableTables(date, btn.dataset.time);
               }
            });
         }

         // Fetch availability for a given date and update UI
         async function fetchAndUpdateSlots(date) {
            try {
               const res = await fetch(`/restaurants/${restaurantId}/timeslots-availability?date=${date}`);
               if (!res.ok) return;
               const data = await res.json();
               // update badges and disabled state
               data.slots.forEach(slot => {
                  const btn = document.querySelector(`.time-slot-btn[data-time="${slot}"]`);
                  if (!btn) return;
                  const avail = data.availability[slot].available;
                  // update badge
                  const badge = btn.querySelector('.badge');
                  if (badge) badge.textContent = 'Còn ' + avail;
                  // determine disabled due to open/close
                  let outOfHours = false;
                  if (data.open && data.close) {
                     if (slot < data.open || slot > data.close) outOfHours = true;
                  }
                  if (avail <= 0 || outOfHours) {
                     btn.classList.remove('btn-outline-primary');
                     btn.classList.add('btn-outline-secondary','disabled');
                     btn.setAttribute('disabled','disabled');
                  } else {
                     btn.classList.remove('btn-outline-secondary','disabled');
                     btn.classList.add('btn-outline-primary');
                     btn.removeAttribute('disabled');
                  }
               });

               // refresh lists and ensure selected slot still valid
               ({ allButtons: allTimeSlotButtons, enabledButtons: timeSlotButtons } = refreshButtonLists());
               const active = document.querySelector('.time-slot-btn.active:not(.disabled)');
               if (!active) {
                  // pick first enabled if exists
                  if (timeSlotButtons.length > 0) {
                     clearActive();
                     const first = timeSlotButtons[0];
                     first.classList.add('active');
                     reservationTime.value = first.dataset.time;
                  } else {
                     reservationTime.value = '';
                  }
               }
            } catch (err) {
               console.error('Failed to fetch slot availability', err);
            }
         }

         // react to date changes
         const dateInput = document.querySelector('input[name="reservation_date"]');
         if (dateInput) {
            dateInput.addEventListener('change', function () {
               const d = this.value || new Date().toISOString().slice(0,10);
               fetchAndUpdateSlots(d);
            });
         }

         customToggle.addEventListener('click', function () {
            clearActive();
            customContainer.style.display = customContainer.style.display === 'none' ? 'block' : 'none';
            if (customContainer.style.display === 'block') {
               customInput.focus();
               // clear hidden value until user picks
               reservationTime.value = '';
            } else {
               // if toggled off, restore default slot
               const activeBtn = document.querySelector('.time-slot-btn.active:not(.disabled)');
               if (activeBtn) reservationTime.value = activeBtn.dataset.time;
            }
         });

         customInput && customInput.addEventListener('change', function () {
            if (this.value) {
               // value is like HH:MM
               reservationTime.value = this.value;
            }
         });

         // Function to load available tables based on date and time
         async function loadAvailableTables(date, time) {
            const tableSelect = document.getElementById('tableSelect');
            const tableLoading = document.getElementById('tableLoading');
            const tableMessage = document.getElementById('tableMessage');
            
            if (!tableSelect || !date || !time) return;

            tableLoading.style.display = 'block';
            tableMessage.innerHTML = '';
            
            try {
               const res = await fetch(`/restaurants/${restaurantId}/available-tables?date=${date}&time=${time}`);
               if (!res.ok) {
                  throw new Error('Không thể tải danh sách bàn');
               }
               
               const data = await res.json();
               
               // Clear existing options
               tableSelect.innerHTML = '';
               
               // Add available tables
               if (data.available && data.available.length > 0) {
                  data.available.forEach(table => {
                     const option = document.createElement('option');
                     option.value = table.id;
                     option.textContent = `${table.title} (${table.seats} chỗ)`;
                     tableSelect.appendChild(option);
                  });
                  
                  tableMessage.innerHTML = `<div class="alert alert-success alert-sm mb-0 mt-2">
                     <i class="fas fa-check-circle me-1"></i>Có ${data.available.length} bàn khả dụng
                  </div>`;
               } else {
                  tableMessage.innerHTML = `<div class="alert alert-warning alert-sm mb-0 mt-2">
                     <i class="fas fa-exclamation-triangle me-1"></i>Không có bàn khả dụng cho thời gian này
                  </div>`;
               }
               
               // Show unavailable tables info
               if (data.unavailable && data.unavailable.length > 0) {
                  const unavailableInfo = data.unavailable.map(t => {
                     let info = `${t.title}`;
                     if (t.reservation) {
                        const date = new Date(t.reservation.date).toLocaleDateString('vi-VN');
                        info += ` (Đã đặt: ${date} lúc ${t.reservation.time})`;
                     } else if (t.reason) {
                        info += ` (${t.reason})`;
                     }
                     return info;
                  }).join(', ');
                  tableMessage.innerHTML += `<div class="alert alert-info alert-sm mb-0 mt-2">
                     <i class="fas fa-info-circle me-1"></i>Bàn không khả dụng: ${unavailableInfo}
                  </div>`;
               }
               
            } catch (err) {
               console.error('Failed to load tables', err);
               tableMessage.innerHTML = `<div class="alert alert-danger alert-sm mb-0 mt-2">
                  <i class="fas fa-exclamation-circle me-1"></i>Lỗi khi tải danh sách bàn
               </div>`;
            } finally {
               tableLoading.style.display = 'none';
            }
         }

         // Load tables when date changes
         if (dateInput) {
            dateInput.addEventListener('change', function () {
               const date = this.value || new Date().toISOString().slice(0,10);
               const time = reservationTime.value;
               if (date && time) {
                  loadAvailableTables(date, time);
               }
            });
         }


         // Load tables when custom time input changes
         if (customInput) {
            customInput.addEventListener('change', function () {
               if (this.value) {
                  const date = dateInput ? dateInput.value : new Date().toISOString().slice(0,10);
                  if (date && this.value) {
                     loadAvailableTables(date, this.value);
                  }
               }
            });
         }

         // Initial load of tables on modal open
         const bookingModal = document.getElementById('bookingModal');
         if (bookingModal) {
            bookingModal.addEventListener('shown.bs.modal', function () {
               // Wait a bit for default time to be set
               setTimeout(function() {
                  const date = dateInput ? dateInput.value : new Date().toISOString().slice(0,10);
                  const time = reservationTime ? reservationTime.value : null;
                  if (date && time) {
                     loadAvailableTables(date, time);
                  }
               }, 100);
            });
         }

      });
      </script>
         @endif
      @endauth

      {{-- Script lọc món ăn theo danh mục --}}
      <script>
      document.addEventListener('DOMContentLoaded', function () {
         const filterButtons = document.querySelectorAll('.filter-category-btn');
         const menuItems = document.querySelectorAll('.menu-item');
         const menuContainer = document.getElementById('menuContainer');
         const noMenuMessage = document.getElementById('noMenuMessage');
         
         if (filterButtons.length > 0) {
            filterButtons.forEach(btn => {
               btn.addEventListener('click', function () {
                  // Remove active class from all buttons
                  filterButtons.forEach(b => b.classList.remove('active'));
                  // Add active class to clicked button
                  this.classList.add('active');
                  
                  const selectedCategory = this.dataset.category;
                  
                  let visibleCount = 0;
                  
                  // Filter menu items
                  menuItems.forEach(item => {
                     const categoryId = item.dataset.categoryId;
                     
                     if (selectedCategory === 'all' || categoryId == selectedCategory) {
                        item.style.display = '';
                        visibleCount++;
                     } else {
                        item.style.display = 'none';
                     }
                  });
                  
                  // Show/hide no menu message
                  if (visibleCount === 0) {
                     if (menuContainer) menuContainer.style.display = 'none';
                     if (noMenuMessage) noMenuMessage.style.display = 'block';
                  } else {
                     if (menuContainer) menuContainer.style.display = '';
                     if (noMenuMessage) noMenuMessage.style.display = 'none';
                  }
               });
            });
         }
      });
      </script>
<style>
    .modal-content {
        border-radius: var(--border-radius) !important;
    }
    
    .form-control, .form-select {
        border-radius: 10px;
        border: 2px solid #e9ecef;
        padding: 0.75rem 1rem;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }
    
    .time-slot-btn.active {
        background-color: var(--primary-color) !important;
        border-color: var(--primary-color) !important;
        color: white !important;
    }
</style>

            {{-- Tabs điều hướng --}}
            <ul class="nav nav-tabs mb-4 border-0" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-top" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab">
                        <i class="fas fa-info-circle me-2"></i>Chi tiết nhà hàng
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-top" id="menu1-tab" data-bs-toggle="tab" data-bs-target="#menu1" type="button" role="tab">
                        <i class="fas fa-utensils me-2"></i>Xem món
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-top" id="menu2-tab" data-bs-toggle="tab" data-bs-target="#menu2" type="button" role="tab">
                        <i class="fas fa-chair me-2"></i>Xem bàn
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-top" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab">
                        <i class="fas fa-star me-2"></i>Đánh giá
                        @if($totalReviews > 0)
                            <span class="badge bg-primary ms-1">{{ $totalReviews }}</span>
                        @endif
                    </button>
                </li>
            </ul>

            {{-- Nội dung từng tab --}}
            <div class="tab-content">
                {{-- Tab Chi tiết nhà hàng --}}
                <div class="tab-pane fade show active" id="home" role="tabpanel">
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--border-radius);">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">
                                <i class="fas fa-info-circle text-primary me-2"></i>Giới thiệu nhà hàng
                            </h5>
                            <div class="text-muted" style="line-height: 1.8;">{!! $restaurant->description !!}</div>
                        </div>
                    </div>
                    
                    @if($galleries->count() > 0)
                    <div class="card border-0 shadow-sm" style="border-radius: var(--border-radius);">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4">
                                <i class="fas fa-images text-primary me-2"></i>Hình ảnh nhà hàng
                            </h5>
                            <div class="row g-3">
                                @foreach ($galleries as $key => $gallery)
                                    <div class="col-6 col-md-4">
                                        <a href="{{ asset('uploads/galleries/' . $gallery->image) }}"
                                           data-lightbox="restaurant-gallery"
                                           data-title="{{ $gallery->title }}">
                                            <img class="img-fluid rounded shadow-sm w-100"
                                               src="{{ asset('uploads/galleries/' . $gallery->image) }}"
                                               alt="{{ $gallery->title }}"
                                               style="height: 200px; object-fit: cover;">
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                {{-- Tab Chọn món --}}
                <div class="tab-pane fade" id="menu1" role="tabpanel">
                    {{-- Bộ lọc món ăn --}}
                    @if($foodCategories->count() > 0)
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--border-radius);">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <label class="mb-0 fw-semibold me-2">
                                    <i class="fas fa-filter text-primary me-2"></i>Lọc theo danh mục:
                                </label>
                                <button type="button" class="btn btn-sm btn-outline-primary filter-category-btn active" data-category="all">
                                    <i class="fas fa-list me-1"></i>Tất cả
                                </button>
                                @foreach($foodCategories as $foodCategory)
                                    <button type="button" class="btn btn-sm btn-outline-primary filter-category-btn" data-category="{{ $foodCategory->id }}">
                                        <i class="fas fa-tag me-1"></i>{{ $foodCategory->name }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <div class="row g-4" id="menuContainer">
                        @foreach($menus as $menu)  
                            <div class="col-lg-3 col-md-4 col-sm-6 menu-item" 
                                 data-category-id="{{ $menu->food_category_id ?? 'no-category' }}"
                                 data-category-name="{{ $menu->foodCategory ? $menu->foodCategory->name : 'Chưa phân loại' }}">
                                <div class="card border-0 shadow-sm h-100 restaurant-card" style="border-radius: var(--border-radius);">
                                    <div class="card-body text-center p-4">
                                        <img src="{{ asset('uploads/menus/' . $menu->image) }}"
                                             alt="{{ $menu->name }}"
                                             class="rounded mb-3"
                                             style="width: 120px; height: 120px; object-fit: cover;">
                                        <h6 class="fw-bold mb-2">{{ $menu->name }}</h6>
                                        @if($menu->foodCategory)
                                            <p class="text-muted small mb-2" style="font-size: 0.85rem;">
                                                <i class="fas fa-tag me-1"></i>{{ $menu->foodCategory->name }}
                                            </p>
                                        @endif
                                        <span class="badge bg-primary mb-2" style="font-size: 1rem; padding: 0.5rem 1rem;">
                                            {{ number_format($menu->price, 0, ',', '.') }}₫
                                        </span>
                                        <p class="text-muted small mb-0" style="font-size: 0.85rem;">{!! $menu->description !!}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div id="noMenuMessage" class="text-center py-5" style="display: none;">
                        <i class="fas fa-utensils" style="font-size: 4rem; color: var(--text-muted); opacity: 0.3;"></i>
                        <h5 class="mt-3 mb-2" style="color: var(--text-muted);">Không có món ăn</h5>
                        <p class="text-muted">Không tìm thấy món ăn nào trong danh mục đã chọn</p>
                    </div>
                </div>
                {{-- Tab Đặt bàn --}}
                <div class="tab-pane fade" id="menu2" role="tabpanel">
                    <div class="row g-4">
                        @forelse ($tables as $table)
                            <div class="col-md-4">
                                <div class="card border-0 shadow-sm h-100" style="border-radius: var(--border-radius); {{ $table->status == 'available' ? 'border: 2px solid #198754;' : '' }}">
                                    <div class="card-body p-4">
                                        <h5 class="fw-bold mb-3">
                                            <i class="fas fa-chair text-primary me-2"></i>{{ $table->title }} ({{ $table->seats }} chỗ)
                                        </h5>
                                        <div class="restaurant-info mb-2">
                                            <i class="fas fa-tag"></i>
                                            <span>
                                                <strong>Loại:</strong>
                                                @switch($table->type)
                                                    @case('indoor') Trong nhà @break
                                                    @case('outdoor') Ngoài trời @break
                                                    @case('VIP') VIP @break
                                                    @default {{ $table->type }}
                                                @endswitch
                                            </span>
                                        </div>
                                        @if($table->note)
                                        <div class="restaurant-info mb-2">
                                            <i class="fas fa-sticky-note"></i>
                                            <span class="text-muted">{{ $table->note }}</span>
                                        </div>
                                        @endif
                                        
                                        @if(isset($tableReservations[$table->id]))
                                        <div class="restaurant-info mb-3">
                                            <i class="fas fa-calendar-check text-warning"></i>
                                            <span class="text-muted">
                                                <strong>Đã đặt trước:</strong> 
                                                {{ $tableReservations[$table->id]['date_formatted'] }} 
                                                lúc {{ $tableReservations[$table->id]['time'] }}
                                            </span>
                                        </div>
                                        @endif
                                        
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="badge 
                                                @if ($table->status == 'available') bg-success 
                                                @elseif ($table->status == 'occupied') bg-danger 
                                                @else bg-warning text-dark @endif">
                                                @switch($table->status)
                                                    @case('available') <i class="fas fa-check me-1"></i>Còn chỗ @break
                                                    @case('occupied') <i class="fas fa-times me-1"></i>Đã có người @break
                                                    @case('reserved') <i class="fas fa-clock me-1"></i>Đã đặt trước @break
                                                    @default {{ $table->status }}
                                                @endswitch
                                            </span>
                                            
                                            @if ($table->status == 'available')
                                                @auth
                                                    @if(auth()->check() && auth()->user()->role !== 'restaurant')
                                                        <button class="btn btn-primary btn-sm select-table-btn rounded-pill"
                                                              data-id="{{ $table->id }}"
                                                              data-name="{{ $table->title }}">
                                                           <i class="fas fa-check me-1"></i>Chọn bàn
                                                        </button>
                                                    @else
                                                        <button class="btn btn-secondary btn-sm rounded-pill" disabled>Chỉ dành cho khách hàng</button>
                                                    @endif
                                                @else
                                                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm rounded-pill">Đăng nhập</a>
                                                @endauth
                                            @else
                                                <button class="btn btn-secondary btn-sm rounded-pill" disabled>Hết bàn</button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="text-center py-5">
                                    <i class="fas fa-chair" style="font-size: 4rem; color: var(--text-muted); opacity: 0.3;"></i>
                                    <p class="text-muted mt-3">Hiện chưa có bàn nào được thêm.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Tab Đánh giá --}}
                <div class="tab-pane fade" id="reviews" role="tabpanel">
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--border-radius);">
                        <div class="card-body p-4">
                            {{-- Header với số sao trung bình --}}
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <h5 class="fw-bold mb-2">
                                        <i class="fas fa-star text-warning me-2"></i>Đánh giá nhà hàng
                                    </h5>
                                    @if($totalReviews > 0)
                                        <div class="d-flex align-items-center gap-3">
                                            <div>
                                                <div class="d-flex align-items-center">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        @if($i <= round($averageRating))
                                                            <i class="fas fa-star text-warning" style="font-size: 1.5rem;"></i>
                                                        @elseif($i - 0.5 <= $averageRating)
                                                            <i class="fas fa-star-half-alt text-warning" style="font-size: 1.5rem;"></i>
                                                        @else
                                                            <i class="far fa-star text-muted" style="font-size: 1.5rem;"></i>
                                                        @endif
                                                    @endfor
                                                </div>
                                                <div class="mt-2">
                                                    <strong style="font-size: 1.2rem;">{{ number_format($averageRating, 1) }}</strong>
                                                    <span class="text-muted">/ 5.0</span>
                                                    <span class="text-muted ms-2">({{ $totalReviews }} đánh giá)</span>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-muted mb-0">Chưa có đánh giá nào</p>
                                    @endif
                                </div>
                            </div>

                            {{-- Form đánh giá (chỉ hiển thị nếu user có quyền) --}}
                            @auth
                                @if($canReview)
                                    <div class="card bg-light mb-4" style="border-radius: var(--border-radius);">
                                        <div class="card-body p-4">
                                            @if($userReview)
                                                <h6 class="fw-bold mb-3">
                                                    <i class="fas fa-edit me-2"></i>Chỉnh sửa đánh giá của bạn
                                                </h6>
                                                <form action="{{ route('reviews.update', $userReview->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Đánh giá của bạn:</label>
                                                        <div class="rating-input mb-2">
                                                            @for($i = 5; $i >= 1; $i--)
                                                                <input type="radio" name="rating" id="rating-edit-{{ $i }}" value="{{ $i }}" {{ $userReview->rating == $i ? 'checked' : '' }} required>
                                                                <label for="rating-edit-{{ $i }}" class="star-label">
                                                                    <i class="fas fa-star"></i>
                                                                </label>
                                                            @endfor
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="comment-edit" class="form-label fw-bold">Bình luận:</label>
                                                        <textarea class="form-control" id="comment-edit" name="comment" rows="3" placeholder="Chia sẻ trải nghiệm của bạn...">{{ old('comment', $userReview->comment) }}</textarea>
                                                    </div>
                                                    <div class="d-flex gap-2">
                                                        <button type="submit" class="btn btn-primary">
                                                            <i class="fas fa-save me-1"></i>Cập nhật đánh giá
                                                        </button>
                                                        <form action="{{ route('reviews.destroy', $userReview->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Bạn chắc chắn muốn xóa đánh giá này?')">
                                                                <i class="fas fa-trash me-1"></i>Xóa đánh giá
                                                            </button>
                                                        </form>
                                                    </div>
                                                </form>
                                            @else
                                                <h6 class="fw-bold mb-3">
                                                    <i class="fas fa-star me-2"></i>Viết đánh giá
                                                </h6>
                                                <form action="{{ route('reviews.store', $restaurant->id) }}" method="POST">
                                                    @csrf
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Đánh giá của bạn:</label>
                                                        <div class="rating-input mb-2">
                                                            @for($i = 5; $i >= 1; $i--)
                                                                <input type="radio" name="rating" id="rating-{{ $i }}" value="{{ $i }}" required>
                                                                <label for="rating-{{ $i }}" class="star-label">
                                                                    <i class="fas fa-star"></i>
                                                                </label>
                                                            @endfor
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="comment" class="form-label fw-bold">Bình luận:</label>
                                                        <textarea class="form-control" id="comment" name="comment" rows="3" placeholder="Chia sẻ trải nghiệm của bạn...">{{ old('comment') }}</textarea>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="fas fa-paper-plane me-1"></i>Gửi đánh giá
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @elseif(auth()->user()->role === 'customer')
                                    <div class="alert alert-info mb-4" style="border-radius: var(--border-radius);">
                                        <i class="fas fa-info-circle me-2"></i>Bạn chỉ có thể đánh giá sau khi có đơn hàng đã hoàn thành tại nhà hàng này.
                                    </div>
                                @endif
                            @else
                                <div class="alert alert-warning mb-4" style="border-radius: var(--border-radius);">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <a href="{{ route('login') }}" class="alert-link">Đăng nhập</a> để đánh giá nhà hàng.
                                </div>
                            @endauth

                            {{-- Danh sách đánh giá --}}
                            @if($reviews->count() > 0)
                                <div class="reviews-list">
                                    <h6 class="fw-bold mb-3">Tất cả đánh giá ({{ $totalReviews }})</h6>
                                    @foreach($reviews as $review)
                                        <div class="card border mb-3" style="border-radius: var(--border-radius);">
                                            <div class="card-body p-4">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <div>
                                                        <div class="d-flex align-items-center mb-2">
                                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px; font-size: 0.9rem;">
                                                                {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                                            </div>
                                                            <div>
                                                                <strong>{{ $review->user->name }}</strong>
                                                                <div class="text-muted small">{{ $review->created_at->format('d/m/Y H:i') }}</div>
                                                            </div>
                                                        </div>
                                                        <div class="rating-display mb-2">
                                                            @for($i = 1; $i <= 5; $i++)
                                                                @if($i <= $review->rating)
                                                                    <i class="fas fa-star text-warning"></i>
                                                                @else
                                                                    <i class="far fa-star text-muted"></i>
                                                                @endif
                                                            @endfor
                                                        </div>
                                                    </div>
                                                    @auth
                                                        @if($review->user_id === auth()->id() || auth()->user()->role === 'admin')
                                                            <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn chắc chắn muốn xóa đánh giá này?')">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endauth
                                                </div>
                                                @if($review->comment)
                                                    <p class="mb-0">{{ $review->comment }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach

                                    {{-- Phân trang --}}
                                    <div class="mt-4">
                                        {{ $reviews->links() }}
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-star" style="font-size: 4rem; color: var(--text-muted); opacity: 0.3;"></i>
                                    <p class="text-muted mt-3">Chưa có đánh giá nào</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            <div class="sticky-top" style="top: 100px;">
                {{-- Nhà hàng liên quan --}}
                @if($related_restaurant->count() > 0)
                <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--border-radius);">
                    <div class="card-body">
                        <h5 class="fw-bold mb-4">
                            <i class="fas fa-utensils text-primary me-2"></i>Nhà hàng liên quan
                        </h5>
                        <div class="d-flex flex-column gap-3">
                            @foreach ($related_restaurant as $related)
                                <div class="restaurant-card card border-0 shadow-sm" style="border-radius: var(--border-radius);">
                                    <a href="{{ route('chi-tiet-restaurant', [$related->slug]) }}" class="text-decoration-none">
                                        <img src="{{ asset('uploads/restaurants/' . $related->image) }}"
                                             class="card-img-top"
                                             alt="{{ $related->title }}"
                                             style="height: 180px; object-fit: cover;">
                                    </a>
                                    <div class="card-body">
                                        <h6 class="card-title mb-2">
                                            <a href="{{ route('chi-tiet-restaurant', [$related->slug]) }}" class="text-decoration-none text-dark">
                                                {{ $related->title }}
                                            </a>
                                        </h6>
                                        <div class="restaurant-info mb-2">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <span class="text-muted small">{{ Str::limit($related->address, 40) }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            @if ($related->status === 'mo_cua')
                                                <span class="status-badge status-open small">
                                                    <i class="fas fa-check-circle me-1"></i>Đang mở cửa
                                                </span>
                                            @else
                                                <span class="status-badge status-closed small">
                                                    <i class="fas fa-times-circle me-1"></i>Đang đóng cửa
                                                </span>
                                            @endif
                                            <a href="{{ route('chi-tiet-restaurant', [$related->slug]) }}" class="btn btn-primary btn-sm rounded-pill">
                                                <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
         </div>
      </div>
      <style>
.menu-card {
   transition: transform 0.3s ease, box-shadow 0.3s ease;
   border: 1px solid #000 !important; /* Đảm bảo đường viền đen */
}

.menu-card:hover {
   transform: translateY(-5px);
   box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
   z-index: 10;
}
   .menu-description {
      max-height: 40px;
      overflow: hidden;
      text-overflow: ellipsis;
      line-height: 1.4;
   }
   .card-title {
    font-size: 1.1rem;
}
.badge {
    font-size: 0.9rem;
    padding: 0.5em 0.75em;
}
.text-purple {
    color:rgb(15, 4, 62); 
</style>
@auth
    @if(auth()->check() && auth()->user()->role !== 'restaurant')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.select-table-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const tableId = this.dataset.id;
            const bookingModal = document.getElementById('bookingModal');
            if (!bookingModal) return;
            
            // Chọn bàn trong select multiple
            const tableSelect = document.querySelector('#bookingModal select[name="table_ids[]"]');
            if (tableSelect) {
                // Tìm option có value = tableId và select nó
                const option = Array.from(tableSelect.options).find(opt => opt.value == tableId);
                if (option) {
                    option.selected = true;
                }
            }
            
            // Mở modal
            const bookingModal = new bootstrap.Modal(document.getElementById('bookingModal'));
            bookingModal.show();
        });
    });
});
</script>
    @endif
@endauth
@auth
    @if(auth()->check() && auth()->user()->role !== 'restaurant')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const totalPriceEl = document.getElementById('totalPrice');
        if (!totalPriceEl) return;

        const priceMap = {
            @if(isset($menus) && count($menus) > 0)
                @foreach ($menus as $menu)
                    {{ $menu->id }}: {{ $menu->price }},
                @endforeach
            @endif
        };

        const inputs = document.querySelectorAll('input[name^="menus"]');

        function formatCurrency(amount) {
            return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount);
        }

        function calculateTotal() {
            let total = 0;
            inputs.forEach(input => {
                const match = input.name.match(/\d+/);
                if (match) {
                    const menuId = match[0];
                    const quantity = parseInt(input.value) || 0;
                    if (priceMap[menuId]) {
                        total += priceMap[menuId] * quantity;
                    }
                }
            });
            totalPriceEl.textContent = formatCurrency(total);
        }

        inputs.forEach(input => {
            input.addEventListener('input', calculateTotal);
        });

        // Tính ngay từ đầu nếu có giá trị sẵn
        calculateTotal();
    });
</script>
    @endif
@endauth
<style>
.text-muted {
    word-break: break-word;
}
</style>
@auth
    @if(auth()->check() && auth()->user()->role !== 'restaurant')
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
   const menuInputs = document.querySelectorAll('.menu-input');
   const totalPriceDiv = document.getElementById('totalPrice');
   
   if (!totalPriceDiv || menuInputs.length === 0) return;

   function calculateTotal() {
      let total = 0;
      menuInputs.forEach(input => {
         const price = parseInt(input.dataset.price) || 0;
         const quantity = parseInt(input.value) || 0;
         total += price * quantity;
      });
      totalPriceDiv.textContent = new Intl.NumberFormat('vi-VN').format(total) + '₫';
   }

   menuInputs.forEach(input => {
      input.addEventListener('input', calculateTotal);
   });

   // Tính lại khi modal hiển thị
   const bookingModal = document.getElementById('bookingModal');
   if (bookingModal) {
       bookingModal.addEventListener('shown.bs.modal', calculateTotal);
   }
   
   // Tính ngay từ đầu
   calculateTotal();
});
</script>
@endpush
    @endif
@endauth

{{-- CSS cho rating stars --}}
<style>
    .rating-input {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 5px;
    }
    
    .rating-input input[type="radio"] {
        display: none;
    }
    
    .rating-input label.star-label {
        cursor: pointer;
        font-size: 2rem;
        color: #ddd;
        transition: color 0.2s;
    }
    
    .rating-input label.star-label:hover,
    .rating-input label.star-label:hover ~ label.star-label {
        color: #ffc107;
    }
    
    .rating-input input[type="radio"]:checked ~ label.star-label {
        color: #ffc107;
    }
    
    .rating-input input[type="radio"]:checked + label.star-label ~ label.star-label {
        color: #ffc107;
    }
    
    .rating-display i {
        font-size: 1rem;
    }
</style>

{{-- JavaScript cho rating --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Highlight stars on hover
    const ratingInputs = document.querySelectorAll('.rating-input');
    ratingInputs.forEach(ratingInput => {
        const labels = ratingInput.querySelectorAll('label.star-label');
        labels.forEach((label, index) => {
            label.addEventListener('mouseenter', function() {
                const value = 5 - index;
                labels.forEach((l, i) => {
                    if (5 - i <= value) {
                        l.style.color = '#ffc107';
                    } else {
                        l.style.color = '#ddd';
                    }
                });
            });
        });
        
        ratingInput.addEventListener('mouseleave', function() {
            const checked = ratingInput.querySelector('input[type="radio"]:checked');
            if (checked) {
                const value = parseInt(checked.value);
                labels.forEach((l, i) => {
                    if (5 - i <= value) {
                        l.style.color = '#ffc107';
                    } else {
                        l.style.color = '#ddd';
                    }
                });
            } else {
                labels.forEach(l => l.style.color = '#ddd');
            }
        });
        
        // Update on change
        const inputs = ratingInput.querySelectorAll('input[type="radio"]');
        inputs.forEach(input => {
            input.addEventListener('change', function() {
                const value = parseInt(this.value);
                labels.forEach((l, i) => {
                    if (5 - i <= value) {
                        l.style.color = '#ffc107';
                    } else {
                        l.style.color = '#ddd';
                    }
                });
            });
        });
    });
});
</script>

@endsection
