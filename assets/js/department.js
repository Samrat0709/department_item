const MAX_CHARS = 300;
let editor = null;

const textarea = document.getElementById('department_description');
if (textarea) {

    editor = Jodit.make(textarea, {
        autofocus: true,
        spellcheck: true,
        minHeight: 200,
        toolbarAdaptive: false,
        showXPathInStatusbar: false,
        toolbarSticky: false,
        buttons: [
            'bold', 'italic', 'underline', '|',
            'brush', 'ul', 'ol', '|',
            'undo', 'redo'
        ]
    });

    // Get plain text from HTML
    const getPlainText = (html) => {
        const div = document.createElement('div');
        div.innerHTML = html || '';
        return (div.textContent || '').trim();
    };

    // Prevent typing beyond limit
    editor.events.on('keydown', function (e) {
        const textLength = getPlainText(editor.value).length;

        // Allow control keys
        const allowedKeys = [
            'Backspace', 'Delete', 'ArrowLeft',
            'ArrowRight', 'ArrowUp', 'ArrowDown'
        ];

        if (textLength >= MAX_CHARS && !allowedKeys.includes(e.key)) {
            e.preventDefault();
        }
    });

    // Handle paste safely
    editor.events.on('beforePaste', function (e) {
        const clipboard = (e.clipboardData || window.clipboardData);
        const pastedText = clipboard.getData('text');

        const currentLength = getPlainText(editor.value).length;

        if (currentLength + pastedText.length > MAX_CHARS) {
            e.preventDefault();

            const allowedText = pastedText.substring(
                0,
                MAX_CHARS - currentLength
            );

            editor.selection.insertHTML(
                Jodit.modules.Helpers.escapeHTML(allowedText)
            );

            return false;
        }
    });
}


// --------------------
// FORM VALIDATION
// --------------------
const departmentForm = document.getElementById('departmentForm');

if (departmentForm) {
    departmentForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const name = document.getElementById('department_name').value.trim();
        const location = document.getElementById('department_location')?.value.trim() ?? null;
        const type = document.getElementById('type').value.trim();
        const departmentId = document.getElementById('department_id')?.value ?? null;
        const descriptionHTML = editor.value;

        // --------------------
        // Validation
        // --------------------
        if (name.length < 3) {
            Swal.fire("Validation Error", "Department name must be at least 3 characters long", "warning");
            return;
        }

        // --------------------
        // FormData
        // --------------------
        const formData = new FormData();
        formData.append('type', type);
        formData.append('department_name', name);
        formData.append('department_location', location);
        formData.append('department_description', descriptionHTML);
        if (departmentId) {
            formData.append('department_id', departmentId);
        }

        const submitBtn = departmentForm.querySelector('button[type="submit"]');
        submitBtn.disabled = true;

        // --------------------
        // SweetAlert Loader
        // --------------------
        Swal.fire({
            title: 'Saving...',
            text: 'Please wait while we save the department',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // --------------------
        // jQuery AJAX
        // --------------------
        $.ajax({
            url: './ajax/save_department_details.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function (response) {
                Swal.close();

                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = './departments';
                    });
                } else {
                    submitBtn.disabled = false;
                    Swal.fire('Error', response.message, 'error');
                }
            },

            error: function () {
                Swal.close();
                submitBtn.disabled = false;
                Swal.fire('Error', 'Server error. Please try again.', 'error');
            }
        });
    });
}

