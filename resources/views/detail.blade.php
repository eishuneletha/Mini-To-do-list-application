@extends('master')
@section('contents')
<div class="container my-5 p-5">
    <div class="row">
        <div class="col-6 offset-3  ">

            <a href="{{route('post#home')}}" ><button class="btn btn-dark text-white"><i class="fa-solid fa-arrow-left"></i></button></a>

            <div class="d-flex justify-content-between my-4">
                <h3 >{{$post[0]->title}}</h3>

            </div>

            <div class="d-flex justify-content-start my-4">
                <small class="p-2  rounded-2 bg-dark text-white"><i class="fa-solid fa-money-bill text-success"></i> {{$post[0]->price}} Kyats</small>
                <small class="p-2  rounded-2 mx-1 bg-dark text-white"><i class="fa-solid fa-location-dot text-danger"></i> {{$post[0]->address}}</small>
                <small class="p-2  rounded-2  bg-dark text-white"><i class="fa-solid fa-star text-warning"></i> {{$post[0]->rate}}</small>
                <small class="p-2  rounded-2 mx-1 bg-dark text-white">{{$post[0]->updated_at->format('d/m/Y | n:i A')}}</small>
            </div>

            @if ($post['0']->image==null)
            <img src="{{asset("Image_not_available.png")}}" class="img-thumbnail">
            @else
                <img src="{{asset('storage/'. $post['0']->image)}}" class="img-thumbnail">
            @endif

            <p class="text-muted my-3">{{$post['0']['description']}}</p>


            <div class="float-end my-3">
                <a href="{{route('post#edit',$post[0]['id'])}}"><button class="btn btn-dark text-white">Edit</button></a>
            </div>

        </div>
    </div>
</div>


@endsection
