$(document).ready(function () {
    loadCart();

    $('#openCartBtn').click(function () {
        $('#cartOverlay').fadeIn(200);
        $('#cartDrawer').addClass('open');
        loadCart();
    });

    $('#closeCartBtn, #cartOverlay').click(function () {
        $('#cartOverlay').fadeOut(200);
        $('#cartDrawer').removeClass('open');
    });

    $(document).on('click', '.product-preview, .product-title-trigger', function () {
        const card = $(this).closest('.product-card');
        const image = card.find('.product-img');

        $('#productModalImage').attr({
            src: image.attr('src'),
            alt: image.attr('alt')
        });
        $('#productModalTitle').text(card.find('.product-title').text());
        $('#productModalDescription').text(card.find('.product-desc').text());
        $('#productModalPrice').text(card.find('.product-price').text());
        $('#productModalAdd').attr('data-id', card.data('id'));
        $('#productModal')[0].showModal();
    });

    $('.product-modal-close').click(function () {
        $('#productModal')[0].close();
    });

    $('#productModal').on('click', function (event) {
        if (event.target === this) {
            this.close();
        }
    });

    $(document).on('click', '.btn-add-cart[data-id]', function () {
        const button = $(this);
        const productId = $(this).data('id');
        $.post(BASE_PATH + 'api/apicart_action.php', { action: 'add', id: productId }, function (data) {
            if (data.status === 'success') {
                $('#navCartCount').text(data.total_qty);
                showToast('Added to your VINTERA bag!');
                if (button.is('#productModalAdd')) {
                    $('#productModal')[0].close();
                }
                loadCart();
            }
        }, 'json').fail(showCartError);
    });

    $(document).on('click', '.qty-update', function () {
        const productId = $(this).data('id');
        const change = $(this).data('change');
        $.post(BASE_PATH + 'api/apicart_action.php', { action: 'update', id: productId, change: change }, function (data) {
            $('#navCartCount').text(data.total_qty);
            loadCart();
        }, 'json').fail(showCartError);
    });

    $('#coffeeSearch').on('keyup', function () {
        const value = $(this).val().toLowerCase();
        $('.product-card').filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
});

function loadCart() {
    $.post(BASE_PATH + 'api/apicart_action.php', { action: 'fetch' }, function (data) {
        $('#cartItemsContainer').html(data.html);
        $('#cartSubtotal').text('Rs. ' + data.subtotal.toLocaleString());
        $('#navCartCount').text(data.total_qty);

        if (data.total_qty === 0) {
            $('#checkoutLink').hide();
        } else {
            $('#checkoutLink').show();
        }
    }, 'json').fail(showCartError);
}

function showToast(msg) {
    const toast = $('#toast');
    toast.text(msg).addClass('show');
    setTimeout(function () {
        toast.removeClass('show');
    }, 2500);
}

function showCartError() {
    showToast('Could not update your cart. Please try again.');
}