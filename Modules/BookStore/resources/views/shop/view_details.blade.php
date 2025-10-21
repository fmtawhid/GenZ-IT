@extends('frontend.layouts.master')

@section('meta_title', 'Book Store Educatum school')
@section('meta_description', 'Meta Description')
@section('meta_keywords', '')

<style>
    .image-card {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .buy-now-button {
        padding: 5px 10px;
        background-color: #3fba9c;
        color: #fff !important;
        border-radius: 2px;
        border: none;
    }
</style>

@section('contents')
    <div>
        <div class="container py-5 d-md-flex gap-5 justify-content-center">
            <div class="image-card">
                <img src="{{ asset($product->image) }}" alt="">
                <a href="javascript:;"  data-bs-toggle="modal" data-bs-target="#readContentModal">একটু পড়ে দেখুন</a>
            </div>
            <div class="w-50">
                <h4>{{ $product->title }}</h4>
                <p>{{ $product->description }}</p>
                <div>
                    <p class="d-flex align-items-center gap-3"><i class="fa-solid fa-pencil p-2 border rounded"></i>{{ $product->author }}</p>

                    @if ($product->ispdf)
                        <p class="text-danger">নোট: বইটি শুধুমাত্র পিডিএফ হিসাবে ডাউনলোড করা যাবে। এর কোনো হার্ড কপি সরবরাহ করা হবে না।</p>
                    @endif
                    <a href="/checkout/book-store/{{$product->id}}" class="buy-now-button">বইটি কিনুন</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="readContentModal" tabindex="-1" aria-labelledby="readContentLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="readContentLabel">Reading Content</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Show product read content here -->
                    <p>{{ $product->read_content }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="border-0 bg-secondary text-white rounded-sm"  data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection
