<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;

class PostController extends Controller
{
    //home or create page direct
    public function create(){
        // $posts=Post::orderBy('updated_at','desc')->paginate(3);// descending order/ paginate ma loh toArray() ko phyote
        // $posts=DB::table('posts')->orderBy('updated_at','desc')->dd();
        // dd($posts);

        //map and each
            // $posts=Post::orderBy('updated_at','desc')->get()->map(function($p){
            //     $p->title=strtoupper($p->title);
            //     return $p;
            // }); link nk total mhr error tat ml..paginate a sar get phyit nay loh

        //through
            // $posts=Post::orderBy('updated_at','desc')->paginate(6)->through(function($p){
            //     $p->title=strtoupper($p->title);
            //     return $p;
            // }); orderby pee mha paginate lr ya ml


        //data searching when key is present
            // $post=Post::when(request('key'),function($p){
            //     $searchKey=request('key');
            //     $p->where('title','like','%'.$searchKey.'%');
            // })->get();

            // dd($post->toArray());

        // dd($posts->toArray());

        //data searching when key is present on the input
        $posts=Post::when(request('searchKey'),function($query){
            $key=request('searchKey');
            $query->where('title','like','%'.$key.'%');
        })->orderBy('updated_at','desc')
            ->paginate(6);

        return view('create',compact('posts'));
    }

    //post insert
    public function insertPost(Request $request){
        // dd($request->file('postImage'));
        $this->postValidationCheck($request);
        $record=$this->getPost($request);



        if ($request->hasFile('postImage')) {
            $fileName=uniqid()."_bruh_".$request->file('postImage')->getClientOriginalName();
            $request->file('postImage')->storeAs('public',$fileName);
            // dd("image is stored");

            $record['image']=$fileName;
        }

        // dd($record);


        Post::create($record);

        // return back(); back to original page
        // return redirect('/'); uri nk
        return redirect()->route('post#home')->with(['insertSuccess'=>'Post created successfully']);
    }

    //post delete
    public function deletePost($id){
        //first way of deleting
        Post::where('id',$id)->delete();

        //second way
        // Post::find($id)->delete();

        return redirect()->route('post#home');//or return back()
    }

    //post detail
    public function detailPage($id){
        //where
        $post=Post::where('id',$id)->get();

        // dd($post[0]->image);

        //first
        // $post=Post::where('id',$id)->first()->toArray();

        return view('detail',compact('post'));
    }

    //edit page
    public function editPage($id){
        $post=Post::where('id',$id)->get();

        return view('edit',compact('post'));
    }

    //post update
    public function updatePost(Request $request){

        $this->postValidationCheck($request);
        $updateData=$this->getPost($request);
        $id=$request->id;

        if ($request->hasFile('postImage')) {
            $oldImageName=Post::select('image')->where('id',$id)->get()->toArray(); //first nk u ll ya tl
            $oldImageName=$oldImageName[0]['image'];

            if($oldImageName!=null){
                Storage::delete('public/'.$oldImageName);
            }

            $fileName=uniqid()."_bruh_".$request->file('postImage')->getClientOriginalName();
            $request->file('postImage')->storeAs('public',$fileName);
            // dd("image is stored");

            $updateData['image']=$fileName;
        }
        // dd($updateData);

        Post::where('id',$id)->update($updateData); //update htl ka hr ka array phyit ya ml
        return redirect()->route('post#home')->with(['updateSuccess'=>'Post updated successfully']);
    }



    //private data request
    private function getPost($request){
        $data=[
            'title'=>$request->title,
            'description'=>$request->description,
            // 'image'=>$request->postImage,

            'updated_at'=>Carbon::now()
        ];

        $data['price']=$request->postPrice==null ? 2000 :$request->postPrice;
        $data['address']=$request->postAddress==null ? "NYC" :$request->postAddress;
        $data['rate']=$request->postRate==null ? 0 :$request->postRate;

        return $data;
    }

    //private post validation check
    private function postValidationCheck($request){
        $validationRules=[
            'title'=>'required | min:5 | unique:posts,title,'.$request->id,
            'description'=>'required',
            'postImage'=>File::image(), //laravel 10
            // 'postImage'=>'mimes:jpg,jpeg,png|file', //old laravel version

            // 'postAddress'=>'required',
            // 'postPrice'=>'required',
            // 'postRate'=>'required'
        ];

        $validationMessage=[
            'title.required'=>'Please fill in the post title',
            'description.required'=>'Please fill in the post description',
            'title.unique'=>'This title is already taken. Fill in the new one',
            // 'postImage.required'=>'Please fill in the post image',
            'postAddress.required'=>'Please fill in the address',
            'postPrice.required'=>'Please fill in the price',
            'postRate.required'=>'Please fill in the rate for the post'
        ];

        Validator::make($request->all(),$validationRules,$validationMessage)->validate();
    }


}