$(document).ready(function () {
    // Initialize DataTable with server-side processing
    var table = $('#departmentTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "ajax/get_departments.php",
            "type": "POST",
            "data": function (d) {
                d.search_value = d.search.value;
            }
        },
        "columns": [{
            "data": "serial",
            "orderable": false,
            "searchable": false,
            "render": function (data, type, row, meta) {
                // Render serial number with status icon
                const isPublic = (row.status == '1');
                const iconClass = isPublic ? 'text-success' : 'text-danger';
                const tooltip = isPublic ? 'Public' : 'Unlisted';

                return data + ' <i class="fa-solid fa-globe ml-2 ' + iconClass + '" title="' + tooltip + '" data-toggle="tooltip"></i>';
            }
        },
        {
            "data": "department_name",
            "orderable": false,
            "searchable": true,
            "render": function (data, type, row, meta) {
                return $('<div>').text(data).html();
            }
        },
        {
            "data": "department_location",
            "orderable": false,
            "searchable": false,
            "render": function (data, type, row, meta) {
                return $('<div>').text(data).html();
            }
        },
        {
            "data": "total_mapped_items",
            "orderable": false,
            "searchable": false,
            "render": function (data, type, row, meta) {
                return $('<div>').text(data).html();
            }
        },
        {
            "data": "id",
            "orderable": false,
            "searchable": false,
            "render": function (data, type, row, meta) {
                // Render actions dropdown
                const isPublic = (row.status == 1);

                let actionsHtml = '<div class="d-flex justify-content-center">' +
                    '<div class="dropdown">' +
                    '<button class="btn btn-sm btn-primary dropdown-toggle" type="button" ' +
                    'id="actionDropdown' + data + '" data-toggle="dropdown" ' +
                    'aria-haspopup="true" aria-expanded="false">' +
                    '<i class="fa-solid fa-cog"></i> Actions' +
                    '</button>' +
                    '<div class="dropdown-menu" aria-labelledby="actionDropdown' + data + '">';

                // Toggle status action
                if (isPublic) {
                    actionsHtml += '<a href="#" onclick="toggleDepartmentStatus(' + data + ', \'unlist\')" class="dropdown-item text-danger">' +
                        '<i class="fa-solid fa-ban"></i> Unlist' +
                        '</a>';
                } else {
                    actionsHtml += '<a href="#" onclick="toggleDepartmentStatus(' + data + ', \'public\')" class="dropdown-item text-success">' +
                        '<i class="fa-solid fa-check"></i> Public' +
                        '</a>';
                }

                // View and Delete actions
                actionsHtml += '<a href="./department_details?id=' + data + '" class="dropdown-item">' +
                    '<i class="fa-solid fa-eye"></i> View' +
                    '</a>' +
                    '<a href="./map_item?id=' + data + '" class="dropdown-item">' +
                    '<i class="fa-solid fa-box"></i> Map item' +
                    '</a>' +
                    '<a href="#" onclick="confirmDelete(' + data + ')" class="dropdown-item text-danger">' +
                    '<i class="fa-solid fa-trash"></i> Delete' +
                    '</a>' +
                    '</div>' +
                    '</div>' +
                    '</div>';

                return actionsHtml;
            }
        }
        ],
        "order": [],
        "columnDefs": [{
            "targets": [0, 1, 2, 3],
            "orderable": false
        }],
        "pageLength": 10,
        "lengthMenu": [10, 25, 50, 100],
        "language": {
            "processing": "Loading departments...",
            "emptyTable": "No department found",
            "zeroRecords": "No matching department found"
        },
        "stateSave": true,
        "stateDuration": 60 * 60 * 24,
        "responsive": true,
        "drawCallback": function (settings) {
            $('[data-toggle="tooltip"]').tooltip();

            // Auto-refresh for processing videos
            const processingBadges = document.querySelectorAll('.badge-info');
            if (processingBadges.length > 0) {
                setTimeout(() => {
                    $('#departmentTable').DataTable().ajax.reload(null, false);
                }, 30000);
            }
        },
        "error": function (xhr, error, thrown) {
            console.error('DataTable Error:', error, thrown);
            Swal.fire({
                icon: 'error',
                title: 'Loading Error',
                text: 'Failed to load departements. Please refresh the page.',
                confirmButtonText: 'Refresh',
                allowOutsideClick: false
            }).then(() => {
                location.reload();
            });
        }
    });
});

