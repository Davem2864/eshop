@extends('frontend.layouts.master')

@section('meta')
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name='copyright' content=''>
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="keywords" content="online shop, purchase, cart, ecommerce site, best online shopping">
	<meta name="description" content="{{$product_detail->summary}}">
	<meta property="og:url" content="{{route('product-detail',$product_detail->slug)}}">
	<meta property="og:type" content="article">
	<meta property="og:title" content="{{$product_detail->title}}">
	<meta property="og:image" content="{{$product_detail->photo}}">
	<meta property="og:description" content="{{$product_detail->description}}">
@endsection
@section('title','E-SHOP || PRODUCT DETAIL')
@section('main-content')

		<!-- Breadcrumbs -->
		<div class="breadcrumbs">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="bread-inner">
							<ul class="bread-list">
								<li><a href="{{route('home')}}">Home<i class="ti-arrow-right"></i></a></li>
								<li class="active"><a href="">Shop Details</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- End Breadcrumbs -->

		<!-- Shop Single -->

            <section class="shop single section">
                <div class="container">
                    <div class="row align-items-center">

                        <div class="col-lg-6 col-12">
                            <div class="product-gallery shadow-sm p-3 bg-white rounded">
                                @php
                                    $photo = $product_detail->photo ?? 'profiles/profile.png';
                                    $photo = explode(',', $photo)[0];
                                @endphp
                                <img src="{{ asset('storage/'.$photo) }}" class="img-fluid rounded">
                            </div>
                        </div>

                         <div class="col-lg-6 col-12">
                            <div class="product-des">
                                <h3 class="mb-2 fw-bold">{{ $product_detail->title }}</h3>

                                <!-- Rating -->
                                <div class="mb-2">
                                    <i class="fa fa-star text-warning"></i>
                                    <i class="fa fa-star text-warning"></i>
                                    <i class="fa fa-star text-warning"></i>
                                    <i class="fa fa-star text-warning"></i>
                                    <i class="fa fa-star text-warning"></i>
                                    <span class="text-muted small ms-2">(Customer Rating)</span>
                                </div>

                                <!-- Stock availability -->
                                <p class="mb-2">
                                    @if($product_detail->stock > 0)
                                        <span class="badge bg-success">In Stock</span>
                                    @else
                                        <span class="badge bg-danger">Out of Stock</span>
                                    @endif
                                </p>

                                <p class="price fs-3 mb-3">
                                    @php
                                        $after_discount = ($product_detail->price-(($product_detail->price*$product_detail->discount)/100));
                                    @endphp
                                    <span class="text-danger fw-bold me-2">${{ number_format($after_discount,2) }}</span>
                                    <s class="text-muted">${{ number_format($product_detail->price,2) }}</s>
                                </p>

                                <p class="description text-muted mb-4">{!! $product_detail->summary !!}</p>

                                <form action="{{ route('single-add-to-cart') }}" method="POST" class="mt-3">
                                    @csrf
                                    <input type="hidden" name="slug" value="{{ $product_detail->slug }}">
                                    <div class="d-flex gap-3 align-items-center">
                                        <input type="number" name="quant[1]" value="1" min="1" class="form-control w-25">
                                        <button class="btn btn-primary px-4">Add to cart</button>
                                    </div>
                                </form>
                            </div>
                            </div>

                    </div>

                    <!-- REVIEWS -->
                    <div class="row mt-5">
                        <div class="col-12">

                            <div class="bg-light p-4 rounded shadow-sm mb-4">
                                @auth
                                <form method="POST" action="{{ route('review.store',$product_detail->slug) }}">
                                    @csrf

                                    <h4 class="mb-3">Leave a Review</h4>

                                    <div class="rating_box mb-3">
                                        <div class="star-rating">
                                            <div class="star-rating__wrap">
                                                @for($i=5;$i>=1;$i--)
                                                    <input class="star-rating__input" id="star-rating-{{ $i }}" type="radio" name="rate" value="{{ $i }}" required>
                                                    <label class="star-rating__ico fa fa-star-o" for="star-rating-{{ $i }}"></label>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>

                                    <textarea name="review" class="form-control" rows="4" placeholder="Write your review..." required></textarea>

                                    <button class="btn btn-primary mt-3">Submit Review</button>
                                </form>
                                @else
                                    <p>Please <a href="{{ route('login.form') }}">Login</a> to review</p>
                                @endauth
                            </div>

                            <h4 class="mb-4">Customer Reviews</h4>

                            @foreach($product_detail->getReview as $data)
                                <div class="single-rating d-flex mb-4 border-bottom pb-3">
                                    @php
                                        $photo = $data->user_info->photo ?? 'profiles/profile.png';
                                    @endphp
                                    <img
                                        src="{{ asset('storage/'.$photo) }}"
                                        alt="photo"
                                        style="
                                            width:55px;
                                            height:55px;
                                            border-radius:50%;
                                            object-fit:cover;
                                            border:2px solid #f1f1f1;
                                            display:block;
                                        "
                                    >
                                    <div>
                                        <strong>{{ $data->user_info->name }}</strong>

                                        <div class="ratings mb-1">
                                            @for($i=1;$i<=5;$i++)
                                                @if($data->rate >= $i)
                                                    <i class="fa fa-star text-warning"></i>
                                                @else
                                                    <i class="fa fa-star-o text-warning"></i>
                                                @endif
                                            @endfor
                                        </div>

                                        <p class="mb-0 text-muted">{{ $data->review }}</p>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>

                </div>
            </section>

		<!--/ End Shop Single -->
        <!-- RELATED PRODUCTS IMPROVED -->
        <div class="product-area related-product section mt-5">
            <div class="container">
                <div class="section-title text-center mb-4">
                    <h2 class="fw-bold">Related Products</h2>
                    <p class="text-muted">You may also like these products</p>
                </div>

                <div class="owl-carousel popular-slider">
                    @foreach($product_detail->rel_prods as $data)
                        @if($data->id !== $product_detail->id)
                        @php
                            $photo = $data->photo ?? 'profiles/profile.png';
                            $photo = explode(',', $photo)[0];
                            $after_discount = ($data->price-(($data->discount*$data->price)/100));
                        @endphp

                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden text-center">
                            <a href="{{route('product-detail',$data->slug)}}">
                                <img src="{{asset('storage/'.$photo)}}" class="card-img-top" style="height:240px;object-fit:cover;">
                            </a>

                            <div class="card-body">
                                <h6 class="fw-bold mb-2">{{$data->title}}</h6>

                                <div class="mb-2">
                                    <span class="text-muted text-decoration-line-through me-2">${{number_format($data->price,2)}}</span>
                                    <span class="text-danger fw-bold">${{number_format($after_discount,2)}}</span>
                                </div>

                                <a href="#" class="btn btn-primary btn-sm rounded-pill px-4">Add to cart</a>
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <!-- QUICK VIEW MODAL IMPROVED -->
        <div class="modal fade" id="modelExample" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4 shadow-lg">
                    <div class="modal-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <img src="{{ asset('storage/'.$photo) }}" class="img-fluid rounded">
                            </div>
                            <div class="col-md-6">
                                <h4 class="fw-bold mb-3">Quick Product View</h4>
                                <p class="text-muted">Preview the product details instantly before adding to cart.</p>
                                <button class="btn btn-primary rounded-pill px-4">Add to cart</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


