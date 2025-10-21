@if ($facebookGroup)
    <section class="section-py-120">
        <div class="container group-section p-5 d-md-flex justify-content-between align-items-center">
            <div>
                <h3 class="text-white">{{ $facebookGroup->title }}</h3>
                <p class="mt-4 text-white">{{ $facebookGroup->description }}</p>
                <a target="_blank" href="{{ $facebookGroup->link }}" class="btn-join">ফেসবুক গ্রুপ</a>
            </div>
            <div>
                <img src="{{ asset($facebookGroup->image) }}" alt="">
            </div>
        </div>
    </section>
@endif






<style>
    .group-section {
        background-color: #012027;
        border-radius: 10px;
    }




    .btn-join {
        background-color: rgb(255, 196, 0);
        color: black;
        font-weight: 600;
        padding: 7px 20px;
        border-radius: 5px;
    }


    .btn-join:hover {
        color: black;
    }
</style>
