<style>
    .search-input {
    position: relative;
}

.search-input .autocom-box {
    padding: 0;
    opacity: 0;
    pointer-events: none;
    max-height: 280px;
    overflow-y: auto;
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 0 0 4px 4px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    z-index: 1000;
}

.search-input.active .autocom-box {
    opacity: 1;
    pointer-events: auto;
}

.autocom-box li {
    list-style: none;
    padding: 8px 12px;
    cursor: pointer;
    transition: background-color 0.2s ease;
}

.autocom-box li:hover {
    background-color: #f0f0f0;
}

.autocom-box a {
    color: #333;
    text-decoration: none;
    display: block;
}

.autocom-box .text-muted {
    padding: 8px 12px;
}
</style>

<!-- Layout container -->
<div class="layout-page">
    <!-- Navbar -->
    <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
        id="layout-navbar" style="position: sticky; top: 0; transition: transform 0.3s ease-in-out; z-index: 1000;">
        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
            <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="bx bx-menu bx-sm"></i>
            </a>
        </div>

        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
            <!-- Search -->
            <div class="navbar-nav align-items-center search-input" style="display: flex; align-items: center;">
                <div class="nav-item align-items-center position-relative" style="position: relative; display: flex; align-items: center;">
                    <i class="bx bx-search fs-4 lh-0" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%);"></i>
                    <input type="text" id="search-input" class="form-control border-0 shadow-none " placeholder="Search... (Ctrl + /)" aria-label="Search..." style="width: 200px; padding-left: 30px;" />
                    <div id="search-results" class="mt-1 position-absolute bg-white border rounded shadow-sm autocom-box" style="width: 100%; top: 100%; left: 0; z-index: 1000; max-height: 280px; overflow-y: auto;">
                        <!-- Search results will be populated here -->
                    </div>
                </div>
            </div>
            
        <!-- /Search -->


            <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                    <a class="nav-link btn dropdown-toggle hide-arrow" href="#" data-bs-toggle="dropdown">
                        <div class="avatar avatar-online">
                            <img src="{{ asset('assets/img/avatars/male.svg ') }}" alt
                                class="w-px-40 h-auto rounded-circle" />
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="#">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar avatar-online">
                                            <img src="{{ asset('assets/img/avatars/male.svg') }}" alt
                                                class="w-px-40 h-auto rounded-circle" />
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="fw-semibold d-block">{{ session()->get('name') }}</span>
                                        <small
                                            class="text-muted">{{ session()->get('admin') == 1 ? 'Admin' : 'User' }}</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <div class="dropdown-divider"></div>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('profile') }}">
                                <i class="bx bx-cog me-2"></i>
                                <span class="align-middle">Settings</span>
                            </a>
                        </li>
                        <li>
                            <div class="dropdown-divider"></div>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('logout') }}">
                                <i class="bx bx-power-off me-2"></i>
                                <span class="align-middle">Log Out</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <!--/ User -->
            </ul>
        </div>
    </nav>
    <!-- / Navbar -->
    <script type="text/javascript">
       $(document).ready(function() {
    function debounce(func, wait) {
        let timeout;
        return function() {
            const context = this, args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(context, args), wait);
        };
    }

    function performSearch() {
        const query = $('#search-input').val();

        if (query.length > 2) {
            $.ajax({
                url: '{{ route('search') }}',
                type: 'GET',
                data: { query },
                success: function(data) {
                    $('#search-results').empty();
                    if (data.routes.length > 0) {
                        let resultsHTML = '<ul class="list-group autocom-box" style="margin: 0; padding: 0;">';
                        $.each(data.routes, function(index, route) {
                            if (route.includes('streaming') || route.includes('user') || route.includes('line1') || route.includes('line2') || route.includes('line3')) {
                                resultsHTML += '<li class="list-group-item" style="border: none; padding: 10px; border-bottom: 1px solid #ddd;"><a href="' + "/" + route + '">' + route + '</a></li>';
                            }
                        });
                        resultsHTML += '</ul>';
                        $('#search-results').html(resultsHTML).css('margin-bottom', '20px').show();
                        $('.search-input').addClass('active');
                    } else {
                        $('#search-results').html('<p class="text-muted" style="padding: 10px;">No results found</p>').css('margin-bottom', '20px').show();
                        $('.search-input').removeClass('active');
                    }
                },
                error: function(xhr) {
                    $('#search-results').html('<p>Error: ' + xhr.responseJSON.error + '</p>').show();
                    $('.search-input').removeClass('active');
                }
            });
        } else {
            $('#search-results').hide();
            $('.search-input').removeClass('active');
        }
    }

    const debouncedSearch = debounce(performSearch, 300);
    $('#search-input').on('input', debouncedSearch);

    // Hide search results when input loses focus
    $('#search-input').on('blur', function() {
        setTimeout(function() {
            $('#search-results').hide();
            $('.search-input').removeClass('active');
        }, 100); // Delay to allow click events to be captured
    });

    // Show search results when input gains focus
    $('#search-input').on('focus', function() {
        if ($('#search-input').val().length > 2) {
            $('#search-results').show();
            $('.search-input').addClass('active');
        }
    });

    $(document).on('keydown', function(e) {
        if (e.ctrlKey && (e.key === '/' || e.key === 'ù')) {
            e.preventDefault();
            $('#search-input').focus();
        }
    });

    // Add this new code for sticky navbar
    var lastScrollTop = 0;
    var navbar = $('.layout-navbar');
    var navbarHeight = navbar.outerHeight();

    $(window).scroll(function() {
        var scrollTop = $(this).scrollTop();
        
        if (scrollTop > lastScrollTop && scrollTop > navbarHeight) {
            // Scrolling down
            navbar.css({
                'transform': 'translateY(-100%)',
            
            });
        } else {
            // Scrolling up
            navbar.css({
                'transform': 'translateY(0)',
                
            });
        }
        
        lastScrollTop = scrollTop;
    });

    // Ensure navbar has margin-top and background when page loads
    if ($(window).scrollTop() === 0) {
        navbar.css({
        
        });
    }
});


    </script>