@extends('layouts.app')

@section('title', 'POS')
@section('page-title', 'Point of Sale')

@section('content')
<div class="pos-layout">
    {{-- Left: products --}}
    <div>
        <div class="card mb-3">
            <input type="search" id="productSearch" class="form-control" placeholder="Search products by name or SKU..." aria-label="Search products">
            <div class="chip-row" id="categoryChips">
                <button type="button" class="chip active" data-category="all">All</button>
                @foreach($categories->take(5) as $category)
                    <button type="button" class="chip" data-category="{{ $category->id }}">{{ $category->name }}</button>
                @endforeach
                @if($categories->count() > 5)
                    <button type="button" class="chip" id="moreCategoriesBtn">More (+{{ $categories->count() - 5 }})</button>
                    <span id="extraCategories" class="hidden" style="display:contents;">
                        @foreach($categories->skip(5) as $category)
                            <button type="button" class="chip" data-category="{{ $category->id }}">{{ $category->name }}</button>
                        @endforeach
                    </span>
                @endif
            </div>
        </div>

        <div class="product-grid" id="productGrid">
            @forelse($products as $product)
                <button type="button" class="product-card"
                        data-id="{{ $product->id }}"
                        data-name="{{ $product->name }}"
                        data-price="{{ $product->selling_price }}"
                        data-stock="{{ $product->stock }}"
                        data-category="{{ $product->category_id }}"
                        data-search="{{ strtolower($product->name . ' ' . $product->sku) }}"
                        {{ $product->stock <= 0 ? 'disabled' : '' }}>
                    <span class="pc-name">{{ $product->name }}</span>
                    <span class="pc-price">{{ format_peso($product->selling_price) }}</span>
                    <span class="pc-stock {{ $product->stock <= 0 ? 'out' : '' }}">
                        {{ $product->stock <= 0 ? 'Out of stock' : $product->stock . ' in stock' }}
                    </span>
                </button>
            @empty
                <p class="muted">No active products available.</p>
            @endforelse
        </div>
        <p class="muted small mt-3" id="noResults" style="display:none;">No products match your search.</p>
    </div>

    {{-- Right: current sale --}}
    <div class="card sale-panel">
        <div class="card-head">
            <div>
                <h2>Current Sale</h2>
                <div class="muted">Cash or GCash</div>
            </div>
        </div>

        <ul class="sale-lines" id="saleLines">
            <li class="sale-empty" id="saleEmpty">No items yet. Tap a product to add it.</li>
        </ul>

        <div class="sale-totals">
            <div class="sale-row">
                <span>Subtotal</span>
                <span class="sale-amount" id="subtotalDisplay">₱0.00</span>
            </div>
            <div class="sale-row hidden" id="discountRow">
                <span id="discountLabel">Discount</span>
                <span class="sale-amount" id="discountDisplay">₱0.00</span>
            </div>
            <div class="sale-row grand">
                <span>Total</span>
                <span class="sale-amount" id="totalDisplay">₱0.00</span>
            </div>
        </div>

        <div class="form-group mt-3 mb-2">
            <label for="discountType">Discount</label>
            <select id="discountType" class="form-select">
                <option value="">No discount</option>
                <option value="PWD">PWD · 20%</option>
                <option value="Senior">Senior Citizen · 20%</option>
            </select>
        </div>

        <div class="form-group mt-3 mb-2">
            <label for="paymentMethod">Payment Method</label>
            <select id="paymentMethod" class="form-select">
                <option value="Cash">Cash</option>
                <option value="GCash">GCash</option>
            </select>
        </div>

        <div id="cashPaymentFields">
        <div class="form-group mt-3 mb-2">
            <label for="tenderedInput">Cash Tendered</label>
            <input type="number" id="tenderedInput" class="form-control" min="0" step="0.01" placeholder="0.00" inputmode="decimal">
        </div>

        <div class="sale-totals">
            <div class="sale-row change-due">
                <span>Change Due</span>
                <span class="sale-amount" id="changeDisplay">₱0.00</span>
            </div>
        </div>
        <p class="short-msg hidden" id="shortMsg"></p>
        </div>

        <div class="form-group mt-3 mb-2 hidden" id="gcashPaymentFields">
            <label for="paymentReference">GCash Reference Number</label>
            <input type="text" id="paymentReference" class="form-control" maxlength="64" placeholder="Enter GCash reference number" autocomplete="off">
            <p class="muted small">Confirm the payment in GCash before completing this sale.</p>
        </div>

        <button type="button" class="btn btn-primary btn-block mt-3" id="completeSaleBtn" disabled>Complete Sale</button>
        <button type="button" class="btn btn-outline btn-block mt-2" id="clearSaleBtn">Clear Sale</button>
    </div>
</div>

{{-- Receipt modal --}}
<div class="modal-backdrop" id="receiptModal" role="dialog" aria-modal="true" aria-labelledby="receiptModalTitle">
    <div class="modal receipt-modal">
        <button type="button" class="close-x" onclick="closeReceiptModal()" aria-label="Close">&times;</button>
        <h2 id="receiptModalTitle" class="sr-only">Sale receipt</h2>
        <div class="receipt receipt-preview">
            <div class="receipt-brand">
                <img src="{{ asset('images/logo.png') }}" alt="AQUITIANE logo">
                <h1>AQUITIANE</h1>
                <p class="receipt-sub">Retail Sales &amp; Inventory</p>
            </div>
            <div class="receipt-heading">CASH RECEIPT</div>
            <div class="receipt-meta">
                <div class="sale-row"><span>Receipt No.</span><strong class="receipt-number" id="receiptNo"></strong></div>
                <div class="sale-row"><span>Date</span><span id="receiptDate"></span></div>
                <div class="sale-row"><span>Cashier</span><span id="receiptCashier"></span></div>
            </div>
            <table>
                <thead>
                    <tr><th>Description</th><th class="num">Qty</th><th class="num">Price</th><th class="num">Amount</th></tr>
                </thead>
                <tbody id="receiptItems"></tbody>
            </table>
            <div class="receipt-total">
                <div class="sale-row"><span>Subtotal</span><span id="receiptSubtotal"></span></div>
                <div class="sale-row hidden" id="receiptDiscountRow"><span id="receiptDiscountLabel">Discount</span><span id="receiptDiscount"></span></div>
                <div class="sale-row grand"><span>Total</span><span id="receiptTotal"></span></div>
                <div class="receipt-divider"></div>
                <div class="sale-row"><span>Payment</span><span id="receiptMethod"></span></div>
                <div class="sale-row" id="receiptPaymentRow"><span id="receiptPaymentLabel">Cash</span><span id="receiptTendered"></span></div>
                <div class="sale-row hidden" id="receiptReferenceRow"><span>GCash Reference</span><span class="receipt-reference" id="receiptReference"></span></div>
                <div class="sale-row" id="receiptChangeRow"><span>Change</span><span id="receiptChange"></span></div>
            </div>
            <p class="receipt-thanks">THANK YOU!</p>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn btn-outline" id="printReceiptBtn">Print Receipt</button>
            <button type="button" class="btn btn-primary" id="newSaleBtn">New Sale</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    var checkoutUrl = "{{ route('pos.checkout') }}";

    // Cart: { productId: { id, name, price (cents), qty, stock } }
    var cart = {};
    var activeCategory = 'all';

    var saleLines = document.getElementById('saleLines');
    var saleEmpty = document.getElementById('saleEmpty');
    var subtotalDisplay = document.getElementById('subtotalDisplay');
    var totalDisplay = document.getElementById('totalDisplay');
    var changeDisplay = document.getElementById('changeDisplay');
    var tenderedInput = document.getElementById('tenderedInput');
    var discountType = document.getElementById('discountType');
    var paymentMethod = document.getElementById('paymentMethod');
    var paymentReference = document.getElementById('paymentReference');
    var shortMsg = document.getElementById('shortMsg');
    var completeBtn = document.getElementById('completeSaleBtn');

    function peso(cents) {
        return '₱' + (cents / 100).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    function cartTotal() {
        var total = 0;
        Object.keys(cart).forEach(function (id) { total += cart[id].price * cart[id].qty; });
        return total;
    }
    function discountCents() {
        return discountType.value ? Math.floor((cartTotal() * 20 + 50) / 100) : 0;
    }
    function payableTotal() {
        return cartTotal() - discountCents();
    }
    function tenderedCents() {
        var v = parseFloat(tenderedInput.value);
        if (isNaN(v) || v < 0) return 0;
        return Math.round(v * 100);
    }

    function renderCart() {
        // Remove existing line rows (keep the empty placeholder element)
        saleLines.querySelectorAll('li:not(#saleEmpty)').forEach(function (li) { li.remove(); });
        var ids = Object.keys(cart);
        saleEmpty.style.display = ids.length === 0 ? '' : 'none';

        ids.forEach(function (id) {
            var item = cart[id];
            var li = document.createElement('li');

            var nameWrap = document.createElement('span');
            nameWrap.className = 'sl-name';
            var main = document.createElement('span');
            main.className = 'sl-main';
            main.textContent = item.name;
            var sub = document.createElement('span');
            sub.className = 'sl-sub';
            sub.textContent = peso(item.price) + ' each';
            nameWrap.appendChild(main);
            nameWrap.appendChild(sub);

            var qtyCtrl = document.createElement('span');
            qtyCtrl.className = 'qty-ctrl';
            var minus = document.createElement('button');
            minus.type = 'button';
            minus.textContent = '−';
            minus.setAttribute('aria-label', 'Decrease quantity');
            minus.addEventListener('click', function () { changeQty(item.id, -1); });
            var qty = document.createElement('span');
            qty.textContent = item.qty;
            var plus = document.createElement('button');
            plus.type = 'button';
            plus.textContent = '+';
            plus.setAttribute('aria-label', 'Increase quantity');
            plus.addEventListener('click', function () { changeQty(item.id, 1); });
            qtyCtrl.appendChild(minus);
            qtyCtrl.appendChild(qty);
            qtyCtrl.appendChild(plus);

            var lineTotal = document.createElement('span');
            lineTotal.className = 'sl-total';
            lineTotal.textContent = peso(item.price * item.qty);

            var remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'sl-remove';
            remove.textContent = '×';
            remove.setAttribute('aria-label', 'Remove ' + item.name);
            remove.addEventListener('click', function () { delete cart[item.id]; renderCart(); });

            li.appendChild(nameWrap);
            li.appendChild(qtyCtrl);
            li.appendChild(lineTotal);
            li.appendChild(remove);
            saleLines.appendChild(li);
        });

        updateTotals();
    }

    function updateTotals() {
        var subtotal = cartTotal();
        var discount = discountCents();
        var total = payableTotal();
        var isCash = paymentMethod.value === 'Cash';
        var tendered = isCash ? tenderedCents() : total;
        subtotalDisplay.textContent = peso(subtotal);
        document.getElementById('discountRow').classList.toggle('hidden', discount === 0);
        document.getElementById('discountLabel').textContent = discountType.value ? discountType.value + ' Discount (20%)' : 'Discount';
        document.getElementById('discountDisplay').textContent = '−' + peso(discount);
        totalDisplay.textContent = peso(total);
        var change = tendered - total;
        changeDisplay.textContent = peso(Math.max(0, change));

        if (isCash && total > 0 && tendered < total) {
            shortMsg.textContent = 'Short by ' + peso(total - tendered);
            shortMsg.classList.remove('hidden');
        } else {
            shortMsg.classList.add('hidden');
        }
        completeBtn.disabled = total <= 0 || (isCash && tendered < total) || (!isCash && !paymentReference.value.trim());
    }

    function addToCart(card) {
        var id = card.getAttribute('data-id');
        var stock = parseInt(card.getAttribute('data-stock'), 10);
        if (cart[id]) {
            if (cart[id].qty + 1 > stock) {
                alert('Only ' + stock + ' in stock for this product.');
                return;
            }
            cart[id].qty += 1;
        } else {
            cart[id] = {
                id: parseInt(id, 10),
                name: card.getAttribute('data-name'),
                price: parseInt(card.getAttribute('data-price'), 10),
                stock: stock,
                qty: 1
            };
        }
        renderCart();
    }

    function changeQty(id, delta) {
        if (!cart[id]) return;
        var next = cart[id].qty + delta;
        if (next <= 0) { delete cart[id]; }
        else if (next > cart[id].stock) { alert('Only ' + cart[id].stock + ' in stock for this product.'); return; }
        else { cart[id].qty = next; }
        renderCart();
    }

    // Product clicks
    document.querySelectorAll('.product-card').forEach(function (card) {
        card.addEventListener('click', function () { addToCart(card); });
    });

    // Search + category filter
    var searchInput = document.getElementById('productSearch');
    var noResults = document.getElementById('noResults');
    function applyFilters() {
        var q = searchInput.value.trim().toLowerCase();
        var visible = 0;
        document.querySelectorAll('.product-card').forEach(function (card) {
            var matchSearch = !q || card.getAttribute('data-search').indexOf(q) !== -1;
            var matchCat = activeCategory === 'all' || card.getAttribute('data-category') === String(activeCategory);
            var show = matchSearch && matchCat;
            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });
        noResults.style.display = visible === 0 ? '' : 'none';
    }
    searchInput.addEventListener('input', applyFilters);

    document.querySelectorAll('#categoryChips .chip[data-category]').forEach(function (chip) {
        chip.addEventListener('click', function () {
            document.querySelectorAll('#categoryChips .chip').forEach(function (c) { c.classList.remove('active'); });
            chip.classList.add('active');
            activeCategory = chip.getAttribute('data-category');
            applyFilters();
        });
    });

    var moreBtn = document.getElementById('moreCategoriesBtn');
    if (moreBtn) {
        moreBtn.addEventListener('click', function () {
            var extra = document.getElementById('extraCategories');
            var showing = !extra.classList.contains('hidden');
            extra.classList.toggle('hidden', showing);
            moreBtn.style.display = showing ? '' : 'none';
        });
    }

    tenderedInput.addEventListener('input', updateTotals);
    discountType.addEventListener('change', function () {
        tenderedInput.value = '';
        updateTotals();
    });
    paymentMethod.addEventListener('change', function () {
        var isCash = paymentMethod.value === 'Cash';
        document.getElementById('cashPaymentFields').classList.toggle('hidden', !isCash);
        document.getElementById('gcashPaymentFields').classList.toggle('hidden', isCash);
        tenderedInput.value = '';
        updateTotals();
    });
    paymentReference.addEventListener('input', updateTotals);

    document.getElementById('clearSaleBtn').addEventListener('click', function () {
        if (Object.keys(cart).length === 0) return;
        if (!confirm('Clear the current sale?')) return;
        cart = {};
        tenderedInput.value = '';
        paymentReference.value = '';
        discountType.value = '';
        paymentMethod.value = 'Cash';
        document.getElementById('cashPaymentFields').classList.remove('hidden');
        document.getElementById('gcashPaymentFields').classList.add('hidden');
        renderCart();
    });

    // Checkout
    var lastSaleId = null;
    completeBtn.addEventListener('click', function () {
        var total = payableTotal();
        var isCash = paymentMethod.value === 'Cash';
        var tendered = isCash ? tenderedCents() : total;
        if (total <= 0 || (isCash && tendered < total) || (!isCash && !paymentReference.value.trim())) return;
        completeBtn.disabled = true;
        completeBtn.textContent = 'Processing...';

        // Snapshot the cart lines + tendered amount BEFORE checkout clears them.
        var snapshot = Object.keys(cart).map(function (id) {
            return { name: cart[id].name, price: cart[id].price, qty: cart[id].qty };
        });
        var tenderedSnapshot = tendered;

        var items = Object.keys(cart).map(function (id) {
            return { product_id: cart[id].id, qty: cart[id].qty };
        });

        fetch(checkoutUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                items: items,
                payment_method: paymentMethod.value,
                payment_reference: isCash ? null : paymentReference.value.trim(),
                discount_type: discountType.value || null,
                amount_tendered: isCash ? tendered : null
            })
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (!data.ok) {
                alert(data.message || 'Checkout failed. Please try again.');
                return;
            }
            lastSaleId = data.sale_id;
            showReceipt(data, snapshot, tenderedSnapshot);
            cart = {};
            tenderedInput.value = '';
            paymentReference.value = '';
            discountType.value = '';
            paymentMethod.value = 'Cash';
            document.getElementById('cashPaymentFields').classList.remove('hidden');
            document.getElementById('gcashPaymentFields').classList.add('hidden');
            renderCart();
        })
        .catch(function () {
            alert('Checkout failed. Please check your connection and try again.');
        })
        .finally(function () {
            completeBtn.disabled = false;
            completeBtn.textContent = 'Complete Sale';
            updateTotals();
        });
    });

    function showReceipt(data, snapshot, tenderedSnapshot) {
        document.getElementById('receiptNo').textContent = data.receipt_no;
        document.getElementById('receiptDate').textContent = data.created_at;
        document.getElementById('receiptCashier').textContent = data.cashier_name;
        var tbody = document.getElementById('receiptItems');
        tbody.innerHTML = '';
        snapshot.forEach(function (item) {
            var tr = document.createElement('tr');
            var tdName = document.createElement('td');
            tdName.textContent = item.name;
            var tdQty = document.createElement('td');
            tdQty.className = 'num';
            tdQty.textContent = item.qty;
            var tdPrice = document.createElement('td');
            tdPrice.className = 'num';
            tdPrice.textContent = peso(item.price);
            var tdAmt = document.createElement('td');
            tdAmt.className = 'num';
            tdAmt.textContent = peso(item.price * item.qty);
            tr.appendChild(tdName);
            tr.appendChild(tdQty);
            tr.appendChild(tdPrice);
            tr.appendChild(tdAmt);
            tbody.appendChild(tr);
        });
        document.getElementById('receiptSubtotal').textContent = peso(data.subtotal);
        document.getElementById('receiptDiscountRow').classList.toggle('hidden', !data.discount_amount);
        document.getElementById('receiptDiscountLabel').textContent = data.discount_type ? data.discount_type + ' Discount (20%)' : 'Discount';
        document.getElementById('receiptDiscount').textContent = '−' + peso(data.discount_amount || 0);
        document.getElementById('receiptTotal').textContent = peso(data.total);
        var isCash = data.payment_method === 'Cash';
        document.getElementById('receiptMethod').textContent = data.payment_method;
        document.getElementById('receiptPaymentLabel').textContent = isCash ? 'Cash' : 'GCash Paid';
        document.getElementById('receiptTendered').textContent = peso(data.amount_tendered || tenderedSnapshot);
        document.getElementById('receiptReferenceRow').classList.toggle('hidden', isCash);
        document.getElementById('receiptReference').textContent = data.payment_reference || '';
        document.getElementById('receiptChangeRow').classList.toggle('hidden', !isCash);
        document.getElementById('receiptChange').textContent = peso(data.change);
        document.getElementById('receiptModal').classList.add('open');
    }

    window.closeReceiptModal = function () {
        document.getElementById('receiptModal').classList.remove('open');
    };
    document.getElementById('receiptModal').addEventListener('click', function (e) {
        if (e.target === this) closeReceiptModal();
    });
    document.getElementById('newSaleBtn').addEventListener('click', function () {
        closeReceiptModal();
        searchInput.focus();
    });
    document.getElementById('printReceiptBtn').addEventListener('click', function () {
        if (lastSaleId) {
            window.open("{{ route('pos.receipt', ['sale' => '__ID__']) }}".replace('__ID__', lastSaleId), '_blank');
        }
    });

    renderCart();
})();
</script>
@endpush
