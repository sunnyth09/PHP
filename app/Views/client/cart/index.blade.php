@extends('layouts.master')

@section('title', $title)

@section('content')
<div class="row">
    <div class="col-12 mt-4">
        <h2 class="mb-4">Giỏ hàng</h2>

        @if(count($cartItems) > 0)
        <!-- Form is kept for structure but submission is handled via JS for updates -->
        <form id="cart-form" action="/cart/update" method="POST">
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">
                                <input type="checkbox" id="select-all" class="form-check-input">
                            </th>
                            <th style="width: 100px;">Ảnh</th>
                            <th>Sản phẩm</th>
                            <th>Phân loại</th>
                            <th>Đơn giá</th>
                            <th style="width: 150px;">Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Xóa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cartItems as $item)
                        <tr class="cart-item" data-id="{{ $item['id'] }}">
                            <td>
                                <input type="checkbox" name="selected_items[]" value="{{ $item['id'] }}" class="form-check-input select-item">
                            </td>
                            <td>
                                <img src="{{ $item['image'] ?? 'https://placehold.co/100?text=No+Img' }}" alt="" class="img-fluid" style="height: 80px; object-fit: cover;">
                            </td>
                            <td class="text-start">
                                <a href="/product/{{ $item['slug'] }}" class="text-decoration-none text-dark fw-bold">{{ $item['name'] }}</a>
                            </td>
                            <td>
                                {{ $item['color'] }} / {{ $item['size'] }}
                            </td>
                            <td data-price="{{ $item['price'] }}">
                                {{ number_format($item['price'], 0, ',', '.') }} đ
                            </td>
                            <td>
                                <input type="number"
                                    name="quantity[{{ $item['id'] }}]"
                                    value="{{ $item['quantity'] }}"
                                    min="1"
                                    max="{{ $item['max_stock'] }}"
                                    class="form-control text-center quantity-input"
                                    data-price="{{ $item['price'] }}">
                            </td>
                            <td class="fw-bold subtotal">
                                {{ number_format($item['subtotal'], 0, ',', '.') }} đ
                            </td>
                            <td>
                                <a href="/cart/remove/{{ $item['id'] }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa sản phẩm này?')">Xóa</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row mt-4">
                <div class="col-md-6">
                    <a href="/shop" class="btn btn-outline-dark"><i class="fa-solid fa-arrow-left me-2"></i>Tiếp tục mua sắm</a>
                </div>
                <div class="col-md-6 text-end">
                    <h4 class="fw-bold mb-3">Tổng tiền: <span class="text-danger" id="total-amount">0 đ</span></h4>
                    <!-- Removed Update Button -->
                    <a href="/checkout" class="btn btn-dark" id="checkout-btn">Tiến hành thanh toán</a>
                </div>
            </div>
        </form>
        @else
        <div class="text-center py-5">
            <h4 class="text-muted">Giỏ hàng của bạn đang trống!</h4>
            <a href="/shop" class="btn btn-primary mt-3">Mua sắm ngay</a>
        </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = document.querySelectorAll('.quantity-input');
        const checkboxes = document.querySelectorAll('.select-item');
        const selectAll = document.getElementById('select-all');
        const totalEl = document.getElementById('total-amount');

        // Initial Calculation
        updateTotal();

        // Quantity Change Event
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                updateLineItem(this);
                updateTotal();
                debouncedUpdateCart();
            });
        });

        // Checkbox Change Event
        checkboxes.forEach(chk => {
            chk.addEventListener('change', function() {
                updateTotal();
                updateSelectAllState();
            });
        });

        // Select All Event
        if (selectAll) {
            selectAll.addEventListener('change', function() {
                const isChecked = this.checked;
                checkboxes.forEach(chk => {
                    chk.checked = isChecked;
                });
                updateTotal();
            });
        }

        function updateSelectAllState() {
            if (selectAll) {
                const allChecked = Array.from(checkboxes).every(chk => chk.checked);
                selectAll.checked = allChecked;
            }
        }

        function formatMoney(amount) {
            return new Intl.NumberFormat('vi-VN', {
                style: 'currency',
                currency: 'VND'
            }).format(amount).replace('₫', 'đ');
        }

        function updateLineItem(input) {
            const price = parseFloat(input.getAttribute('data-price'));
            const qty = parseInt(input.value);
            const row = input.closest('tr');
            const subtotalEl = row.querySelector('.subtotal');

            if (qty > 0) {
                const newSubtotal = price * qty;
                subtotalEl.innerText = formatMoney(newSubtotal);
            }
        }

        function updateTotal() {
            let total = 0;
            document.querySelectorAll('.cart-item').forEach(row => {
                const checkbox = row.querySelector('.select-item');
                if (checkbox && checkbox.checked) {
                    const input = row.querySelector('.quantity-input');
                    const price = parseFloat(input.getAttribute('data-price'));
                    const qty = parseInt(input.value);
                    if (qty > 0) {
                        total += price * qty;
                    }
                }
            });
            totalEl.innerText = formatMoney(total);
        }

        let timeout;

        function debouncedUpdateCart() {
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                const form = document.getElementById('cart-form');
                const formData = new FormData(form);

                fetch('/cart/update', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => {
                        if (!response.redirected) {
                            // console.log('Updated');
                        }
                    })
                    .catch(err => console.error(err));
            }, 500);
        }
    });
</script>
@endsection