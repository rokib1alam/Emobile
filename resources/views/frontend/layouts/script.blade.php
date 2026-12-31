<!-- Latest jQuery -->
<script src="{{asset('/')}}frontend/assets/js/jquery-3.7.0.min.js"></script>
<!-- jquery-ui -->
<script src="{{asset('/')}}frontend/assets/js/jquery-ui.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- owl-carousel min js  -->
<script src="{{asset('/')}}frontend/assets/owlcarousel/js/owl.carousel.min.js"></script>
<!-- magnific-popup min js  -->
<script src="{{asset('/')}}frontend/assets/js/magnific-popup.min.js"></script>
<!-- waypoints min js  -->
<script src="{{asset('/')}}frontend/assets/js/waypoints.min.js"></script>
<!-- parallax js  -->
<script src="{{asset('/')}}frontend/assets/js/parallax.js"></script>
<!-- countdown js  -->
<script src="{{asset('/')}}frontend/assets/js/jquery.countdown.min.js"></script>
<!-- imagesloaded js -->
<script src="{{asset('/')}}frontend/assets/js/imagesloaded.pkgd.min.js"></script>
<!-- isotope min js -->
<script src="{{asset('/')}}frontend/assets/js/isotope.min.js"></script>
<!-- jquery.dd.min js -->
<script src="{{asset('/')}}frontend/assets/js/jquery.dd.min.js"></script>
<!-- slick js -->
<script src="{{asset('/')}}frontend/assets/js/slick.min.js"></script>
<!-- elevatezoom js -->
<script src="{{asset('/')}}frontend/assets/js/jquery.elevatezoom.js"></script>
<!-- scripts js -->
<script src="{{asset('/')}}frontend/assets/js/scripts.js"></script>
<script>
$(document).ready(function() {
    $(document).on('click', '#pagination-links a', function(e) {
        e.preventDefault();

        let url = $(this).attr('href');

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'html',
            success: function(data) {
                // ধরে নিচ্ছি সার্ভার থেকে পুরো ব্লেড রিটার্ন করবে যার মধ্যে টেবিল + pagination রয়েছে
                // তুমি চাইলে কন্টেইনার আলাদা করেও করতে পারো
                $('#orders-container').html($(data).find('#orders-container').html());
                $('#pagination-links').html($(data).find('#pagination-links').html());

                // যদি তোমার পেজের অন্য কিছু আপডেট করতে হয় এখানে করতে পারো
            },
            error: function() {
                toastr.error('Something went wrong. Please try again.');
            }
        });
    });
});
</script>


<script>
    $('#add_cart_form').submit(function(e) {
        e.preventDefault();

        let color = $('#product-color').val();

        if (!color) {
            toastr.warning('Please select color.');
            return false;
        }

        var url = $(this).attr('action');
        var request = $(this).serialize();

        $('.loading').removeClass('d-none');

        $.ajax({
            url: url,
            type: 'POST',
            data: request,
            success: function(data) {
                if (data.status === 'success') {
                    toastr.success(data.message);
                    $('#add_cart_form')[0].reset();

                    // ✅ Close modal and fix screen freeze
                    $('#quickviewModal').modal('hide');

                    setTimeout(function () {
                        $('body').removeClass('modal-open');
                        $('.modal-backdrop').remove();
                        $('body').css('overflow', 'auto'); // ✅ unlock scrolling
                    }, 500);

                    updateCart();
                } else {
                    toastr.error(data.message || 'Something went wrong!');
                }

                $('.loading').addClass('d-none');
            },
            error: function() {
                toastr.error('Something went wrong!');
                $('.loading').addClass('d-none');
            }
        });
    });

    function updateCart() {
        $.ajax({
            url: '{{ route("cart.items") }}',
            type: 'GET',
            success: function(data) {
                $('#cart-count').text(data.cartCount);
                $('.cart_count').text(data.cartCount);

                // Header-এর bag icon-এর পাশের amount আর mini-cart-এর subtotal — দুটোই বদলাও
                $('#cart-total-amount').html(
                    '<span class="currency_symbol">{{ $setting->currency }}</span>' + data.subtotal
                );
                $('#cart-total .cart_price').html(
                    '<span class="price_symbole">{{ $setting->currency }}</span>' + data.subtotal
                );

                $('#cart-list').empty();

                if (!data.cartItems || data.cartItems.length === 0) {
                    $('#cart-list').append('<li>{{ __('site.cart.no_items') }}</li>');
                }

                $.each(data.cartItems, function(index, item) {
                    $('#cart-list').append(
                        `<li id="cart-item-${item.rowId}">
                            <a href="javascript:void(0);" class="item_remove remove-cart-item" data-id="${item.rowId}">
                                <i class="ion-close"></i>
                            </a>
                            <a href="#">
                                <img src="{{ asset('') }}${item.options.thumbnail}" alt="cart_thumb">
                                ${item.name.substring(0, 20)}...
                            </a>
                            <span class="cart_quantity">
                                ${item.qty} x
                                <span class="cart_amount">
                                    <span class="price_symbole">{{ $setting->currency }}</span>${item.price}
                                </span>
                            </span>
                        </li>`
                    );
                });
            },
            error: function() {
                toastr.error('Failed to update cart.');
         }
        });
    }

  $(document).on('click', '.remove-cart-item', function(e) {
      e.preventDefault(); // Prevent the default action of the anchor tag

      let cartItemId = $(this).data('id'); // Get the ID of the cart item

      $.ajax({
          url: '/cart/remove/' + cartItemId,
          type: 'DELETE', // Ensure your route supports DELETE method
          data: {
              _token: '{{ csrf_token() }}', // CSRF token for security
          },
          success: function(data) {
              if (data.success) {
                  toastr.success(data.message);
                  $('#cart-item-' + cartItemId).remove(); // Remove the item from the DOM
                  updateCart();
                  if (data.cart) {
                      updateCartTable(data.cart); // Call the function to update cart count and total
                  }
                  // Cart page-এর মোট হিসাব থাকলে সেটাও বদলে দাও
                  if (data.cartSubtotal !== undefined && $('#cart-subtotal').length) {
                      var currency = $('#cart-subtotal').data('currency') || '';
                      $('#cart-subtotal').text(currency + data.cartSubtotal);
                      $('#cart-tax').text(currency + data.cartTax);
                      $('#cart-shipping').text(currency + data.cartShipping);
                      $('#cart-amount').text(currency + data.cartTotal);
                  }
              }
          },
          error: function() {
              toastr.error('Server error occurred!');
          }
      });
  });

    $(document).on('click', '.add-to-cart', function (e) {
        e.preventDefault();

        var button = $(this);
        var originalHtml = button.html();
        var id = button.data('id');
        var price = button.data('price');
        var color = button.data('color');
        var size = button.data('size');
        var qty = button.data('qty');

        $.ajax({
            url: "{{ route('add.to.cart.quickview') }}", // Or your actual Add-to-Cart route
            type: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                id: id,
                price: price,
                color: color,
                size: size,
                qty: qty
            },
            beforeSend: function () {
                button.prop('disabled', true).text('Adding...');
            },
            success: function (data) {
                toastr.success(data.message);
                updateCart(); // refresh the mini cart
            },
            error: function () {
                toastr.error('Something went wrong!');
            },
            complete: function () {
                // আগের লেখা/আইকন ফিরিয়ে দাও — আইকন বাটন আইকনই থাকবে
                button.prop('disabled', false).html(originalHtml);
            }
        });
    });

    //update cart table
    function updateCartTable(cart) {
        let tbody = '';
        let sum = 0;
            $.each(cart, function (key, product) {
                sum += product.subtotal;
                tbody += `
                    <tr>
                        <td class="product-thumbnail"><a href="#"><img src="${product.options.thumbnail}" alt="img"></a></td>
                        <td class="product-name" data-title="Product"><a href="#" target="_blank">${product.name}</a></td>
                        <td class="product-price" data-title="Price">${product.price}</td>
                        <td class="product-quantity" data-title="Quantity">
                            <div class="quantity">
                                <input type="button" value="-" class="minus">
                                <input type="number" name="data[${key}][qty]" value="${product.qty}" title="Qty" class="qty" size="4">
                                <input type="button" value="+" class="plus">
                            </div>
                        </td>
                        <td class="product-subtotal" data-title="Total">${product.subtotal}</td>
                        <td class="product-remove" data-title="Remove">
                            <a href="javascript:void(0);" class="item_remove remove-cart-item" data-id="${product.rowId}">
                                <i class="ti-close"></i>
                            </a>
                        </td>
                    </tr>`;
            });
        $('tbody').html(tbody);
        // Update any other elements, such as the total sum, if necessary
    }

</script>

<script>
    // Color select
    $(document).on('click', '.product_color_switch span', function () {
        $('.product_color_switch span').removeClass('active');
        $(this).addClass('active');
        $('#product-color').val($(this).data('color'));
    });

</script>


<script>
    // Live Suggestion AJAX
    $(document).ready(function () {
        $('#search_input').on('keyup', function () {
            let query = $(this).val();
            if (query.length > 1) {
                $.ajax({
                    url: "{{ route('ajax.search') }}",
                    method: "GET",
                    data: { query: query },
                    success: function (data) {
                        $('#search_result').fadeIn().html(data);
                    }
                });
            } else {
                $('#search_result').fadeOut();
            }
        });

        // Click outside to hide suggestion
        $(document).on('click', function (e) {
            if (!$(e.target).closest('#search_input, #search_result').length) {
                $('#search_result').fadeOut();
            }
        });
    });

    // Redirect to SEO-friendly result page
    function redirectSearchURL(event) {
        event.preventDefault();
        let keyword = document.getElementById('search_input').value.trim();
        if (keyword.length > 0) {
            window.location.href = "/search-result/" + encodeURIComponent(keyword);
        }
        return false;
    }
</script>

<script>
    function addToCompare(productId) {
        console.log("Clicked product ID:", productId); // test

        axios.get(`/add-to-compare/${productId}`)
            .then(function (response) {
                console.log(response.data); // test
                const data = response.data;
                if(data.status === 'success') {
                    toastr.success(data.message);
                } else if(data.status === 'warning') {
                    toastr.warning(data.message);
                } else {
                    toastr.error('Unexpected response from server.');
                }
            })
            .catch(function (error) {
                console.error(error); // test
                toastr.error('Failed to add product to compare.');
            });
        }
</script>

<script>
    $(document).on('click', '.remove-from-compare', function (e) {
        e.preventDefault();

        let productId = $(this).data('id');

        $.ajax({
            url: '/compare/remove/' + productId,
            type: 'GET',
            success: function (response) {
                if (response.status === 'success') {
                    toastr.success(response.message);

                    // Remove all <td> related to the product across rows
                    $('td[data-product-id="' + productId + '"]').remove();

                    // If no products left in table
                    if ($('td[data-product-id]').length === 0) {
                        $('#compareTable').remove();
                        $('#compare-empty-msg').removeClass('d-none');
                    }

                } else {
                    toastr.error(response.message);
                }
            },
            error: function () {
                toastr.error('Something went wrong!');
            }
        });
    });
</script>


<script>
    $(document).on('click', '.wishlist-remove-btn', function () {
        var itemId = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "Do you want to remove this item from your wishlist?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, remove it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('wishlist.remove') }}", // example route
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: itemId
                    },
                    success: function (response) {
                        toastr.success(response.message);
                        // Optionally remove row from DOM
                        location.reload(); // or use $('#row-' + itemId).remove();
                    },
                    error: function () {
                        toastr.error('Something went wrong!');
                    }
                });
            }
        });
    });
</script>




<script src="{{asset('/')}}admin/assets/js/plugins/sweetalert2.all.min.js"></script>
<script src="{{ asset('/') }}frontend/assets/js/script.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    // সব toast একই রকম দেখাবে — একটাই global সেটিং (position, সময়, close বাটন, z-index)
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "preventDuplicates": false,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut",
        "zIndex": 99999
    };

    // Session flash মেসেজও একই toast-এ দেখাবে
    @if(session('success'))
        toastr.success({!! json_encode(session('success')) !!});
    @endif

    @if(session('error'))
        toastr.error({!! json_encode(session('error')) !!});
    @endif
</script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const toggleBtn = document.getElementById('menuToggleBtn');
        const tabMenu = document.getElementById('tabmenubar');
        const toggleIcon = document.getElementById('toggleIcon');

        if (toggleBtn && tabMenu) {
            toggleBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                tabMenu.classList.toggle('show');
                
                // Icon change between menu and close
                if (tabMenu.classList.contains('show')) {
                    toggleIcon.classList.remove('ion-android-menu');
                    toggleIcon.classList.add('ion-android-close'); // Cross icon
                } else {
                    toggleIcon.classList.remove('ion-android-close');
                    toggleIcon.classList.add('ion-android-menu'); // Hamburger icon
                }
            });

            // Tab link e click korle menu close hobe ebong icon reset hobe
            tabMenu.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', function () {
                    tabMenu.classList.remove('show');
                    toggleIcon.classList.remove('ion-android-close');
                    toggleIcon.classList.add('ion-android-menu');
                });
            });

            // Baire click korle menu close hobe
            document.addEventListener('click', function (event) {
                if (!toggleBtn.contains(event.target) && !tabMenu.contains(event.target)) {
                    tabMenu.classList.remove('show');
                    toggleIcon.classList.remove('ion-android-close');
                    toggleIcon.classList.add('ion-android-menu');
                }
            });
        }
    });
</script>