function toggleDepartmentStatus(id, action) {
    if (!id || !action) {
        Swal.fire({
            icon: 'error',
            title: 'Invalid Request',
            text: 'Missing required parameters',
            confirmButtonText: 'OK'
        });
        return;
    }

    Swal.fire({
        title: 'Processing...',
        text: 'Please wait while we update the department status',
        icon: 'info',
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: './ajax/toggle_department_status.php',
        type: 'POST',
        data: {
            id: id,
            action: action
        },
        dataType: 'json',
        timeout: 10000,
        cache: false,
        success: function (response) {
            Swal.close();

            if (typeof response !== 'object' || response === null) {
                throw new Error('Invalid response format');
            }

            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: response.title || 'Success',
                    text: response.message || 'Department status updated successfully',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    refreshDepartmentTable();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: response.title || 'Error',
                    text: response.message || 'Failed to update department status',
                    confirmButtonText: 'OK'
                });
            }
        },
        error: function (xhr, status, error) {
            Swal.close();

            let errorMessage = 'An unexpected error occurred. Please try again.';
            let errorTitle = 'Error';

            if (status === 'timeout') {
                errorMessage = 'Request timed out. Please check your connection and try again.';
                errorTitle = 'Timeout Error';
            } else if (xhr.status === 403) {
                errorMessage = 'You are not authorized to perform this action.';
                errorTitle = 'Unauthorized';
            } else if (xhr.status === 404) {
                errorMessage = 'The requested resource was not found.';
                errorTitle = 'Not Found';
            } else if (xhr.status >= 500) {
                errorMessage = 'Server error occurred. Please try again later.';
                errorTitle = 'Server Error';
            } else if (xhr.status === 0) {
                errorMessage = 'Network error. Please check your internet connection.';
                errorTitle = 'Network Error';
            }

            Swal.fire({
                icon: 'error',
                title: errorTitle,
                text: errorMessage,
                confirmButtonText: 'OK'
            });
        }
    });
}

function confirmDelete(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This department will be permanently deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (!result.isConfirmed) return;

        Swal.fire({
            title: 'Deleting...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => Swal.showLoading()
        });

        $.ajax({
            url: './ajax/delete_department.php',
            type: 'POST',
            dataType: 'json',
            data: {
                id: id
            },

            success: function (response) {
                Swal.close();

                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: response.title,
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        $('#departmentTable').DataTable().ajax.reload(null, false);
                    });
                } else {
                    Swal.fire(response.title || 'Error', response.message, 'error');
                }
            },

            error: function () {
                Swal.close();
                Swal.fire('Error', 'Server error. Please try again.', 'error');
            }
        });
    });
}


function refreshDepartmentTable() {
    const table = $('#departmentTable').DataTable();
    if (table) {
        table.ajax.reload(null, false);
    }
}


// Mapping items
$(document).ready(function () {

    const $mapForm = $('#mapForm');

    // ✅ Check if form exists
    if ($mapForm.length === 0) {
        return;
    }

    $mapForm.on('submit', function (e) {
        e.preventDefault();

        const form = this;
        const formData = new FormData(form);

        const departmentId = $('#department_id').val();

        if (!departmentId) {
            Swal.fire('Error', 'Invalid department', 'error');
            return;
        }

        // ----------------------------
        // VALIDATION
        // ----------------------------
        let hasError = false;
        let selectedCount = 0;

        // Loop through checkboxes
        $('input[type="checkbox"][name^="map_items"]').each(function () {
            const checkbox = $(this);
            const itemId = checkbox.attr('name').match(/\d+/)[0];

            if (checkbox.is(':checked')) {
                selectedCount++;

                const priceInput = $(`input[name="map_items[${itemId}][price]"]`);
                const price = priceInput.val();

                if (price === '' || isNaN(price) || Number(price) < 0) {
                    hasError = true;
                    priceInput.addClass('is-invalid');
                } else {
                    priceInput.removeClass('is-invalid');
                }
            } else {
                // ❌ Remove unselected items from FormData
                formData.delete(`map_items[${itemId}][selected]`);
                formData.delete(`map_items[${itemId}][price]`);
            }
        });

        // 🚫 No item selected
        if (selectedCount === 0) {
            Swal.fire(
                'Validation Error',
                'Please select at least one item to map',
                'warning'
            );
            return;
        }

        // 🚫 Price validation error
        if (hasError) {
            Swal.fire(
                'Validation Error',
                'Please enter a valid price for all selected items',
                'warning'
            );
            return;
        }

        // ----------------------------
        // LOADING ALERT
        // ----------------------------
        Swal.fire({
            title: 'Saving...',
            text: 'Please wait while we save the mappings',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => Swal.showLoading()
        });

        // ----------------------------
        // AJAX REQUEST
        // ----------------------------
        $.ajax({
            url: './ajax/save_department_item_mapping.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',

            success: function (response) {
                Swal.close();

                if (response && response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message || 'Items mapped successfully',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire(
                        'Error',
                        response.message || 'Failed to save mapping',
                        'error'
                    );
                }
            },

            error: function (xhr) {
                Swal.close();

                let message = 'Server error. Please try again.';
                if (xhr.status === 403) message = 'Unauthorized request';
                if (xhr.status === 422) message = 'Validation failed';

                Swal.fire('Error', message, 'error');
            }
        });
    });
});


const itemSearch = document.getElementById('itemSearch');
if (itemSearch) {
    itemSearch.addEventListener('keyup', function () {
        const searchValue = this.value.toLowerCase().trim();
        const items = document.querySelectorAll('.item-card');

        items.forEach(item => {
            const name = item.getAttribute('data-name');
            const code = item.getAttribute('data-code');

            if (name.includes(searchValue) || code.includes(searchValue)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });
}

//fetch mapped items 
function fetchMappedItems() {
    let departmentId = document.getElementById('department_id').value;
    let itemSelect = document.getElementById('item_select');

    if (!departmentId) {
        Swal.fire({
            icon: 'error',
            title: 'Invalid Request',
            text: 'Missing required parameters',
            confirmButtonText: 'OK'
        });
        return;
    }
    $.ajax({
        url: './ajax/get_mapped_items.php',
        type: 'POST',
        data: {
            department_id: departmentId
        },
        dataType: 'json',
        timeout: 10000,
        cache: false,

        success: function (response) {
            Swal.close();

            if (!response || typeof response !== 'object') {
                Swal.fire('Error', 'Invalid response from server', 'error');
                return;
            }

            // Reset table + dropdown
            window.resetTransactionTable();
            itemSelect.innerHTML = '<option value="">-- Select Item --</option>';

            if (response.success) {

                if (response.data.length === 0) {
                    Swal.fire({
                        icon: 'info',
                        title: 'No Items',
                        text: 'No items are mapped to this department'
                    });
                    return;
                }

                response.data.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.item_id;
                    option.textContent = `${item.item_name} (${item.item_code})`;
                    option.dataset.price = item.price;
                    itemSelect.appendChild(option);
                });

            } else {
                Swal.fire({
                    icon: 'error',
                    title: response.title || 'Error',
                    text: response.message || 'Failed to fetch items'
                });
            }
        },

        error: function (xhr, status) {
            Swal.close();

            let msg = 'An unexpected error occurred.';
            if (status === 'timeout') msg = 'Request timed out.';
            else if (xhr.status === 403) msg = 'Unauthorized access.';
            else if (xhr.status >= 500) msg = 'Server error occurred.';

            Swal.fire('Error', msg, 'error');
        }
    });
}

//js for item transactions
document.addEventListener("DOMContentLoaded", function () {

    const tableBody = document.querySelector("#itemTransactionTable tbody");
    const addItemBtn = document.getElementById("addItemBtn");
    const itemSelect = document.getElementById("item_select");
    const grandTotalEl = document.querySelector(".badge-success");

    let seqCounter = 1;

    /* -------------------------
       RESET TABLE
    --------------------------*/
    function resetTable() {
        tableBody.innerHTML = '';
        seqCounter = 1;
        updateGrandTotal();
    }

    /* -------------------------
       UPDATE GRAND TOTAL
    --------------------------*/
    function updateGrandTotal() {
        let total = 0;
        document.querySelectorAll(".total-price").forEach(el => {
            total += parseFloat(el.value || 0);
        });
        grandTotalEl.innerText = "₹ " + total.toFixed(2);
    }

    /* -------------------------
       UPDATE SEQUENCE
    --------------------------*/
    function updateSequence() {
        seqCounter = 1;
        document.querySelectorAll(".seq-no").forEach(el => {
            el.value = seqCounter++;
        });
    }

    /* -------------------------
       ADD ITEM ROW
    --------------------------*/
    if (addItemBtn) {
        addItemBtn.addEventListener("click", function () {

            const selectedOption = itemSelect.options[itemSelect.selectedIndex];

            if (!selectedOption || !selectedOption.value) {
                Swal.fire('Warning', 'Please select an item', 'warning');
                return;
            }

            const itemId = selectedOption.value;
            const itemName = selectedOption.text;
            const price = parseFloat(selectedOption.dataset.price);

            // Prevent duplicate items
            const existing = document.querySelector(`[data-item-id="${itemId}"]`);
            if (existing) {
                Swal.fire('Info', 'Item already added', 'info');
                return;
            }

            const row = document.createElement("tr");
            row.setAttribute("data-item-id", itemId);

            row.innerHTML = `
            <td>
                <input type="text" class="form-control seq-no" value="${seqCounter}" readonly>
            </td>
            <td class="item-name">${itemName}</td>
            <td>
                <input type="number" class="form-control price" value="${price}" readonly>
            </td>
            <td>
                <input type="number" class="form-control qty" value="1" min="1">
            </td>
            <td>
                <input type="number" class="form-control total-price" value="${price.toFixed(2)}" readonly>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger remove-row">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        `;

            tableBody.appendChild(row);
            seqCounter++;
            updateGrandTotal();
        });
    }

    if (tableBody) {
        /* -------------------------
            QUANTITY CHANGE
        --------------------------*/
        tableBody.addEventListener("input", function (e) {
            if (e.target.classList.contains("qty")) {
                const row = e.target.closest("tr");
                const price = parseFloat(row.querySelector(".price").value);
                let qty = parseInt(e.target.value);

                if (isNaN(qty) || qty < 1) {
                    qty = 1;
                    e.target.value = 1;
                }

                row.querySelector(".total-price").value = (price * qty).toFixed(2);
                updateGrandTotal();
            }
        });


        /* -------------------------
           REMOVE ROW
        --------------------------*/
        tableBody.addEventListener("click", function (e) {
            if (e.target.closest(".remove-row")) {
                e.target.closest("tr").remove();
                updateSequence();
                updateGrandTotal();
            }
        });
    }

    /* -------------------------
       DEPARTMENT CHANGE HOOK
    --------------------------*/
    window.resetTransactionTable = function () {
        resetTable();
    };

});

//save item transaction
const saveMappingBtn = document.getElementById('saveMappingBtn');
if (saveMappingBtn) {
    saveMappingBtn.addEventListener('click', function () {

        const departmentId = document.getElementById('department_id').value;
        const date = document.getElementById('department_id').value;

        if (!departmentId) {
            Swal.fire('Error', 'Please select a department', 'error');
            return;
        }

        const rows = document.querySelectorAll('table tbody tr');

        if (rows.length === 0) {
            Swal.fire('Error', 'Please add at least one item', 'error');
            return;
        }

        const items = [];

        rows.forEach(row => {
            items.push({
                item_id: row.getAttribute('data-item-id'),
                seq_no: row.querySelector('.seq-no').value,
                price: row.querySelector('.price').value,
                quantity: row.querySelector('.qty').value,
                total_price: row.querySelector('.total-price').value
            });
        });

        Swal.fire({
            title: 'Saving...',
            text: 'Please wait while data is being saved',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => Swal.showLoading()
        });

        $.ajax({
            url: './ajax/save_department_item_transaction.php',
            type: 'POST',
            dataType: 'json',
            data: {
                department_id: departmentId,
                items: items
            },
            success: function (response) {
                Swal.close();

                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });

                } else {
                    Swal.fire('Error', response.message || 'Save failed', 'error');
                }
            },
            error: function () {
                Swal.close();
                Swal.fire('Error', 'Server error occurred', 'error');
            }
        });

    });
}

