document.addEventListener('DOMContentLoaded', function() {
    var button = document.getElementById('choose-from-library-button');
    var removeButton = document.getElementById('remove-default-thumbnail');
    var hiddenInput = document.getElementById('matty_default_thumbnail_id');
    var preview = document.getElementById('matty_default_thumbnail_preview');
    if (button && hiddenInput && removeButton && preview) {
        // Set initial button text and remove button visibility based on whether an image is selected
        updateUI();

        button.addEventListener('click', function(e) {
            e.preventDefault();
            var custom_uploader = wp.media({
                title: 'Select Default Thumbnail',
                button: {
                    text: 'Select Image'
                },
                multiple: false,
                library: {
                    type: 'image'
                }
            }).on('select', function() {
                var attachment = custom_uploader.state().get('selection').first().toJSON();
                hiddenInput.value = attachment.id;
                var thumb_url = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
                preview.innerHTML = '<img src="' + thumb_url + '" alt="" style="max-width: 150px;" />';
                // Update UI after selection
                updateUI();
            });
            custom_uploader.open();
        });

        removeButton.addEventListener('click', function(e) {
            e.preventDefault();
            hiddenInput.value = '';
            preview.innerHTML = '';
			button.classList.add('button-hero');
			button.classList.remove('button-secondary');
			removeButton.style.display = 'none';
            updateUI();
        });

        function updateUI() {
            if (hiddenInput.value && hiddenInput.value !== '0') {
                button.textContent = button.dataset.updateText || 'Change Default Thumbnail Image';
                button.dataset.state = 'has-image';
				button.classList.remove('button-hero');
				button.classList.add('button-secondary');
                removeButton.style.display = 'inline-block';
            } else {
                button.textContent = button.dataset.chooseText || 'Choose a Default Thumbnail Image';
                button.dataset.state = '';
                removeButton.style.display = 'none';
            }
        }
    }
});