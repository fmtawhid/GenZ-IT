<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('meta_title', $setting->app_name)</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <script src="https://analytics.ahrefs.com/analytics.js" data-key="3TaLrRAaHg+vV+R7TGyVog" async></script>

    <!-- Custom Meta -->
    @stack('custom_meta')
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset($setting->favicon) }}">
    <!-- CSS here -->
    @include('frontend.layouts.styles')
    <!-- CustomCSS here -->
    @stack('styles')

    {{-- dynamic header scripts --}}
    @include('frontend.layouts.header-scripts')

    @php
        setEnrollmentIdsInSession();
        setInstructorCourseIdsInSession();
    @endphp
  
  
  <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '830339459007985');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=830339459007985&ev=PageView&noscript=1"
    /></noscript>


    <style>
        /* Hide the text on mobile devices (max-width: 768px) */
        @media (max-width: 768px) {
            .talk-button span {
                display: none;
            }
        }
    </style>

</head>

<body>
    @if ($setting->google_tagmanager_status == 'active')
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $setting->google_tagmanager_id }}"
                height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
    @endif

    @if ($setting->preloader_status == 1)
        <!--Preloader-->
        <div id="preloader">
            <div id="loader" class="loader">
                <div class="loader-container">
                    <div class="loader-icon"><img src="{{ asset($setting->preloader) }}" alt="Preloader">
                    </div>
                </div>
            </div>
        </div>
        <!--Preloader-end -->
    @endif

    <div class="talk-body">
        <div class="talk-content" style="display: none;"> <!-- Hidden by default -->
            <div class="text-end">
                <button class="close-btn" style="height: 40px; width: 40px; border-radius: 50%;  border: none;">
                    <i class="fa-solid fa-x"> </i>
                </button>
            </div>
            <img width="70px" class="mx-auto"
                src="https://cdn.10minuteschool.com/emoij/waving_hand_1718174045332.png?w=74&h=74" alt="">
            <p>{{$livechat->title}}</p>
            <div>
                <a class="live-chat" target="_blank" href="{{$livechat->live_chat}}"><i class="fa-solid fa-message px-2"></i>লাইভ চ্যাট করুন</a>
            </div>
            <div class="mt-4">
                <a class="live-chat" target="_blank" href="https://wa.me/{{$livechat->whatsapp}}"><i class="fa-brands fa-whatsapp px-2"></i>WhatsApp-এ মেসেজ করুন</a>
            </div>
            <div class="mt-4">
                <a class="live-chat" href="tel:{{$livechat->phone}}"><i class="fa-solid fa-phone px-2"></i>সরাসরি কথা বলুন</a>
            </div>
        </div>
        <div class="text-end mt-3">
            <button class="talk-button" style=" border: none;">
                <i class="fa-solid fa-phone-volume px-2"></i> <span>সরাসরি কথা বলুন</span>
            </button>
        </div>
    </div>


    <!-- Scroll-top -->
    {{-- <button class="scroll__top scroll-to-target" data-target="html">
        <i class="tg-flaticon-arrowhead-up"></i>
    </button> --}}
    <!-- Scroll-top-end-->

    <!-- header-area -->
    @include('frontend.layouts.header')
    <!-- header-area-end -->

    <!-- main-area -->
    <main class="main-area fix">
        @yield('contents')
    </main>
    <!-- main-area-end -->

    <!-- modal-area -->
    @include('frontend.partials.modal')
    @include('frontend.instructor-dashboard.course.partials.add-new-section-modal')
    <!-- modal-area -->

    <!-- footer-area -->
    @include('frontend.layouts.footer')
    <!-- footer-area-end -->


    <!-- JS here -->
    @include('frontend.layouts.scripts')

    <!-- Language Translation Variables -->
    @include('global.dynamic-js-variables')

    <!-- Page specific js -->
    @stack('scripts')


    <script>
        document.addEventListener('DOMContentLoaded', function() {
    const talkButton = document.querySelector('.talk-button');
    const talkContent = document.querySelector('.talk-content');
    const closeButton = document.querySelector('.close-btn');

    talkButton.addEventListener('click', function() {
        // Toggle the visibility of talk content
        if (talkContent.style.display === 'none') {
            talkContent.style.display = 'block';
            talkButton.innerHTML = '<i class="fa-solid fa-chevron-down"></i> <span>সরাসরি কথা বলুন</span>';
        } else {
            talkContent.style.display = 'none';
            talkButton.innerHTML = '<i class="fa-solid fa-phone-volume px-2"></i> <span>সরাসরি কথা বলুন</span>';
        }
    });

    closeButton.addEventListener('click', function() {
        // Hide the talk content and reset the button
        talkContent.style.display = 'none';
        talkButton.innerHTML = '<i class="fa-solid fa-phone-volume px-2"></i> <span>সরাসরি কথা বলুন</span>';
    });
});

    </script>
</body>

</html>
