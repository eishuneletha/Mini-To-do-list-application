@extends('master')
@section('contents')
    <div class="container my-5 p-5">
        <div class="row">
            <div class="col-6 offset-3  ">
                <a href="{{ route('post#detail', $post[0]['id']) }}"><button class="btn btn-dark text-white"><i
                            class="fa-solid fa-arrow-left"></i></button></a>

                <form action="{{ route('post#update') }}" method="POST" class="my-4" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" value="{{ $post[0]['id'] }}" name="id">
                    <div>
                        <label for="">Post Title</label>
                        <input type="text" name="title" class=" form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $post[0]['title']) }}">

                        @error('title')
                            <div id="validationServer03Feedback" class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="my-4">
                        <label for="">Post Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror"> {{ old('description', $post[0]['description']) }}</textarea>

                        @error('description')
                            <div id="validationServer03Feedback" class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="my-4">
                        <label for="">Post Image</label>
                        @if ($post['0']->image==null)
                        <img src="{{asset("Image_not_available.png")}}" class="img-thumbnail">
                        @else
                            <img src="{{asset('storage/'. $post['0']->image)}}" class="img-thumbnail">
                        @endif

                        <input class="form-control @error('postImage') is-invalid @enderror" type="file" id="formFile" name="postImage" value="{{ old('postAddress', $post[0]['image']) }}">

                        @error('postImage')
                            <div id="validationServer03Feedback" class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="my-4">
                        <label for="">Post Address</label>
                        <textarea name="postAddress" class="form-control @error('postAddress') is-invalid @enderror"> {{ old('postAddress', $post[0]['address']) }}</textarea>

                        @error('postAddress')
                            <div id="validationServer03Feedback" class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="my-4">
                        <label for="">Price</label>
                        <input type="number" name="postPrice" class=" form-control @error('postPrice') is-invalid @enderror"
                            value="{{ old('postPrice', $post[0]['price']) }}">

                        @error('postPrice')
                            <div id="validationServer03Feedback" class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="my-4">
                        <label for="">Rate</label>
                        <input type="number" min="0" max="5" name="postRate" class=" form-control @error('postRate') is-invalid @enderror"
                            value="{{ old('postRate', $post[0]['rate']) }}">

                        @error('postRate')
                            <div id="validationServer03Feedback" class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>



                    <div class="float-end my-3">
                        <input type="submit" value="Update" class="btn btn-dark text-white">
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection
