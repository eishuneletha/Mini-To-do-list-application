@extends('master')

@section('contents')
    <div class="container my-5">
        <div class="row">
            <div class="col-md-5">

                <div class="p-3">
                    @if (session('insertSuccess'))
                        <div class="successAlert">
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>{{ session('insertSuccess') }}</strong>
                                <button type="button" class="fs-7 btn-close" data-dismiss="alert" aria-label="Close">
                                </button>
                            </div>
                        </div>
                    @endif

                    @if (session('updateSuccess'))
                        <div class="successAlert">
                            <div class="alert alert-primary alert-dismissible fade show" role="alert">
                                <strong>{{ session('updateSuccess') }}</strong>
                                <button type="button" class="fs-7 btn-close" data-dismiss="alert" aria-label="Close">
                                </button>
                            </div>
                        </div>
                    @endif

                    {{-- @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif  //list nk htote pya tr --}}

                    <form action="{{ route('post#insert') }}" method="post" class="p-4 shadow rounded-3" enctype="multipart/form-data">
                        @csrf
                        <div class="text-group my-3">
                            <label for="">Post title</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title') }}">

                            @error('title')
                                <div id="validationServer03Feedback" class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="text-group my-3">
                            <label for="">Description</label>
                            <textarea class="form-control  @error('description') is-invalid @enderror" name="description">{{ old('description') }}</textarea>

                            @error('description')
                                <div id="validationServer03Feedback" class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="text-group my-3">
                            <label for="">Image</label>
                            <div class="mb-3">
                                <input class="form-control @error('postImage') is-invalid @enderror" type="file" id="formFile" name="postImage">
                                @error('postImage')
                                <div id="validationServer03Feedback" class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            </div>

                        </div>

                        <div class="text-group my-3">
                            <label for="">Address</label>
                            <textarea class="form-control @error('postAddress') is-invalid @enderror" name="postAddress" >{{ old('postAddress') }}</textarea>

                            @error('postAddress')
                                <div id="validationServer03Feedback" class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="text-group my-3">
                            <label for="">Price</label>
                            <input type="number"  name="postPrice" class="form-control @error('postPrice') is-invalid @enderror" value="{{ old('postPrice') }}">

                            @error('postPrice')
                                <div id="validationServer03Feedback" class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="text-group my-3">
                            <label for="">Rating</label>
                            <input type="number" min="0" max="5" name="postRate" class="form-control @error('postRate') is-invalid @enderror" value="{{ old('postRate') }}">

                            @error('postRate')
                                <div id="validationServer03Feedback" class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>



                        <input type="submit" value="Post" class="btn btn-dark text-white">
                    </form>
                </div>
            </div>
            <div class="col-md-7">
                <div class="listContainer p=3 my-3">
                    <div class="row">
                        <div class="col-4 "> <h4>Total posts: {{ $posts->total() }} </h4></div>
                        <div class="col-6 offset-2 ">
                            <form action="{{route('post#home')}}" method="get" >
                                <div class="d-flex">
                                    <input type="text" name="searchKey" class="form-control mx-1" placeholder="search something.." value="{{request('searchKey')}}">
                                    <button type="submit" class="btn btn-info"><i class="fa-solid fa-magnifying-glass"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>


                    {{-- @for ($i = 0; $i < count($posts); $i++)
                    <div class="post shadow rounded-3 my-4 p-4">
                        <h4>{{$posts[$i]['title']}}</h4>
                        <p>{{$posts[$i]['description']}}</p>
                    </div>
                @endfor --}}
                    @foreach ($posts as $item)
                        <div class="post shadow rounded-3 my-4 p-4">
                            <div class="d-flex justify-content-between">
                                <h4>{{ $item->title }}</h4>
                                {{-- <small>{{date('Y-m-d H:i:s', strtotime($item['created_at']))}}</small> //date function nk --}}
                                {{-- <small>{{ \Carbon\Carbon::parse($item['created_at'])->format('Y-m-d H:i:s') }}</small> --}}
                                <small>{{$item->updated_at->format('d/m/Y | n:i A')}}</small>

                                {{-- or ms-auto nk ll date ko end ko shway loh ya tl  --}}
                            </div>

                            {{-- <p>{{substr($item['description'],0,10,)}}</p>  php nk --}}
                            <p>{{ Str::words($item->description, 10, '...') }}</p>

                            <div class="d-flex justify-content-start mt-4">
                                <small class="px-2"><i class="fa-solid fa-money-bill text-success"></i> {{$item->price}} Kyats</small>
                                <small class="px-2"><i class="fa-solid fa-location-dot text-danger"></i> {{$item->address}}</small>
                                <small class="px-2"><i class="fa-solid fa-star text-warning"></i> {{$item->rate}}</small>
                            </div>
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('post#delete', $item['id']) }}"><button class="btn btn-danger text-white "><i class="fa-solid fa-trash"></i></button></a>
                                <a href="{{ route('post#detail', $item['id']) }}"><button class="btn btn-primary text-white mx-2"><i class="fa-solid fa-circle-info"></i></button></a>

                                {{-- <form action="{{route('post#delete',$item['id'])}}" method="POST">
                                @csrf
                                @method('delete')
                                <button class="btn btn-danger text-white "><i class="fa-solid fa-trash"></i></button>
                            </form>
                            <a href=""><button class="btn btn-primary text-white mx-2"><i class="fa-solid fa-circle-info"></i></button></a> --}}
                            </div>

                        </div>
                    @endforeach

                </div>
                {{ $posts->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
@endsection
