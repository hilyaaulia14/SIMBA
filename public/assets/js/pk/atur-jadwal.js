document.addEventListener('DOMContentLoaded', function () {
    const inputSearch = document.getElementById('klien_input_search');
    const hiddenId = document.getElementById('buat_id_klien');
    const dropdownMenu = document.getElementById('klienDropdownMenu');
    const chevronIcon = document.getElementById('klienChevronIcon');
    const btnToggle = document.getElementById('btnToggleKlienDropdown');
    const btnClear = document.getElementById('btnClearKlien');
    const noItems = document.getElementById('klienNoItemsFound');
    const optionItems = document.querySelectorAll('.klien-option-item');
    const jamMulaiInput = document.getElementById('buat_jam_mulai');

    if (!inputSearch || !hiddenId || !dropdownMenu) return;

    function openDropdown() {
        dropdownMenu.style.display = 'block';
        chevronIcon.style.transform = 'rotate(180deg)';
        dropdownMenu.scrollTop = 0;
    }

    function closeDropdown() {
        dropdownMenu.style.display = 'none';
        chevronIcon.style.transform = 'rotate(0deg)';
    }

    function toggleDropdown() {
        if (dropdownMenu.style.display === 'block') {
            closeDropdown();
        } else {
            openDropdown();
            inputSearch.focus();
        }
    }

    function filterClients() {
        const query = inputSearch.value.trim().toLowerCase();
        let matchesCount = 0;

        optionItems.forEach(item => {
            const nama = (item.dataset.nama || '').toLowerCase();
            const noreg = (item.dataset.noreg || '').toLowerCase();

            if (query === '' || nama.includes(query) || noreg.includes(query)) {
                item.style.display = 'block';
                matchesCount++;
            } else {
                item.style.display = 'none';
            }
        });

        if (query.length > 0) {
            btnClear.style.display = 'inline-block';
            hiddenId.value = inputSearch.value.trim();
        } else {
            btnClear.style.display = 'none';
            hiddenId.value = '';
        }

        if (matchesCount === 0 && query.length > 0) {
            noItems.style.display = 'block';
        } else {
            noItems.style.display = 'none';
        }
        dropdownMenu.scrollTop = 0;
    }

    function selectClientItem(item) {
        const nama = item.dataset.nama;
        const noreg = item.dataset.noreg;
        const id = item.dataset.id;
        const jam = item.dataset.jam;

        inputSearch.value = `${nama} (${noreg})`;
        hiddenId.value = id;

        if (jam && jamMulaiInput) {
            jamMulaiInput.value = jam;
        }

        btnClear.style.display = 'inline-block';
        closeDropdown();
    }

    inputSearch.addEventListener('focus', function () {
        filterClients();
        openDropdown();
    });

    inputSearch.addEventListener('input', function () {
        filterClients();
        openDropdown();
    });

    inputSearch.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            const visibleItems = Array.from(optionItems).filter(item => item.style.display !== 'none');
            if (visibleItems.length === 1) {
                e.preventDefault();
                selectClientItem(visibleItems[0]);
            }
        }
    });

    btnToggle.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        toggleDropdown();
    });

    btnClear.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        inputSearch.value = '';
        hiddenId.value = '';
        btnClear.style.display = 'none';
        filterClients();
        inputSearch.focus();
    });

    optionItems.forEach(item => {
        item.addEventListener('mouseenter', function () {
            this.style.backgroundColor = '#F1F5F9';
        });
        item.addEventListener('mouseleave', function () {
            this.style.backgroundColor = 'transparent';
        });
        item.addEventListener('click', function (e) {
            e.stopPropagation();
            selectClientItem(this);
        });
    });

    document.addEventListener('click', function (e) {
        const wrapper = document.getElementById('comboboxKlienWrapper');
        if (wrapper && !wrapper.contains(e.target)) {
            closeDropdown();
            if (inputSearch.value.trim() !== '' && !hiddenId.value) {
                hiddenId.value = inputSearch.value.trim();
            }
        }
    });

    // Inisialisasi awal jika ada nilai terpilih
    const initId = hiddenId.value;
    if (initId) {
        optionItems.forEach(item => {
            if (item.dataset.id == initId) {
                selectClientItem(item);
            }
        });
    }

    // Pastikan hiddenId terisi saat submit form
    const form = inputSearch.closest('form');
    if (form) {
        form.addEventListener('submit', function () {
            if (!hiddenId.value && inputSearch.value.trim()) {
                hiddenId.value = inputSearch.value.trim();
            }
        });
    }
});