//fetch seq items
$(document).ready(function () {
    // Initialize DataTable with server-side processing
    var table = $('#itemSeqTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "ajax/get_department_item_transactions.php",
            "type": "POST",
            "data": function (d) {
                d.search_value = d.search.value;
            }
        },
        "columns": [{
            "data": "serial",
            "orderable": false,
            "searchable": false,
            "render": function (data, type, row, meta) {
                return data;
            }
        },
        {
            "data": "date",
            "orderable": false,
            "searchable": true,
            "render": function (data, type, row, meta) {
                return $('<div>').text(data).html();
            }
        },
        {
            "data": "department",
            "orderable": false,
            "searchable": true,
            "render": function (data, type, row, meta) {
                return $('<div>').text(data).html();
            }
        },
        {
            "data": "item",
            "orderable": false,
            "searchable": false,
            "render": function (data, type, row, meta) {
                return $('<div>').text(data).html();
            }
        },
        {
            "data": "seq_no",
            "orderable": false,
            "searchable": false,
            "render": function (data, type, row, meta) {
                return $('<div>').text(data).html();
            }
        },
        {
            "data": "price",
            "orderable": false,
            "searchable": false,
            "render": function (data, type, row, meta) {
                return $('<div>').text(data).html();
            }
        },
        {
            "data": "quantity",
            "orderable": false,
            "searchable": false,
            "render": function (data, type, row, meta) {
                return $('<div>').text(data).html();
            }
        },
        {
            "data": "total",
            "orderable": false,
            "searchable": false,
            "render": function (data, type, row, meta) {
                return $('<div>').text(data).html();
            }
        },
        {
            "data": "id",
            "orderable": false,
            "searchable": false,
            "render": function (data, type, row, meta) {
                // Render actions dropdown
                const isPublic = (row.status == 1);

                let actionsHtml = '<div class="d-flex justify-content-center">' +
                    '<div class="dropdown">' +
                    '<button class="btn btn-sm btn-primary dropdown-toggle" type="button" ' +
                    'id="actionDropdown' + data + '" data-toggle="dropdown" ' +
                    'aria-haspopup="true" aria-expanded="false">' +
                    '<i class="fa-solid fa-cog"></i> Actions' +
                    '</button>' +
                    '<div class="dropdown-menu" aria-labelledby="actionDropdown' + data + '">' +
                    '<a href="#" onclick="confirmTransactionDelete(' + data + ')" class="dropdown-item text-danger">' +
                    '<i class="fa-solid fa-trash"></i> Delete' +
                    '</a>' +
                    '</div>' +
                    '</div>' +
                    '</div>';

                return actionsHtml;
            }
        }
        ],
        "order": [],
        "columnDefs": [{
            "targets": [0, 1, 2, 3, 4, 5, 6, 7, 8],
            "orderable": false
        }],
        "pageLength": 10,
        "lengthMenu": [10, 25, 50, 100],
        "language": {
            "processing": "Loading items...",
            "emptyTable": "No item found",
            "zeroRecords": "No matching item found"
        },
        "stateSave": true,
        "stateDuration": 60 * 60 * 24,
        "responsive": true,
        "drawCallback": function (settings) {
            $('[data-toggle="tooltip"]').tooltip();

            // Auto-refresh for processing videos
            const processingBadges = document.querySelectorAll('.badge-info');
            if (processingBadges.length > 0) {
                setTimeout(() => {
                    $('#itemSeqTable').DataTable().ajax.reload(null, false);
                }, 30000);
            }
        },
        "error": function (xhr, error, thrown) {
            console.error('DataTable Error:', error, thrown);
            Swal.fire({
                icon: 'error',
                title: 'Loading Error',
                text: 'Failed to load items. Please refresh the page.',
                confirmButtonText: 'Refresh',
                allowOutsideClick: false
            }).then(() => {
                location.reload();
            });
        }
    });
});

function confirmTransactionDelete(id) {

    Swal.fire({
        title: 'Are you sure?',
        text: 'This will be permanently deleted!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {

        if (!result.isConfirmed) return;

        Swal.fire({
            title: 'Deleting...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => Swal.showLoading()
        });

        $.ajax({
            url: './ajax/delete_department_item_transaction.php',
            type: 'POST',
            dataType: 'json',
            data: { id },

            success: function (response) {
                Swal.close();

                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: response.title || 'Deleted',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        $('#itemSeqTable').DataTable().ajax.reload(null, false);
                    });
                } else {
                    Swal.fire(
                        response.title || 'Error',
                        response.message || 'Delete failed',
                        'error'
                    );
                }
            },

            error: function (xhr) {
                Swal.close();

                let message = 'Server error. Please try again.';

                if (xhr.status === 403) {
                    message = 'Session expired. Please login again.';
                }

                Swal.fire('Error', message, 'error');
            }
        });
    });
}
