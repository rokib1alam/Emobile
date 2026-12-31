@extends('layouts.admin')
@section('title','Product')
@section('admin_content')
<div class="pc-container">
    <div class="pc-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center justify-content-between">
                    <div class="col-sm-auto">
                        <div class="page-header-title">
                            <h5 class="mb-0">New Product</h5>
                        </div>
                    </div>
                    <div class="col-sm-auto">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a
                                    href="{{ route('admin.dashboard') }}"><i
                                        class="ph-duotone ph-house"></i></a></li>
                            <li class="breadcrumb-item"><a href="javascript: void(0)">Home</a></li>
                            <li class="breadcrumb-item" aria-current="page">Add Product</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div><!-- [ breadcrumb ] end -->
        <!-- [ form-element ] start -->
        <form  action="{{ route('product.store') }}" method="post" id="add-form" enctype="multipart/form-data">
            @csrf
            <!-- [ Main Content ] start -->
            <div class="row">
                <div class="col-sm-8">
                    <div class="card">
                        <div class="card-header bg-primary">
                            <h5 class="text-light">All New Product</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Product Name <sup class="text-size-20 top-1">*</sup></label>
                                        <div class="input-group">
                                            <input id="product_name" type="text" name="product_name" value="{{old('product_name')}}" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Category/Subcategory <sup class="text-size-20 top-1">*</sup></label>
                                        <div class="input-group">
                                            <select class="form-control" name="subcategory_id" id="subcategory_id" required>
                                                <option disabled="" selected="">==choose category==</option>
                                                @foreach ($categories as $category)
                                                  <option value="{{$category->id}}" style="color: blue" disabled="">{{$category->category_name}}</option>
                                                  @foreach ($subcategories as $subcategory)
                                                    @if ($subcategory->category_id == $category->id)
                                                        <option value="{{$subcategory->id}}">---- {{$subcategory->subcategory_name}}</option>
                                                    @endif
                                                  @endforeach
                                                @endforeach
                                              </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Brand <sup class="text-size-20 top-1">*</sup></label>
                                        <div class="input-group">
                                            <select name="brand_id" class="form-control">
                                                @foreach ($brands as $brand)
                                                    <option value="{{$brand->id}}">{{$brand->brand_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Pickup Point</label>
                                        <div class="input-group">
                                            <select name="pickup_point_id" class="form-control">
                                                @foreach ($pickuppoints as $pickuppoint)
                                                    <option value="{{$pickuppoint->id}}">{{$pickuppoint->pickup_point_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Selling Price <sup class="text-size-20 top-1">*</sup></label>
                                        <div class="input-group">
                                            <input id="selling_price" type="text" name="selling_price" value="{{old('selling_price')}}" class="form-control" required placeholder="Selling Price">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Discount Price</label>
                                        <div class="input-group">
                                            <input id="discount_price" type="text" name="discount_price" value="{{old('discount_price')}}" class="form-control" placeholder="Discount Price">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Stock</label>
                                        <div class="input-group">
                                            <input id="stock_quantity" type="text" name="stock_quantity" {{old('stock_quantity')}} class="form-control" >
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <label class="form-label">Color ও ছবি <sup class="text-size-20 top-1">*</sup></label>
                                            <button type="button" id="addColor" class="btn btn-primary btn-sm">+ Add Color</button>
                                        </div>
                                        <small class="text-muted d-block mb-2">প্রতিটা color-এর জন্য আলাদা thumbnail ও gallery ছবি দিন। Frontend-এ ওই color select করলে সেই ছবিই দেখাবে।</small>
                                        <div id="colorContainer">
                                            <div class="color-box border rounded p-3 mb-3" data-index="0">
                                                <div class="mb-3">
                                                    <div class="d-flex justify-content-between">
                                                        <label class="form-label">Color</label>
                                                        <button type="button" class="btn btn-danger btn-sm remove-color"><i class="fa fa-trash"></i></button>
                                                    </div>
                                                    <input type="text" name="colors[0][color]" class="form-control" placeholder="Color name / code (e.g. Black or #000000)" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">এই color-এর Thumbnail ছবি</label>
                                                    <input type="file" name="colors[0][thumbnail]" accept="image/*" class="form-control color-thumbnail">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">এই color-এর Gallery ছবি</label>
                                                    <div class="color-images">
                                                        <div class="input-group mb-2">
                                                            <input type="file" name="colors[0][images][]" accept="image/*" class="form-control">
                                                            <button type="button" class="btn btn-secondary add-image">Add</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Page Details</label>
                                        <textarea class="form-control textarea" name="description" id="summernote" rows="4" >{{old('description')}}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Video Embed Code</label>
                                        <input class="form-control" name="video" value="{{old('video')}}" placeholder="Only code after embed word"></input>
                                        <small class="text-danger">Only code after embed word</small>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div><!-- HTML Input Types -->
                </div>
                <div class="col-sm-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card p-4">
                                <h6>Featured Product</h6>
                                <input type="checkbox" name="featured" id="featured" value="1" data-toggle="switchbutton" checked data-onstyle="primary">
                            </div>
                            <div class="card p-4">
                                <h6>Today Deal</h6>
                                <input type="checkbox" name="today_deal" id="today_deal" value="1" data-toggle="switchbutton" checked data-onstyle="primary">
                            </div>
                            <div class="card p-4">
                                <h6>Slider Product</h6>
                                <input type="checkbox" name="product_slider" id="product_slider" value="1" data-toggle="switchbutton" data-onstyle="primary">
                            </div>
                            <div class="card p-4">
                                <h6>Trendy Product</h6>
                                <input type="checkbox" name="trendy_product" id="trendy_product" value="1" data-toggle="switchbutton" data-onstyle="primary">
                            </div>
                            <div class="card p-4">
                                <h6>Status</h6>
                                <input type="checkbox" name="status" id="status" value="1" data-toggle="switchbutton" checked data-onstyle="primary">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        Submit
                    </button>
                </div>
            </div>
            <!-- [ Main Content ] end -->
        </form><!-- [ form-element ] end -->

    </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>




<script>
    $(document).ready(function() {
        var colorIndex = $('#colorContainer .color-box').length;

        $('#addColor').click(function() {
            var index = colorIndex++;
            var html = `
            <div class="color-box border rounded p-3 mb-3" data-index="${index}">
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label class="form-label">Color</label>
                        <button type="button" class="btn btn-danger btn-sm remove-color"><i class="fa fa-trash"></i></button>
                    </div>
                    <input type="text" name="colors[${index}][color]" class="form-control" placeholder="Color name / code (e.g. Black or #000000)" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">এই color-এর Thumbnail ছবি</label>
                    <input type="file" name="colors[${index}][thumbnail]" accept="image/*" class="form-control color-thumbnail">
                </div>
                <div class="mb-3">
                    <label class="form-label">এই color-এর Gallery ছবি</label>
                    <div class="color-images">
                        <div class="input-group mb-2">
                            <input type="file" name="colors[${index}][images][]" accept="image/*" class="form-control">
                            <button type="button" class="btn btn-secondary add-image">Add</button>
                        </div>
                    </div>
                </div>
            </div>`;
            $('#colorContainer').append(html);
        });

        $(document).on('click', '.remove-color', function() {
            if ($('#colorContainer .color-box').length > 1) {
                $(this).closest('.color-box').remove();
            } else {
                alert('কমপক্ষে একটা color থাকতে হবে।');
            }
        });

        $(document).on('click', '.add-image', function() {
            var box = $(this).closest('.color-box');
            var index = box.data('index');
            box.find('.color-images').append(`
                <div class="input-group mb-2">
                    <input type="file" name="colors[${index}][images][]" accept="image/*" class="form-control">
                    <button type="button" class="btn btn-danger remove-image">Remove</button>
                </div>`);
        });

        $(document).on('click', '.remove-image', function() {
            $(this).closest('.input-group').remove();
        });
    });
</script>

@endsection
