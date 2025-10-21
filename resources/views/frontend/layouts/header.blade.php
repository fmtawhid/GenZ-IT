@php
    $nav_menu = Cache::rememberForever('nav_menu', function () {
        return menuGetBySlug('nav-menu');
    });
   

    $mobile_menu = menuGetBySlug('mobile-menu');

    $categories = \Modules\Course\app\Models\CourseCategory::with('translation')
        ->where('status', 1)
        ->whereNull('parent_id')
        ->get();
@endphp




<style>
    .sub-menu {
    position: absolute;
    left: 0;
    top: 100%;
    display: none;
    background-color: #fff; /* Change this if you need */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    z-index: 1000;
    padding: 10px 0;
    list-style: none;
    margin: 0;
    width: 100%;
    border: 1px solid gray;
    border-radius: 5px;
}

/* Show the submenu on hover */
.menu-item-has-children:hover .sub-menu {
    display: block;
}
</style>

<!-- header-area -->
<header>
    {{-- <div class="tg-header__top">
        <div class="container custom-container xl_container">
            <div class="row">
                <div class="col-lg-4">
                    <ul class="tg-header__top-info list-wrap">
                        <li><img src="{{ asset('frontend/img/icons/map_marker.svg') }}" alt="Icon">
                            <span>{{ Cache::get('setting')->site_address }}</span>
                        </li>
                    </ul>
                </div>
               <div class="col-lg-4">
                    <ul class="tg-header__top-info list-wrap">
                        
                        <li><img src="{{ asset('frontend/img/icons/envelope.svg') }}" alt="Icon"> <a
                                href="mailto:{{ Cache::get('setting')->site_email }}">{{ Cache::get('setting')->site_email }}</a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <div class="tg-header__top-right">
                        <ul class="tg-header__top-social list-wrap">
                            <li>{{ __('Follow Us On') }} :</li>
                            @foreach (getSocialLinks() as $socialLink)
                                <li class="header-social">
                                    <a href="{{ $socialLink->link }}" target="_blank">
                                        <img src="{{ asset($socialLink->icon) }}" alt="img">
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <div class="header_language_area d-flex flex-wrap d-none d-xl-flex">

                            <ul>
                                @if (count(allLanguages()?->where('status', 1)) > 1)
                                    <form action="{{ route('set-language') }}" id="setLanguageHeader">
                                        <select name="code" class="select_js">
                                            @forelse (allLanguages()?->where('status', 1) as $language)
                                                <option value="{{ $language->code }}"
                                                    {{ getSessionLanguage() == $language->code ? 'selected' : '' }}>
                                                    {{ $language->name }}
                                                </option>
                                            @empty
                                                <option value="en"
                                                    {{ getSessionLanguage() == 'en' ? 'selected' : '' }}>
                                                    {{ __('English') }}
                                                </option>
                                            @endforelse
                                        </select>
                                    </form>
                                @endif
                                @if (count(allCurrencies()?->where('status', 'active')) > 1)
                                    <form action="{{ route('set-currency') }}" class="set-currency-header"
                                        method="GET">
                                        <select name="currency" class="change-currency select_js">
                                            @forelse (allCurrencies()?->where('status', 'active') as $currency)
                                                <option value="{{ $currency->currency_code }}"
                                                    {{ getSessionCurrency() == $currency->currency_code ? 'selected' : '' }}>
                                                    {{ $currency->currency_name }}
                                                </option>
                                            @empty
                                                <option value="USD"
                                                    {{ getSessionCurrency() == 'USD' ? 'selected' : '' }}>
                                                    {{ __('USD') }}
                                                </option>
                                            @endforelse
                                        </select>
                                    </form>
                                @endif
                            </ul>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <div id="header-fixed-height"></div>
    <div id="sticky-header" class="tg-header__area">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12">
                    <div class="tgmenu__wrap">
                        <nav class="tgmenu__nav">
                            <div class="logo">
                                <a href="{{ route('home') }}"><img src="{{ asset(Cache::get('setting')->logo) }}" alt="Logo"></a>
                            </div>
                            <div class="tgmenu__navbar-wrap tgmenu__main-menu d-none d-xl-flex">
                                @if ($nav_menu)
                                    <ul class="navigation">
                                        @foreach ($nav_menu as $menu)
                                            @if ($menu['link'] == '/' && Cache::get('setting')->show_all_homepage == 1)
                                                <li class="menu-item-has-children">
                                                    <a href="{{ url('/') }}"
                                                        title="">{{ __('Home') }}</a>
                                                    <ul class="sub-menu">
                                                        <li class=""><a
                                                                href="{{ route('change-theme', 'theme-one') }}"
                                                                title="">{{ __('Home One') }}</a></li>
                                                        <li class=""><a
                                                                href="{{ route('change-theme', 'theme-two') }}"
                                                                title="">{{ __('Home Two') }}</a></li>
                                                    </ul><!-- /.sub-menu -->
                                                </li>
                                            @else
                                                <li class="{{ $menu['child'] ? 'menu-item-has-children' : '' }}">
                                                    <a href="{{ $menu['child'] ? 'javascript:;' : url($menu['link']) }}"
                                                        title="">{{ $menu['label'] }}</a>
                                                    @if ($menu['child'])
                                                        <ul class="sub-menu">
                                                            @foreach ($menu['child'] as $child)
                                                                <li class=""><a href="{{ url($child['link']) }}"
                                                                        title="">{{ $child['label'] }}</a></li>
                                                            @endforeach
                                                        </ul><!-- /.sub-menu -->
                                                    @endif
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                            <div class="tgmenu__search d-none d-md-block">
                                <form action="{{ route('courses') }}" >
                                    <div class="d-flex">
                                        <input placeholder="আপনার প্রয়োজনীয় কোর্স খুঁজুন..." name="search" class="rounded-pill px-4 border input-search" type="text">
                                        <button class="rounded-pill border px-4 d-flex justify-content-center align-items-center" style="background-color: #3FBA9C; color: white; margin-left: -40px;"><i class="fa-solid fa-search"></i></button>
                                    </div>
                                </form>
                            </div>
                            <div class="tgmenu__action">
                                <ul class="list-wrap">
                                    {{-- <li class="mini-cart-icon">
                                        <a href="{{ route('cart') }}" class="cart-count">
                                            <img src="{{ asset('frontend/img/icons/cart.svg') }}" class="injectable"
                                                alt="img">
                                            <span class="mini-cart-count">{{ Cart::content()->count() }}</span>
                                        </a>
                                    </li> --}}
                                    <li class="mini-cart-icon">
                                        <form action="{{ route('set-language') }}" id="setLanguageHeader">
                                            @if (allLanguages()?->where('status', 1)->isNotEmpty())
                                                @php
                                                    $currentLanguage = getSessionLanguage();
                                                @endphp
                                        
                                                @foreach (allLanguages()?->where('status', 1) as $language)
                                                    @if ($language->code == $currentLanguage)
                                                        <a class="border px-3 py-1 rounded" href="{{ route('set-language', ['lang' => $language->code]) }}">
                                                            <img src="{{ asset('frontend/img/lan.svg') }}" alt="">
                                                            <span style="text-transform: uppercase;">{{ $language->code }}</span>
                                                        </a>
                                                        @break <!-- Only show the first matching language -->
                                                    @endif
                                                @endforeach
                                            @else
                                            <a href="{{ route('set-language', ['lang' => 'en']) }}">
                                                <img src="{{ asset('frontend/img/lan.svg') }}" alt="">
                                                EN
                                            </a>
                                            @endif
                                        </form>
                                        
                                    </li>
                                    <li class="mini-cart-icon user_icon">
                                        <a href="javascript:;" class="cart-count">
                                            <img src="{{ asset('frontend/img/icons/menu_user.svg') }}" alt="img">
                                        </a>
                                        <ul class="menu_user_list">
                                            @guest
                                                <li><a href="{{ route('login') }}">{{ __('Sign in') }}</a></li>
                                                <li><a href="{{ route('register') }}">{{ __('Sign Up') }}</a></li>
                                            @else
                                                @if (Auth::guard('web')->user())
                                                    @if(instructorStatus() == 'approved')
                                                    <li><a  href="{{ route('instructor.dashboard') }}">{{ __('Instructor Dashboard') }}</a>
                                                    </li>
                                                    @endif
                                                    <li><a  href="{{ route('student.dashboard') }}">{{ __('Student Dashboard') }}</a>
                                                    </li>
                                                    <li><a href="{{ userAuth()->role == 'instructor' ? route('instructor.setting.index') : route('student.setting.index') }}">{{ __('Profile') }}</a>
                                                    </li>
                                                    <li><a href="{{ userAuth()->role == 'instructor' ? route('instructor.courses.index') : route('student.enrolled-courses') }}">{{ __('Courses') }}</a>
                                                    </li>
                                                    <li><a href=""  class="text-danger logout-btn">{{ __('Logout') }}</a>
                                                    </li>
                                                @endif
                                            @endguest
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                            <div class="mobile-nav-toggler"><i class="tg-flaticon-menu-1"></i></div>
                        </nav>
                    </div>


                    <div class="d-md-none">
                        @if ($mobile_menu)
                            <ul class="d-flex justify-content-between mt-3" style="position: relative;">
                                @foreach ($mobile_menu as $menu)
                                    <li class="{{ $menu['child'] ? 'menu-item-has-children' : '' }}" style="list-style: none;">
                                        <a href="{{ $menu['child'] ? 'javascript:;' : url($menu['link']) }}" class="text-dark d-flex align-items-center gap-2" title="">
                                            <span>{{ $menu['label'] }}</span>  
                                            <span>{!! $menu['child'] ? '<i class="fa-solid fa-angle-down mt-1"></i>' : '' !!}</span>
                                        </a>
                                        @if ($menu['child'])
                                            <ul class="sub-menu px-3 pt-2">
                                                @foreach ($menu['child'] as $child)
                                                    <li><a href="{{ url($child['link']) }}" title=""><p>{{ $child['label'] }}</p></a></li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    

                    <!-- Mobile Menu  -->
                    <div class="tgmobile__menu">
                        <nav class="tgmobile__menu-box">
                            <div class="close-btn"><i class="tg-flaticon-close-1"></i></div>
                            <div class="nav-logo">
                                <a href="{{ route('home') }}"><img src="{{ asset(Cache::get('setting')->logo) }}" alt="Logo"></a>
                            </div>

                            <div class="header_language_area d-flex flex-wrap">
                                <ul>
                                    @if (count(allLanguages()?->where('status', 1)) > 1)
                                        <form action="{{ route('set-language') }}"
                                            class="change-language-header-mobile" method="GET">
                                            <select name="code" class="select_js set-language-header-mobile">
                                                @forelse (allLanguages()?->where('status', 1) as $language)
                                                    <option value="{{ $language->code }}"
                                                        {{ getSessionLanguage() == $language->code ? 'selected' : '' }}>
                                                        {{ $language->name }}
                                                    </option>
                                                @empty
                                                    <option value="en"
                                                        {{ getSessionLanguage() == 'en' ? 'selected' : '' }}>
                                                        {{ __('English') }}
                                                    </option>
                                                @endforelse
                                            </select>
                                        </form>
                                    @endif
                                    @if (count(allCurrencies()?->where('status', 'active')) > 1)
                                        <form action="{{ route('set-currency') }}"
                                            class="change-currency-header-mobile" method="GET">
                                            <select name="currency" class="set-currency-header-mobile select_js">
                                                @forelse (allCurrencies()?->where('status', 'active') as $currency)
                                                    <option value="{{ $currency->currency_code }}"
                                                        {{ getSessionCurrency() == $currency->currency_code ? 'selected' : '' }}>
                                                        {{ $currency->currency_name }}
                                                    </option>
                                                @empty
                                                    <option value="USD"
                                                        {{ getSessionCurrency() == 'USD' ? 'selected' : '' }}>
                                                        {{ __('USD') }}
                                                    </option>
                                                @endforelse
                                            </select>
                                        </form>
                                    @endif
                                </ul>
                            </div>
                            @guest
                                <ul class="mobile_menu_login d-flex flex-wrap">
                                    <li><a href="{{ route('login') }}">{{ __('login') }}</a></li>
                                    <li><a href="{{ route('register') }}">{{ __('register') }}</a></li>
                                </ul>
                            @endguest
                            @auth
                                @if (Auth::guard('web')->user()->role == 'instructor')
                                    <ul class="mobile_menu_login d-flex flex-wrap">
                                        <li><a href="{{ route('instructor.dashboard') }}">{{ __('Dashboard') }}</a></li>
                                        <li><a href="{{ route('instructor.courses.index') }}">{{ __('Courses') }}</a></li>
                                    </ul>
                                @else
                                    <ul class="mobile_menu_login d-flex flex-wrap">
                                        <li><a href="{{ route('student.dashboard') }}">{{ __('Dashboard') }}</a></li>
                                        <li><a href="{{ route('student.enrolled-courses') }}">{{ __('Courses') }}</a></li>
                                    </ul>
                                @endif
                            @endauth

                            <div class="tgmobile__search">
                                <form action="{{ route('courses') }}">
                                    <select class="form-select w_150px" aria-label="Default select example"
                                        name="main_category">
                                        <option selected disabled>{{ __('Categories') }}</option>
                                        @foreach ($categories as $category)
                                            <option @selected(request('main_category') == $category->slug) value="{{ $category->slug }}">
                                                {{ $category->translation->name }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" placeholder="{{ __('Search here') }}..." name="search">
                                    <button><i class="fas fa-search"></i></button>
                                </form>
                            </div>
                            <div class="tgmobile__menu-outer">
                                <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
                            </div>
                            <div class="social-links">
                                @if (count(getSocialLinks()) > 0)
                                    <ul class="list-wrap">
                                        @foreach (getSocialLinks() as $socialLink)
                                            <li>
                                                <a href="{{ $socialLink->link }}" target="_blank">
                                                    <img src="{{ asset($socialLink->icon) }}" alt="img">
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </nav>
                    </div>
                    <div class="tgmobile__menu-backdrop"></div>
                    <!-- End Mobile Menu -->

                    {{-- start admin logout form --}}
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                    {{-- end admin logout form --}}
                </div>
            </div>
        </div>
    </div>
</header>
<!-- header-area-end -->