@endsection
@push('styles')
	<style>
		/* Rating */
		.rating_box {
		display: inline-flex;
		}

		.star-rating {
		font-size: 0;
		padding-left: 10px;
		padding-right: 10px;
		}

		.star-rating__wrap {
		display: inline-block;
		font-size: 1rem;
		}

		.star-rating__wrap:after {
		content: "";
		display: table;
		clear: both;
		}

		.star-rating__ico {
		float: right;
		padding-left: 2px;
		cursor: pointer;
		color: #F7941D;
		font-size: 16px;
		margin-top: 5px;
		}

		.star-rating__ico:last-child {
		padding-left: 0;
		}

		.star-rating__input {
		display: none;
		}

		.star-rating__ico:hover:before,
		.star-rating__ico:hover ~ .star-rating__ico:before,
		.star-rating__input:checked ~ .star-rating__ico:before {
		content: "\F005";
		}

	</style>
@endpush
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

    {{-- <script>
        $('.cart').click(function(){
            var quantity=$('#quantity').val();
            var pro_id=$(this).data('id');
            // alert(quantity);
            $.ajax({
                url:"{{route('add-to-cart')}}",
                type:"POST",
                data:{
                    _token:"{{csrf_token()}}",
                    quantity:quantity,
                    pro_id:pro_id
                },
                success:function(response){
                    console.log(response);
					if(typeof(response)!='object'){
						response=$.parseJSON(response);
					}
					if(response.status){
						swal('success',response.msg,'success').then(function(){
							document.location.href=document.location.href;
						});
					}
					else{
                        swal('error',response.msg,'error').then(function(){
							document.location.href=document.location.href;
						});
                    }
                }
            })
        });
    </script> --}}

@endpush
