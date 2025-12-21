const MAX_CHARS = 300;
let editor = null;

const textarea = document.getElementById('item_description');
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
const itemForm = document.getElementById('itemForm');

if (itemForm) {
    itemForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const name = document.getElementById('item_name').value.trim();
        const price = document.getElementById('deafult_price').value;
        const code = document.getElementById('item_code').value.trim();
        const type = document.getElementById('type').value.trim();
        const itemId = document.getElementById('item_id')?.value ?? null;
        const descriptionHTML = editor.value;

        // --------------------
        // Validation
        // --------------------
        if (name.length < 3) {
            Swal.fire("Validation Error", "Item name must be at least 3 characters long", "warning");
            return;
        }

        if (!code) {
            Swal.fire("Validation Error", "Item code is not provided", "warning");
            return;
        }

        if (price === '' || isNaN(price) || Number(price) < 0) {
            Swal.fire("Validation Error", "Default price must be a positive number", "warning");
            return;
        }

        // --------------------
        // FormData
        // --------------------
        const formData = new FormData();
        formData.append('type', type);
        formData.append('item_name', name);
        formData.append('item_code', code);
        formData.append('default_price', price);
        formData.append('item_description', descriptionHTML);
        if (itemId) {
            formData.append('item_id', itemId);
        }

        const submitBtn = itemForm.querySelector('button[type="submit"]');
        submitBtn.disabled = true;

        // --------------------
        // SweetAlert Loader
        // --------------------
        Swal.fire({
            title: 'Saving...',
            text: 'Please wait while we save the item',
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
            url: './ajax/save_item_details.php',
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
                        window.location.href = './items';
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
    var table = $('#itemTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "ajax/get_items.php",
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
            "data": "item_name",
            "orderable": false,
            "searchable": true,
            "render": function (data, type, row, meta) {
                return $('<div>').text(data).html();
            }
        },
        {
            "data": "item_code",
            "orderable": false,
            "searchable": false,
            "render": function (data, type, row, meta) {
                return $('<div>').text(data).html();
            }
        },
        {
            "data": "default_price",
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
                    actionsHtml += '<a href="#" onclick="toggleItemStatus(' + data + ', \'unlist\')" class="dropdown-item text-danger">' +
                        '<i class="fa-solid fa-ban"></i> Unlist' +
                        '</a>';
                } else {
                    actionsHtml += '<a href="#" onclick="toggleItemStatus(' + data + ', \'public\')" class="dropdown-item text-success">' +
                        '<i class="fa-solid fa-check"></i> Public' +
                        '</a>';
                }

                // View and Delete actions
                actionsHtml += '<a href="./item_details?id=' + data + '" class="dropdown-item">' +
                    '<i class="fa-solid fa-eye"></i> View' +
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
            "targets": [0, 1, 2, 3, 4],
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
                    $('#itemTable').DataTable().ajax.reload(null, false);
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

    const params = new URLSearchParams(window.location.search);

    const itemId = params.has('id') ? params.get('id') : null;

    var table2 = $('#mappedDeptTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "ajax/get_mapped_departments.php",
            "type": "POST",
            "data": function (d) {
                d.search_value = d.search.value;
                d.item_id = itemId;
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
            "data": "department_name",
            "orderable": false,
            "searchable": true,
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
            "data": "id",
            "orderable": false,
            "searchable": false,
            "render": function (data, type, row, meta) {

                let actionsHtml = '<div class="d-flex justify-content-center">' +
                    '<div class="dropdown">' +
                    '<button class="btn btn-sm btn-primary dropdown-toggle" type="button" ' +
                    'id="actionDropdown' + data + '" data-toggle="dropdown" ' +
                    'aria-haspopup="true" aria-expanded="false">' +
                    '<i class="fa-solid fa-cog"></i> Actions' +
                    '</button>' +
                    '<div class="dropdown-menu" aria-labelledby="actionDropdown' + data + '">' +
                    '<a href="#" onclick="confirmDepartmentDelete(' + data + ')" class="dropdown-item text-danger">' +
                    '<i class="fa-solid fa-trash"></i> Delete' +
                    '</a>' +
                    '<a href="#" class="dropdown-item text-primary" data-toggle="modal" onclick="setPriceData(' + data + ', ' + row['price'] + ')" data-target="#editPriceModal">' +
                    '<i class="fa-solid fa-pen"></i> Edit price' +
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
            "processing": "Loading mapped departments...",
            "emptyTable": "No mapped department found",
            "zeroRecords": "No matching mapped department found"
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
                    $('#mappedDeptTable').DataTable().ajax.reload(null, false);
                }, 30000);
            }
        },
        "error": function (xhr, error, thrown) {
            console.error('DataTable Error:', error, thrown);
            Swal.fire({
                icon: 'error',
                title: 'Loading Error',
                text: 'Failed to load mapped departments. Please refresh the page.',
                confirmButtonText: 'Refresh',
                allowOutsideClick: false
            }).then(() => {
                location.reload();
            });
        }
    });
});

function toggleItemStatus(id, action) {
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
        text: 'Please wait while we update the item status',
        icon: 'info',
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: './ajax/toggle_item_status.php',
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
                    text: response.message || 'Item status updated successfully',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    refreshItemsTable();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: response.title || 'Error',
                    text: response.message || 'Failed to update item status',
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
        text: "This item will be permanently deleted!",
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
            url: './ajax/delete_item.php',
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
                        $('#itemTable').DataTable().ajax.reload(null, false);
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

function confirmDepartmentDelete(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This mapping will be permanently deleted!",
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
            url: './ajax/delete_mapped_item.php',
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
                        $('#mappedDeptTable').DataTable().ajax.reload(null, false);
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

function setPriceData(id, price) {
    $('#mapping_id').val(id);
    $('#price').val(price);

    // Enable submit button
    $('#editPrice').prop('disabled', false);
}

$('#editPriceModal form').on('submit', function (e) {
    e.preventDefault();

    const mappingId = $('#mapping_id').val();
    const price = $('#price').val();

    if (!mappingId || !price) {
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
        text: 'Please wait while we update the item price',
        icon: 'info',
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: './ajax/update_mapped_item_price.php',
        type: 'POST',
        data: {
            id: mappingId,
            price: price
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
                    text: response.message || 'Item price updated successfully',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: response.title || 'Error',
                    text: response.message || 'Failed to update item price',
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
});



function refreshItemsTable() {
    const table = $('#itemTable').DataTable();
    if (table) {
        table.ajax.reload(null, false);
    }
}

function refreshmappedDeptTable() {
    const table = $('#mappedDeptTable').DataTable();
    if (table) {
        table.ajax.reload(null, false);
    }
}

