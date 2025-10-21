<?php

namespace Modules\BookStore\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Http;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Modules\BookStore\app\Models\MyOrder;
use Modules\BookStore\app\Models\StoreCategory;
use Modules\BookStore\app\Models\StoreProduct;
use Modules\Frontend\app\Models\SubBanner;
use Modules\Order\app\Models\Order;


class BookStoreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = StoreCategory::all();
        return view('bookstore::index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bookstore::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|max:255',
            'category_slug' => 'required|max:255',
        ]);


        $storecategory = new StoreCategory();
        $storecategory->category_name = $request->input('category_name');
        $storecategory->category_slug = $request->input('category_slug');
        $storecategory->category_order = $request->input('category_order');
        $storecategory->save();
        return redirect()->back()->with('success', 'category add successfull');
    }

    /**
     * Show the specified resource.
     */


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $categories = StoreCategory::find($id);
        return view('bookstore::edit', compact('categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required|max:255',
            'category_slug' => 'required|max:255',
        ]);


        $storecategory = StoreCategory::find($id);
        $storecategory->category_name = $request->input('category_name');
        $storecategory->category_slug = $request->input('category_slug');
        $storecategory->category_order = $request->input('category_order');
        $storecategory->save();
        return redirect("/admin/store-category")->with('success', 'Category add successfull');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $category = StoreCategory::findOrFail($id);
        $category->delete();

        return response()->json(['success' => 'Category deleted successfully.']);
    }



    public function add()
    {
        $categories = StoreCategory::all();
        return view('bookstore::add', compact('categories'));
    }



    public function add_store(Request $request)
    {
        // Validate the incoming request
        $validate = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'price' => 'required|numeric',
            'category' => 'required|max:255',
            'description' => 'required',
            'read_content' => 'required',
            'image' => 'required',
        ]);





        // Create a new StoreProduct model instance
        $store = new StoreProduct();
        $store->title = $request->input('title');
        $store->author = $request->input('author');
        $store->price = $request->input('price');
        $store->category = $request->input('category');
        $store->description = $request->input('description');
        $store->read_content = $request->input('read_content');
        $store->ispdf = $request->input('ispdf');

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/store_products'), $imageName);
            $store->image = 'images/store_products/' . $imageName;
        }


        if ($request->hasFile('pdf')) {
            $pdf = $request->file(('pdf'));
            $pdfname = Str::random(25) . '.' . $pdf->getClientOriginalExtension();
            $pdf->move(public_path('pdf/store_products'), $pdfname);
            $store->pdf = 'pdf/store_products/' . $pdfname;
        }

        $store->save();
        return redirect()->back()->with('success', 'Store product added successfully!');
    }
    public function product_update($id, Request $request)
    {
        // Validate the incoming request
        $validate = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'price' => 'required|numeric',
            'category' => 'required|max:255',
            'description' => 'required',
            'read_content' => 'required',
        ]);





        // Create a new StoreProduct model instance
        $store = StoreProduct::find($id);
        $store->title = $request->input('title');
        $store->author = $request->input('author');
        $store->price = $request->input('price');
        $store->category = $request->input('category');
        $store->description = $request->input('description');
        $store->read_content = $request->input('read_content');
        $store->ispdf = $request->input('ispdf');

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/store_products'), $imageName);
            $store->image = 'images/store_products/' . $imageName;
        }


        if ($request->hasFile('pdf')) {
            $pdf = $request->file(('pdf'));
            $pdfname = Str::random(25) . '.' . $pdf->getClientOriginalExtension();
            $pdf->move(public_path('pdf/store_products'), $pdfname);
            $store->pdf = 'pdf/store_products/' . $pdfname;
        }

        $store->save();
        return redirect()->back()->with('success', 'Store product added successfully!');
    }





    public function show_product()
    {
        $products = StoreProduct::all();
        return view('bookstore::showproduct', compact('products'));
    }



    public function delete($id)
    {
        try {
            $product = StoreProduct::findOrFail($id);

            // Optional: Delete the image and PDF files if they exist
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }
            if ($product->pdf && file_exists(public_path($product->pdf))) {
                unlink(public_path($product->pdf));
            }

            // Delete the product
            $product->delete();

            // Return success response
            return response()->json(['success' => 'Product deleted successfully.']);

        } catch (\Exception $e) {
            // Return error response if something goes wrong
            return response()->json(['error' => 'Something went wrong!'], 500);
        }
    }


    public function order_list(){
        $order = MyOrder::latest()->get();
        return view('bookstore::shop.order', compact('order'));
    }




    public function edit_product($id)
    {
        $book = StoreProduct::find($id);
        $categories = StoreCategory::all();
        return view('bookstore::edit_product', compact('categories', 'book'));
    }
    public function order_list_view($id)
    {
        $order = MyOrder::find($id);
        return view('bookstore::shop.order_view', compact('order'));
    }



    public function updateOrderStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|string',
        ]);

        $order = MyOrder::find($id);

        if ($order) {
            $order->status = $request->status;
            $order->save();
            return response()->json([
                'message' => 'Order status updated successfully!',
                'order' => $order,
            ]);
        } else {
            return response()->json([
                'message' => 'Order not found!',
            ], 404);
        }
    }


    public function shop()
    {
        $categories = StoreCategory::with('products')->get();
        $banner = SubBanner::find(1);
        return view('bookstore::shop.index', compact('categories', 'banner'));
    }



    public function product_details($id)
    {
        $product = StoreProduct::find($id);
        return view('bookstore::shop.view_details', compact('product'));
    }



    public function checkout($id)
    {
        $product = StoreProduct::find($id);
        return view('bookstore::shop.checkout', compact('product'));
    }
    public function confirm_order($id, Request $request)
    {
        $product = StoreProduct::find($id);
        $post_data = [
            'store_id' => env('SSLCOMMERZ_STORE_ID'),
            'store_passwd' => env('SSLCOMMERZ_STORE_PASSWORD'),
            'total_amount' => $request->input('total_amount'),
            'currency' => 'BDT',
            'tran_id' => uniqid(),
            'success_url' => route('payment-success'),
            'fail_url' => route('payment-addon-faild'),
            'cancel_url' => route('payment-success'),
            'cus_name' => auth()->user()->name,
            'cus_email' => auth()->user()->email,
            'cus_add1' => $request->input('address'),
            'cus_phone' => $request->input('mobile'),
            'cus_city' => $request->input('city'),
            'cus_country' => 'Bangladesh',
            'product_id' => $id,
        ];

        session(['order_data' => $post_data]);


        // Make API request to SSLCOMMERZ
        $response = Http::asForm()->post(env('SSLCOMMERZ_API_DOMAIN') . '/gwprocess/v4/api.php', $post_data);

        $responseData = $response->json();

        if (isset($responseData['GatewayPageURL']) && $responseData['GatewayPageURL'] != "") {
            return redirect()->away($responseData['GatewayPageURL']);
        } else {
            return back()->with('error', 'Payment initialization failed');
        }
    }



    public function success()
    {
        $orderData = session('order_data');

        $product = StoreProduct::find($orderData['product_id']);

        if ($orderData) {
            $order = new MyOrder();
            $order->store_id = $orderData['store_id'];
            $order->product_id = $product->id;
            $order->product_title = $product->title;
            $order->total_amount = $orderData['total_amount'];
            $order->currency = $orderData['currency'];
            $order->tran_id = $orderData['tran_id'];
            $order->cus_name = $orderData['cus_name'];
            $order->cus_email = $orderData['cus_email'];
            $order->cus_add1 = $orderData['cus_add1'];
            $order->cus_phone = $orderData['cus_phone'];
            $order->cus_city = $orderData['cus_city'];
            $order->cus_country = $orderData['cus_country'];
            if ($product->pdf) {
                $order->status = 'Success';
            }else{
                $order->status = 'Pending';
            }
            $order->save();
            session()->forget('order_data');
            return view('frontend.pages.order-success');
        }

        return redirect()->route('home')->with('error', 'Order data not found.');
    }



}
