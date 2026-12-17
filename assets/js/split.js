(function () {
    'use strict';

    var initialData = window.INITIAL_DATA || null;
    var sampleData = window.SAMPLE_DATA || null;

    var members = new Map();
    var items = new Map();
    var memberSeq = 0;
    var itemSeq = 0;

    function $(id) {
        return document.getElementById(id);
    }

    var els = {
        form: $('splitForm'),
        memberInput: $('memberName'),
        addMemberBtn: $('addMemberBtn'),
        memberList: $('memberList'),
        memberEmpty: $('memberEmpty'),
        itemList: $('itemList'),
        itemEmpty: $('itemEmpty'),
        addItemBtn: $('addItemBtn'),
        taxInput: $('taxPercent'),
        serviceInput: $('servicePercent'),
        loadSampleBtn: $('loadSampleBtn'),
        resetBtn: $('resetBtn'),
        formError: $('formError'),
        liveMemberCount: $('liveMemberCount'),
        liveItemCount: $('liveItemCount'),
        liveSubtotal: $('liveSubtotal'),
        liveTax: $('liveTax'),
        liveService: $('liveService'),
        liveTotal: $('liveTotal'),
        liveTaxLabel: $('liveTaxLabel'),
        liveServiceLabel: $('liveServiceLabel')
    };

    if (!els.form) {
        return;
    }

    function digits(value) {
        var cleaned = String(value == null ? '' : value).replace(/[^0-9]/g, '');
        return cleaned === '' ? 0 : parseInt(cleaned, 10);
    }

    function formatRupiah(value) {
        var rounded = Math.max(0, Math.round(value));
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(rounded);
    }

    function parsePercent(value) {
        var cleaned = String(value == null ? '' : value).replace(/%/g, '').replace(/\s/g, '').replace(',', '.');
        var parsed = parseFloat(cleaned);
        return isNaN(parsed) || parsed < 0 ? 0 : parsed;
    }

    function formatPercent(value) {
        var rounded = Math.round(value * 100) / 100;
        return String(rounded).replace('.', ',') + '%';
    }

    function createMember(name) {
        name = String(name == null ? '' : name).trim();
        if (name === '') {
            return null;
        }
        var uid = 'm' + (++memberSeq);
        members.set(uid, { uid: uid, name: name });
        return uid;
    }

    function createItem(data) {
        data = data || {};
        var uid = 'i' + (++itemSeq);
        var selected;
        var candidate;

        if (Array.isArray(data.selected)) {
            selected = new Set(data.selected.filter(function (memberUid) {
                return members.has(memberUid);
            }));
        } else {
            selected = new Set(members.keys());
        }

        var qty = data.qty == null || data.qty === '' ? 1 : data.qty;

        items.set(uid, {
            uid: uid,
            name: data.name == null ? '' : String(data.name),
            price: data.price == null ? '' : String(data.price),
            qty: String(qty),
            selected: selected
        });

        return items.get(uid);
    }

    function renderMembers() {
        els.memberList.innerHTML = '';

        members.forEach(function (member) {
            var chip = document.createElement('span');
            chip.className = 'member-chip';
            chip.dataset.uid = member.uid;

            var nameSpan = document.createElement('span');
            nameSpan.className = 'member-chip-name';
            nameSpan.textContent = member.name;

            var remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'member-chip-remove';
            remove.setAttribute('aria-label', 'Hapus ' + member.name);
            remove.innerHTML = '&times;';
            remove.addEventListener('click', function () {
                removeMember(member.uid);
            });

            var hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'members[' + member.uid + ']';
            hidden.value = member.name;

            chip.appendChild(nameSpan);
            chip.appendChild(remove);
            chip.appendChild(hidden);
            els.memberList.appendChild(chip);
        });

        els.memberEmpty.classList.toggle('d-none', members.size > 0);
    }

    function renderMemberOptions(container, item) {
        container.innerHTML = '';

        if (members.size === 0) {
            var hint = document.createElement('span');
            hint.className = 'item-members-empty';
            hint.textContent = 'Tambahkan anggota terlebih dahulu.';
            container.appendChild(hint);
            return;
        }

        members.forEach(function (member) {
            var label = document.createElement('label');
            label.className = 'member-option';

            var checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.value = member.uid;
            checkbox.name = 'item_members[' + item.uid + '][]';
            checkbox.checked = item.selected.has(member.uid);
            checkbox.addEventListener('change', function () {
                if (checkbox.checked) {
                    item.selected.add(member.uid);
                } else {
                    item.selected.delete(member.uid);
                }
                updateSummary();
            });

            var text = document.createElement('span');
            text.textContent = member.name;

            label.appendChild(checkbox);
            label.appendChild(text);
            container.appendChild(label);
        });
    }

    function buildItemRow(item, index) {
        var row = document.createElement('div');
        row.className = 'item-row';
        row.dataset.uid = item.uid;

        row.innerHTML =
            '<div class="item-row-head">' +
                '<span class="item-index">Item <span class="item-index-num"></span></span>' +
                '<button type="button" class="icon-btn item-remove" title="Hapus item" aria-label="Hapus item">' +
                    '<i class="bi bi-trash3" aria-hidden="true"></i>' +
                '</button>' +
            '</div>' +
            '<div class="row g-2">' +
                '<div class="col-12 col-md-6">' +
                    '<label class="form-label">Nama item</label>' +
                    '<input type="text" class="form-control" data-field="name" maxlength="100" placeholder="mis. Nasi Goreng Spesial" autocomplete="off">' +
                '</div>' +
                '<div class="col-6 col-md-3">' +
                    '<label class="form-label">Harga</label>' +
                    '<div class="input-group">' +
                        '<span class="input-group-text">Rp</span>' +
                        '<input type="text" inputmode="numeric" class="form-control" data-field="price" placeholder="25000" autocomplete="off">' +
                    '</div>' +
                '</div>' +
                '<div class="col-6 col-md-3">' +
                    '<label class="form-label">Jumlah (1&ndash;9999)</label>' +
                    '<input type="number" class="form-control" data-field="qty" min="1" max="9999" step="1" value="1" title="Jumlah harus antara 1 dan 9999">' +
                '</div>' +
            '</div>' +
            '<div class="item-members">' +
                '<div class="item-members-label">Dibagi ke</div>' +
                '<div class="member-options"></div>' +
            '</div>';

        row.querySelector('.item-index-num').textContent = String(index);

        var nameInput = row.querySelector('[data-field="name"]');
        var priceInput = row.querySelector('[data-field="price"]');
        var qtyInput = row.querySelector('[data-field="qty"]');

        nameInput.name = 'item_name[' + item.uid + ']';
        priceInput.name = 'item_price[' + item.uid + ']';
        qtyInput.name = 'item_qty[' + item.uid + ']';

        nameInput.value = item.name;
        priceInput.value = item.price;
        qtyInput.value = item.qty;

        nameInput.addEventListener('input', function () {
            item.name = nameInput.value;
            updateSummary();
        });

        priceInput.addEventListener('input', function () {
            item.price = priceInput.value;
            updateSummary();
        });

        qtyInput.addEventListener('input', function () {
            item.qty = qtyInput.value;
            updateSummary();
        });

        row.querySelector('.item-remove').addEventListener('click', function () {
            removeItem(item.uid);
        });

        renderMemberOptions(row.querySelector('.member-options'), item);

        return row;
    }

    function renderItems() {
        els.itemList.innerHTML = '';

        var index = 0;
        items.forEach(function (item) {
            index += 1;
            els.itemList.appendChild(buildItemRow(item, index));
        });

        els.itemEmpty.classList.toggle('d-none', items.size > 0);
    }

    function refreshMemberOptions() {
        items.forEach(function (item) {
            var row = els.itemList.querySelector('[data-uid="' + item.uid + '"]');
            if (row) {
                renderMemberOptions(row.querySelector('.member-options'), item);
            }
        });
    }

    function removeMember(uid) {
        members.delete(uid);
        items.forEach(function (item) {
            item.selected.delete(uid);
        });
        renderMembers();
        refreshMemberOptions();
        updateSummary();
    }

    function removeItem(uid) {
        items.delete(uid);
        renderItems();
        updateSummary();
    }

    function updateSummary() {
        var subtotal = 0;
        var itemCount = 0;

        items.forEach(function (item) {
            var price = digits(item.price);
            var qty = digits(item.qty);
            var name = item.name.trim();

            if (name !== '' || price > 0) {
                itemCount += 1;
            }

            subtotal += price * qty;
        });

        var taxPercent = parsePercent(els.taxInput.value);
        var servicePercent = parsePercent(els.serviceInput.value);
        var tax = Math.round(subtotal * taxPercent / 100);
        var service = Math.round(subtotal * servicePercent / 100);

        els.liveMemberCount.textContent = String(members.size);
        els.liveItemCount.textContent = String(itemCount);
        els.liveSubtotal.textContent = formatRupiah(subtotal);
        els.liveTax.textContent = formatRupiah(tax);
        els.liveService.textContent = formatRupiah(service);
        els.liveTotal.textContent = formatRupiah(subtotal + tax + service);
        els.liveTaxLabel.textContent = 'Pajak (' + formatPercent(taxPercent) + ')';
        els.liveServiceLabel.textContent = 'Biaya layanan (' + formatPercent(servicePercent) + ')';
    }

    function showFormError(messages) {
        if (!messages || messages.length === 0) {
            hideFormError();
            return;
        }

        els.formError.innerHTML = '';

        var title = document.createElement('div');
        title.className = 'sb-alert-title';
        title.innerHTML = '<i class="bi bi-exclamation-triangle" aria-hidden="true"></i> Periksa kembali';

        var list = document.createElement('ul');
        list.className = 'mb-0 ps-3';

        messages.forEach(function (message) {
            var li = document.createElement('li');
            li.textContent = message;
            list.appendChild(li);
        });

        els.formError.appendChild(title);
        els.formError.appendChild(list);
        els.formError.classList.remove('d-none');
        els.formError.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function hideFormError() {
        els.formError.classList.add('d-none');
        els.formError.innerHTML = '';
    }

    function collectValidationErrors() {
        var errors = [];

        if (members.size === 0) {
            errors.push('Tambahkan minimal satu anggota sebelum menghitung tagihan.');
        }

        var meaningfulItems = 0;

        items.forEach(function (item) {
            var name = item.name.trim();
            var priceRaw = String(item.price).trim();
            var qtyRaw = String(item.qty).trim();

            if (name === '' && priceRaw === '') {
                return;
            }

            meaningfulItems += 1;
            var label = name !== '' ? '"' + name + '"' : 'tanpa nama';
            var price = digits(priceRaw);
            var qty = digits(qtyRaw);

            if (name === '') {
                errors.push('Nama item ' + label + ' wajib diisi.');
            }
            if (price <= 0) {
                errors.push('Harga item ' + label + ' harus lebih dari 0.');
            } else if (price > 999999999) {
                errors.push('Harga item ' + label + ' maksimal Rp 999.999.999.');
            }
            if (qty < 1) {
                errors.push('Jumlah item ' + label + ' minimal 1.');
            } else if (qty > 9999) {
                errors.push('Jumlah item ' + label + ' maksimal 9999.');
            }
            if (item.selected.size === 0) {
                errors.push('Pilih minimal satu anggota untuk item ' + label + '.');
            }
        });

        if (meaningfulItems === 0) {
            errors.push('Tambahkan minimal satu item pesanan.');
        }

        var taxRaw = els.taxInput.value.trim();
        var serviceRaw = els.serviceInput.value.trim();

        if (taxRaw !== '') {
            var taxValue = parsePercent(taxRaw);
            if (taxValue > 100) {
                errors.push('Pajak maksimal 100 persen.');
            }
        }

        if (serviceRaw !== '') {
            var serviceValue = parsePercent(serviceRaw);
            if (serviceValue > 100) {
                errors.push('Biaya layanan maksimal 100 persen.');
            }
        }

        return errors;
    }

    function hydrate(data) {
        members.clear();
        items.clear();
        memberSeq = 0;
        itemSeq = 0;

        var memberUids = [];

        (data.members || []).forEach(function (name) {
            var uid = createMember(name);
            if (uid !== null) {
                memberUids.push(uid);
            }
        });

        (data.items || []).forEach(function (item) {
            var selected = (item.members || []).map(function (index) {
                return memberUids[index];
            }).filter(function (uid) {
                return typeof uid === 'string';
            });

            createItem({
                name: item.name,
                price: item.price,
                qty: item.qty,
                selected: selected
            });
        });

        els.taxInput.value = data.tax_percent == null ? '' : data.tax_percent;
        els.serviceInput.value = data.service_percent == null ? '' : data.service_percent;

        renderMembers();
        renderItems();
        updateSummary();
        hideFormError();
    }

    function resetAll() {
        members.clear();
        items.clear();
        memberSeq = 0;
        itemSeq = 0;

        els.taxInput.value = '';
        els.serviceInput.value = '';

        createItem({});

        renderMembers();
        renderItems();
        updateSummary();
        hideFormError();
    }

    function addMemberFromInput() {
        var name = els.memberInput.value.trim();

        if (name === '') {
            els.memberInput.classList.add('is-invalid');
            els.memberInput.focus();
            return;
        }

        var duplicate = Array.from(members.values()).some(function (member) {
            return member.name.toLowerCase() === name.toLowerCase();
        });

        if (duplicate) {
            showFormError(['Anggota dengan nama "' + name + '" sudah ada.']);
            els.memberInput.select();
            return;
        }

        createMember(name);
        els.memberInput.value = '';
        els.memberInput.classList.remove('is-invalid');
        els.memberInput.focus();

        renderMembers();
        refreshMemberOptions();
        updateSummary();
        hideFormError();
    }

    function addItem() {
        var item = createItem({});
        renderItems();
        updateSummary();
        hideFormError();

        var row = els.itemList.querySelector('[data-uid="' + item.uid + '"]');
        if (row) {
            var input = row.querySelector('[data-field="name"]');
            if (input) {
                input.focus();
            }
            row.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    els.addMemberBtn.addEventListener('click', addMemberFromInput);

    els.memberInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            addMemberFromInput();
        }
    });

    els.memberInput.addEventListener('input', function () {
        els.memberInput.classList.remove('is-invalid');
    });

    els.addItemBtn.addEventListener('click', addItem);
    els.loadSampleBtn.addEventListener('click', function () {
        if (sampleData) {
            hydrate(sampleData);
        }
    });
    els.resetBtn.addEventListener('click', resetAll);

    els.taxInput.addEventListener('input', updateSummary);
    els.serviceInput.addEventListener('input', updateSummary);

    document.querySelectorAll('.preset-chip').forEach(function (button) {
        button.addEventListener('click', function () {
            var target = document.getElementById(button.getAttribute('data-target'));
            if (!target) {
                return;
            }
            target.value = button.getAttribute('data-value');
            updateSummary();
        });
    });

    els.form.addEventListener('submit', function (event) {
        var errors = collectValidationErrors();

        if (errors.length > 0) {
            event.preventDefault();
            showFormError(errors);
            return;
        }

        hideFormError();
    });

    if (initialData) {
        hydrate(initialData);
    } else {
        resetAll();
    }
})();
