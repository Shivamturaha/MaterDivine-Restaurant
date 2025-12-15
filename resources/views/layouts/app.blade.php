<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">

  <title>@yield('title', 'Feane - Restaurant')</title>

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.css') }}" />
  
  <!-- owl slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  
  <!-- nice select -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" integrity="sha512-CruCP+TD3yXzlvvijET8wV5WxxEh5H8P4cmz0RFbKK6FlZ2sYl3AEsKlLPHbniXKSrDdFewhbmBK5skbdsASbQ==" crossorigin="anonymous" />
  
  <!-- font awesome style -->
  <link href="{{ asset('assets/css/font-awesome.min.css') }}" rel="stylesheet" />

  <!-- Custom styles -->
  <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet" />
  
  <!-- responsive style -->
  <link href="{{ asset('assets/css/responsive.css') }}" rel="stylesheet" />

  @stack('styles')
  
  <style>
    /* Fix for sub pages navbar - dark background with white text */
    body.sub_page .header_section {
      background-color: #222831 !important;
    }
    
    body.sub_page .navbar-brand span,
    body.sub_page .custom_nav-container .navbar-nav .nav-item .nav-link,
    body.sub_page .user_option .user_link,
    body.sub_page .custom_nav-container .nav_search-btn {
      color: #ffffff !important;
    }
    
    body.sub_page .user_option .cart_link svg {
      fill: #ffffff !important;
    }
    
    body.sub_page .custom_nav-container .navbar-nav .nav-item.active .nav-link,
    body.sub_page .custom_nav-container .navbar-nav .nav-item:hover .nav-link {
      color: #ffbe33 !important;
    }
    
    /* User dropdown styling */
    .user_option .dropdown-toggle::after {
      display: none;
    }
    .user_dropdown a:hover {
      background: rgba(255,190,51,0.1) !important;
      transform: translateX(5px);
    }
    .user_dropdown button:hover {
      background: #dc3545 !important;
      color: #fff !important;
    }
    
    /* Dropdown Login button - with hover effect like Create Account */
    .dropdown-login-btn {
      background: linear-gradient(135deg, #ffbe33, #ff9500) !important;
      color: #222 !important;
      transition: all 0.3s !important;
    }
    .dropdown-login-btn:hover {
      background: linear-gradient(135deg, #ff9500, #ffbe33) !important;
      color: #222 !important;
      transform: translateX(5px) !important;
    }
    
    /* Profile page tabs styling */
    .nav-tabs .nav-link {
      color: #fff;
      background: #333;
      border: none;
      margin-right: 5px;
      border-radius: 5px 5px 0 0;
    }
    .nav-tabs .nav-link.active {
      background: #ffbe33;
      color: #222;
    }
    .nav-tabs .nav-link:hover {
      background: #ffbe33;
      color: #222;
    }
  </style>
</head>
<body @yield('body-class')>

  @yield('content')

  @include('partials.footer')
  @include('partials.cart-modal')
  @include('partials.search-modal')

  <!-- jQuery -->
  <script src="{{ asset('assets/js/jquery-3.4.1.min.js') }}"></script>
  
  <!-- popper js -->
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
  
  <!-- bootstrap js -->
  <script src="{{ asset('assets/js/bootstrap.js') }}"></script>
  
  <!-- owl slider -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
  
  <!-- isotope js -->
  <script src="https://unpkg.com/isotope-layout@3.0.4/dist/isotope.pkgd.min.js"></script>
  
  <!-- nice select -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>
  
  <!-- custom js -->
  <script src="{{ asset('assets/js/custom.js') }}"></script>

  <!-- Cart JS -->
  <script>
    // Load cart on page load
    $(document).ready(function() {
      updateCartBadge();
    });

    function updateCartBadge() {
      $.get('{{ route("cart.index") }}', function(data) {
        if (data.count > 0) {
          $('#headerCartCount').text(data.count).css('display', 'flex');
        } else {
          $('#headerCartCount').hide();
        }
      });
    }

    function loadCart() {
      $('#cartLoading').show();
      $('#cartItems').hide();
      $('#emptyCart').hide();
      $('#cartFooter').hide();
      
      $.get('{{ route("cart.index") }}', function(data) {
        $('#cartLoading').hide();
        let html = '';
        if (data.items && data.items.length > 0) {
          data.items.forEach(function(item) {
            let price = parseFloat(item.price) || 0;
            let qty = parseInt(item.quantity) || 1;
            let itemId = parseInt(item.id);
            html += `
              <div class="cart-item">
                ${item.image ? 
                  `<img src="/storage/${item.image}" alt="${item.name}">` : 
                  `<div class="cart-item-placeholder"><i class="fa fa-cutlery" style="color: #222; font-size: 20px;"></i></div>`
                }
                <div class="cart-item-details">
                  <div class="cart-item-name">${item.name}</div>
                  <div class="cart-item-price">₹${price.toFixed(2)}</div>
                </div>
                <div class="cart-qty-controls">
                  <button class="cart-qty-btn" onclick="updateQty(${itemId}, ${qty - 1})">-</button>
                  <span class="cart-qty">${qty}</span>
                  <button class="cart-qty-btn" onclick="updateQty(${itemId}, ${qty + 1})">+</button>
                </div>
                <button class="cart-remove" onclick="removeFromCart(${itemId})">
                  <i class="fa fa-trash"></i>
                </button>
              </div>
            `;
          });
          $('#cartItems').html(html).show();
          let total = parseFloat(data.total) || 0;
          $('#cartTotal').text('₹' + total.toFixed(2));
          $('#cartItemCount').text(data.count);
          $('#cartFooter').show();
        } else {
          $('#cartItems').html('').hide();
          $('#emptyCart').show();
          $('#cartFooter').hide();
        }
      }).fail(function(xhr, status, error) {
        $('#cartLoading').hide();
        $('#emptyCart').show();
        console.error('Cart load error:', error);
      });
    }

    function addToCart(menuItemId, quantity = 1) {
      $.post('{{ route("cart.add") }}', {
        _token: '{{ csrf_token() }}',
        menu_item_id: menuItemId,
        quantity: quantity
      }, function(data) {
        if (data.success) {
          updateCartBadge();
          // Show toast notification
          showToast(data.message);
        }
      });
    }

    function updateQty(menuItemId, quantity) {
      $.post('{{ route("cart.update") }}', {
        _token: '{{ csrf_token() }}',
        menu_item_id: menuItemId,
        quantity: quantity
      }, function(data) {
        if (data.success) {
          loadCart();
          updateCartBadge();
        }
      });
    }

    function removeFromCart(menuItemId) {
      $.post('{{ route("cart.remove") }}', {
        _token: '{{ csrf_token() }}',
        menu_item_id: menuItemId
      }, function(data) {
        if (data.success) {
          loadCart();
          updateCartBadge();
        }
      });
    }

    function clearCart() {
      $.post('{{ route("cart.clear") }}', {
        _token: '{{ csrf_token() }}'
      }, function(data) {
        if (data.success) {
          loadCart();
          updateCartBadge();
        }
      });
    }

    function showToast(message, type = 'success') {
      var bgColor = type === 'error' ? 'linear-gradient(135deg, #dc3545, #c82333)' : 'linear-gradient(135deg, #ffbe33, #ff9500)';
      var textColor = type === 'error' ? '#fff' : '#222';
      var icon = type === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle';
      let toast = $(`
        <div class="cart-toast" style="position: fixed; bottom: 20px; right: 20px; background: ${bgColor}; color: ${textColor}; padding: 15px 25px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); z-index: 9999; font-weight: 600;">
          <i class="fa ${icon} mr-2"></i>${message}
        </div>
      `);
      $('body').append(toast);
      setTimeout(function() {
        toast.fadeOut(300, function() { $(this).remove(); });
      }, 3000);
    }

    // Order Now button handler
    function handleOrderNow() {
      // Check if restaurant is open (10 AM to 10 PM)
      var now = new Date();
      var hour = now.getHours();
      var isOpen = hour >= 10 && hour < 22;
      
      if (!isOpen) {
        showToast('Sorry! We are closed. Order timing: 10 AM - 10 PM', 'error');
        return;
      }
      
      // Check if user is logged in
      @auth
        // User is logged in - check cart
        $.get('{{ route("cart.index") }}', function(data) {
          if (data.count > 0) {
            // Cart has items - go to checkout
            window.location.href = '{{ route("checkout") }}';
          } else {
            // Cart empty - go to menu
            window.location.href = '{{ route("menu") }}';
          }
        });
      @else
        // Not logged in - show login prompt or go to menu
        if (confirm('Login karein order place karne ke liye?\n\nYa Menu dekhne ke liye Cancel karein.')) {
          window.location.href = '{{ route("login") }}?redirect=checkout';
        } else {
          window.location.href = '{{ route("menu") }}';
        }
      @endauth
    }

    // Quick add to cart with login check
    function quickAddToCart(menuItemId) {
      @auth
        addToCart(menuItemId);
      @else
        showToast('Please login to add items to cart', 'error');
        setTimeout(function() {
          window.location.href = '{{ route("login") }}';
        }, 1500);
      @endauth
    }

    // Proceed to checkout with login check
    function proceedToCheckout() {
      // Check timing first
      var now = new Date();
      var hour = now.getHours();
      var isOpen = hour >= 10 && hour < 22;
      
      if (!isOpen) {
        showToast('Sorry! Orders accepted between 10 AM - 10 PM only', 'error');
        return;
      }
      
      @auth
        $('#cartModal').modal('hide');
        window.location.href = '{{ route("checkout") }}';
      @else
        $('#cartModal').modal('hide');
        showToast('Please login to checkout', 'error');
        setTimeout(function() {
          window.location.href = '{{ route("login") }}?redirect=checkout';
        }, 1500);
      @endauth
    }
  </script>

  @stack('scripts')
  
  <!-- Search Functionality -->
  <script>
  $(function() {
    var searchTimer;
    
    $('#searchModal').on('shown.bs.modal', function() {
      $('#searchInput').focus();
      // Load initial suggestions
      $.ajax({
        url: '/search/suggestions',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
          console.log('Suggestions loaded:', data);
          // Show categories
          if (data.categories && data.categories.length > 0) {
            var catHtml = '';
            $.each(data.categories, function(i, cat) {
              catHtml += '<span class="category-tag" data-slug="' + cat.slug + '">' + cat.name + '</span>';
            });
            $('#categoryTags').html(catHtml);
            $('#categoriesSection').show();
          }
          // Show trending
          if (data.trending && data.trending.length > 0) {
            var trendHtml = '';
            $.each(data.trending, function(i, item) {
              var img = item.image ? '<img src="/storage/' + item.image + '">' : '<div style="height:80px;background:#333;border-radius:8px;margin-bottom:8px;"></div>';
              trendHtml += '<div class="col-6 col-md-3 mb-2"><div class="trending-card" data-id="' + item.id + '">' + img + '<h6>' + item.name + '</h6><span>₹' + Math.round(item.price) + '</span></div></div>';
            });
            $('#trendingItems').html(trendHtml);
            $('#trendingSection').show();
          }
        },
        error: function(xhr, status, err) {
          console.error('Suggestions error:', err);
        }
      });
    });
    
    $('#searchModal').on('hidden.bs.modal', function() {
      $('#searchInput').val('');
      $('#searchCategory, #searchPrice').val('');
      $('#searchResults, #noResults, #searchLoading').hide();
      $('#searchSuggestions').show();
    });
    
    // Search input handler
    $('#searchInput').on('keyup', function() {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(runSearch, 400);
    });
    
    // Filter change handlers
    $('#searchCategory, #searchPrice').on('change', function() {
      runSearch();
    });
    
    // Category tag click
    $(document).on('click', '.category-tag', function() {
      var slug = $(this).data('slug');
      $('#searchCategory').val(slug);
      $('#searchInput').val('');
      runSearch();
    });
    
    // Item click - go to menu
    $(document).on('click', '.search-item, .trending-card', function() {
      var id = $(this).data('id');
      $('#searchModal').modal('hide');
      window.location.href = '/menu#item-' + id;
    });
    
    function runSearch() {
      var q = $('#searchInput').val();
      var cat = $('#searchCategory').val();
      var price = $('#searchPrice').val();
      
      console.log('Searching:', q, cat, price);
      
      if (!q && !cat && !price) {
        $('#searchResults, #noResults, #searchLoading').hide();
        $('#searchSuggestions').show();
        return;
      }
      
      $('#searchSuggestions, #searchResults, #noResults').hide();
      $('#searchLoading').show();
      
      $.ajax({
        url: '/search',
        type: 'GET',
        data: { q: q, category: cat, max_price: price },
        dataType: 'json',
        success: function(data) {
          console.log('Search results:', data);
          $('#searchLoading').hide();
          
          var hasResults = false;
          var menuHtml = '';
          var catHtml = '';
          
          // Categories
          if (data.categories && data.categories.length > 0) {
            hasResults = true;
            catHtml = '<h6 style="color:#ffbe33;margin-bottom:15px;"><i class="fa fa-th-large mr-2"></i>Categories</h6><div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px;">';
            $.each(data.categories, function(i, c) {
              catHtml += '<span class="category-tag" data-slug="' + c.slug + '">' + c.name + '</span>';
            });
            catHtml += '</div>';
          }
          
          // Menu items
          if (data.menu_items && data.menu_items.length > 0) {
            hasResults = true;
            menuHtml = '<h6 style="color:#ffbe33;margin-bottom:15px;"><i class="fa fa-cutlery mr-2"></i>Menu Items</h6>';
            $.each(data.menu_items, function(i, item) {
              var img = item.image ? '<img src="/storage/' + item.image + '">' : '<div class="search-item-placeholder"><i class="fa fa-cutlery" style="color:#ffbe33;"></i></div>';
              var badge = item.is_featured ? '<span class="featured-badge">Trending</span>' : '';
              menuHtml += '<div class="search-item" data-id="' + item.id + '">' + img + '<div class="search-item-info"><h6>' + item.name + badge + '</h6><p>' + (item.category || '') + '</p></div><span class="search-item-price">₹' + Math.round(item.price) + '</span></div>';
            });
          }
          
          if (hasResults) {
            $('#categoryResults').html(catHtml);
            $('#menuResults').html(menuHtml);
            $('#searchResults').show();
          } else {
            $('#noResults').show();
          }
        },
        error: function(xhr, status, err) {
          console.error('Search error:', err);
          $('#searchLoading').hide();
          $('#noResults').show();
        }
      });
    }
  });
  </script>
</body>
</html>
