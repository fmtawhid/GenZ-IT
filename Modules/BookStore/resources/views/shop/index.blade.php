@extends('frontend.layouts.master')

@section('meta_title', 'Book Store Educatum school')
@section('meta_description', $seo_setting['home_page']['seo_description'])
@section('meta_keywords', '')


<style>
    .product-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        /* 4 items per row */
        gap: 16px;
    }


    .product-card {
        border: 1px solid rgb(223, 220, 220);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border-radius: 5px;
        padding: 1rem;
    }

    .product-card img {
        margin: 0 auto !important;
        width: auto;
    }

    .product-card a {
        padding: 5px 10px;
        background-color: #3fba9c;
        color: #fff !important;
        border-radius: 2px;
    }

    /* For medium screens (2 items per row) */
    @media (max-width: 992px) {
        .product-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    /* For small screens (1 item per row) */
    @media (max-width: 576px) {
        .product-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

@section('contents')
    {{-- banner  --}}
    <div>
        <section style="position: relative;" class="w-100" id="small-banner">
            <a href="{{ $banner->banner_link }}">
                <img class="w-100" src="{{ asset($banner->banner_background) }}" alt="">
            </a>
            <button onclick="hideSmallBanner()"
                style="position: absolute; top: .3rem; right: .3rem; border: none; background: transparent; color: #fff;"><i
                    class="fa-solid fa-x"></i></button>
        </section>


        <div class="container shadow py-3 pb-5 mt-4">
            <h3 class="text-center my-5">Book Store</h3>
            @foreach ($categories as $category)
                   @if (count($category->products) > 0)
                   <h6 class="text-center my-5">{{ $category->category_name }}</h6>
                   <div class="product-grid">
                       @foreach ($category->products as $item)
                           <div class="product-card">
                               <img src="{{ $item->image }}" alt="">
                               <h5 class="mt-3">{{ $item->price }} ৳ </h5>
                               <p class="w-100">{{ $item->title }}</p>
                               <a href="/book-store/product-details/{{$item->id}}">View Details</a>
                           </div>
                       @endforeach
                   </div>
                   @endif
            @endforeach
        </div>

    </div>






    <script>
        const hideSmallBanner = () => {
            document.getElementById('small-banner').style.display = "none";
        }
    </script>

@endsection
