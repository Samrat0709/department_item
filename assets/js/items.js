const MAX_CHARS = 300;

const editor = Jodit.make("#item_description", {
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

// Utility: get plain text length
function getPlainText() {
    const div = document.createElement("div");
    div.innerHTML = editor.value || '';
    return (div.textContent || div.innerText || '').trim();
}

// Enforce character limit on change (covers typing, paste, mobile)
editor.events.on('change', function () {
    const text = getPlainText();

    if (text.length > MAX_CHARS) {
        const trimmed = text.substring(0, MAX_CHARS);
        editor.value = trimmed;
    }
});

// Handle paste explicitly
editor.events.on('beforePaste', function (e) {
    const text = getPlainText();
    if (text.length >= MAX_CHARS) {
        e.preventDefault();
        return false;
    }
});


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
        const plainText = getPlainText();
        const descriptionHTML = editor.value;

        // --------------------
        // Validation
        // --------------------
        if (name.length < 3) {
            Swal.fire("Validation Error", "Item name must be at least 3 characters long", "warning");
            return;
        }

        if(!code){
            Swal.fire("Validation Error", "Item code is not provided", "warning");
            return;
        }

        if (price === '' || isNaN(price) || Number(price) < 0) {
            Swal.fire("Validation Error", "Default price must be a positive number", "warning");
            return;
        }

        if (plainText.length === 0) {
            Swal.fire("Validation Error", "Item description is required", "warning");
            return;
        }

        if (plainText.length > MAX_CHARS) {
            Swal.fire("Validation Error", "Item description cannot exceed 300 characters", "warning");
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
        if(itemId){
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

